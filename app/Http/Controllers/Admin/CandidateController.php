<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\Document;
use App\Models\Feedback;
use App\Models\Message;
use App\Models\Program;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class CandidateController extends Controller
{
    /**
     * List all candidates.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $query = User::where('role', 'user')->with('candidature.program');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('candidature', function ($candidatureQuery) use ($search) {
                        $candidatureQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('cin', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('project_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($status) {
            $query->whereHas('candidature', function ($q) use ($status) {
                $q->where('status', $status);
            });
        }

        $candidates = $query->latest()->paginate(10)->withQueryString();

        $statusCounts = [
            'all' => User::where('role', 'user')->count(),
            'pending' => User::where('role', 'user')->whereHas('candidature', fn ($q) => $q->where('status', 'pending'))->count(),
            'accepted' => User::where('role', 'user')->whereHas('candidature', fn ($q) => $q->where('status', 'accepted'))->count(),
            'rejected' => User::where('role', 'user')->whereHas('candidature', fn ($q) => $q->where('status', 'rejected'))->count(),
        ];

        // Retrieve all programs for selection
        $programmes = Program::all();

        return view('admin.candidates.index', compact('candidates', 'status', 'search', 'statusCounts', 'programmes'));
    }


    /**
     * View details of a specific candidate.
     */
    public function show(User $candidate)
    {
        if ($candidate->role !== 'user') {
            abort(404, 'Candidate not found.');
        }

        $candidature = $candidate->candidature()->with('program')->first();

        if (!$candidature) {
            $candidature = $candidate->candidature()->create([
                'status' => 'pending',
                'note_admin' => 'Your application is currently under review.',
            ]);
        }

        $documents = $candidate->documents()->latest()->get();
        $feedbacks = $candidate->feedbacks()->latest()->get();

        $messages = Message::where(function ($query) use ($candidate) {
            $query->where('sender_id', Auth::id())
                ->where('receiver_id', $candidate->id);
        })
            ->orWhere(function ($query) use ($candidate) {
                $query->where('sender_id', $candidate->id)
                    ->where('receiver_id', Auth::id());
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Retrieve all incubation programs
        $programmes = Program::all();

        // Training progress for this candidate
        $assignedTrainings = $candidature->trainings()->with('sessions')->get();
        $trainingProgress = $assignedTrainings->map(function ($training) use ($candidate) {
            $progress = $candidate->progressForTraining($training);
            $training->progress = $progress;
            return $training;
        });

        return view('admin.candidates.show', compact(
            'candidate',
            'candidature',
            'documents',
            'feedbacks',
            'messages',
            'programmes',
            'trainingProgress'
        ));
    }


    /**
     * Update candidature status and notes.
     */
    public function updateStatus(Request $request, User $candidate)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
            'note_admin' => 'nullable|string',
        ]);

        $candidature = $candidate->candidature;
        if (!$candidature) {
            $candidature = new Candidature(['user_id' => $candidate->id]);
        }

        $candidature->status = $request->status;
        $candidature->note_admin = $request->note_admin;
        $candidature->save();

        // Initialize timeline
        $candidature->getInitializedSteps();

        // Auto-update timeline steps based on decision
        if ($request->status === 'accepted' || $request->status === 'rejected') {
            // Step 3 (Analysis) -> Completed
            $candidature->timelineSteps()->where('step_number', 3)->update([
                'status' => 'completed',
                'status_date' => now()
            ]);

            // Step 5 (Decision) -> Completed
            $decisionLabel = $request->status === 'accepted' ? 'Candidature acceptée !' : 'Candidature refusée.';
            $candidature->timelineSteps()->where('step_number', 5)->update([
                'status' => 'completed',
                'comment' => $decisionLabel . ($request->note_admin ? ' - ' . $request->note_admin : ''),
                'status_date' => now()
            ]);

            if ($request->status === 'accepted') {
                if ($candidature->program_id) {
                    // Step 6 (Training) -> Active
                    $candidature->timelineSteps()->where('step_number', 6)->update([
                        'status' => 'active',
                        'status_date' => now()
                    ]);
                }
            }
        } else {
            // Reset decision and subsequent steps to pending
            $candidature->timelineSteps()->where('step_number', 5)->update(['status' => 'pending', 'comment' => 'Candidature acceptée ou refusée.', 'status_date' => null]);
            $candidature->timelineSteps()->where('step_number', 6)->update(['status' => 'pending', 'comment' => 'Participation aux formations.', 'status_date' => null]);
            $candidature->timelineSteps()->where('step_number', 7)->update(['status' => 'pending', 'comment' => 'Programme terminé.', 'status_date' => null]);
        }

        // Notify candidate
        $statusLabel = $request->status === 'accepted' ? 'Acceptée' : ($request->status === 'rejected' ? 'Refusée' : 'En attente');
        \App\Models\Notification::send(
            $candidate->id,
            'status_change',
            'Mise à jour du statut de candidature',
            "Le statut de votre candidature a été mis à jour à : {$statusLabel}."
        );

        return redirect()->route('admin.candidates.show', $candidate->id)
            ->with('success', 'Candidate status updated successfully!');
    }

    /**
     * Add private feedback to candidate.
     */
    public function storeFeedback(Request $request, User $candidate)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        Feedback::create([
            'user_id' => $candidate->id,
            'message' => $request->message,
            'created_by' => Auth::user()->name,
        ]);

        // Notify Candidate
        \App\Models\Notification::send(
            $candidate->id,
            'feedback_published',
            'Nouveau feedback publié',
            'L\'administration a publié un nouveau feedback/conseil concernant votre dossier.'
        );

        return redirect()->route('admin.candidates.show', $candidate->id)
            ->with('success', 'Feedback submitted successfully!');
    }

    /**
     * Send direct message to candidate.
     */
    /**
     * Manually create a new candidate by admin.
     */
    public function storeManual(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'program_id' => 'nullable|exists:programs,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        $candidature = Candidature::create([
            'user_id' => $user->id,
            'program_id' => $request->program_id,
            'status' => 'pending',
            'note_admin' => 'Candidat créé manuellement par l\'administrateur.',
        ]);

        if ($request->program_id) {
            $tasks = Task::where('program_id', $request->program_id)->get();
            foreach ($tasks as $task) {
                $user->tasks()->syncWithoutDetaching([
                    $task->id => ['status' => 'pending'],
                ]);
            }
        }

        return redirect()->route('admin.candidates.show', $user->id)
            ->with('success', 'Candidat créé manuellement avec succès.');
    }

    public function sendMessage(Request $request, User $candidate)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $candidate->id,
            'message' => $request->message,
        ]);

        // Notify candidate
        \App\Models\Notification::send(
            $candidate->id,
            'new_message',
            'Nouveau message de l\'administration',
            'Vous avez reçu un nouveau message de l\'administration.'
        );

        return redirect()->route('admin.candidates.show', $candidate->id)
            ->with('success', 'Message sent successfully!');
    }

    public function updateTimeline(Request $request, User $candidate)
    {
        $request->validate([
            'step_number' => 'required|integer|min:1|max:7',
            'status' => 'required|in:pending,active,completed',
            'comment' => 'nullable|string',
            'status_date' => 'nullable|date',
        ]);

        $candidature = $candidate->candidature;
        if (!$candidature) {
            return redirect()->back()->with('error', 'Candidature introuvable.');
        }

        $candidature->getInitializedSteps();

        $step = $candidature->timelineSteps()->where('step_number', $request->step_number)->first();
        if ($step) {
            $step->update([
                'status' => $request->status,
                'comment' => $request->comment,
                'status_date' => $request->status_date ? \Carbon\Carbon::parse($request->status_date) : now(),
            ]);

            $stepNames = [
                1 => 'Candidature soumise',
                2 => 'Affectation à un programme',
                3 => 'Dossier en cours d’analyse',
                4 => 'Entretien programmé (si applicable)',
                5 => 'Candidature acceptée ou refusée',
                6 => 'Participation aux formations',
                7 => 'Programme terminé',
            ];

            $stepTitle = $stepNames[$request->step_number] ?? 'Étape';
            $statusLabel = $request->status === 'completed' ? 'Terminée' : ($request->status === 'active' ? 'En cours' : 'En attente');

            \App\Models\Notification::send(
                $candidate->id,
                'status_change',
                'Timeline mise à jour',
                "L'étape \"{$stepTitle}\" de votre candidature est désormais : {$statusLabel}."
            );
        }

        return redirect()->route('admin.candidates.show', $candidate->id)
            ->with('success', 'Timeline step updated successfully!');
    }

    public function validateDocument(Request $request, \App\Models\Document $document)
    {
        $request->validate([
            'status' => 'required|in:validated,rejected',
            'rejection_reason' => 'nullable|string',
        ]);

        $document->update([
            'status' => $request->status,
            'rejection_reason' => $request->status === 'rejected' ? $request->rejection_reason : null,
        ]);

        $statusStr = $request->status === 'validated' ? 'validé' : 'rejeté';
        $reasonStr = ($request->status === 'rejected' && $request->rejection_reason) ? ' (Raison: ' . $request->rejection_reason . ')' : '';
        
        \App\Models\Notification::send(
            $document->user_id,
            'document_validation',
            'Validation de document',
            'Votre document "' . $document->title . '" a été ' . $statusStr . '.' . $reasonStr
        );

        return redirect()->back()->with('success', 'Document status updated successfully!');
    }

    public function generateAttestation(Request $request, User $candidate)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,id',
            'training_id' => 'nullable|exists:trainings,id',
        ]);

        $existing = \App\Models\Attestation::where('user_id', $candidate->id)
            ->where('program_id', $request->program_id)
            ->where('training_id', $request->training_id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Attestation déjà générée pour ce candidat.');
        }

        $attestation = \App\Models\Attestation::create([
            'user_id' => $candidate->id,
            'program_id' => $request->program_id,
            'training_id' => $request->training_id,
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'hash' => md5($candidate->id . '-' . $request->program_id . '-' . time()),
            'issued_at' => now(),
        ]);

        // Sync timeline step "Participation aux formations" and "Programme terminé"
        $candidature = $candidate->candidature;
        if ($candidature) {
            $candidature->getInitializedSteps();
            $step6 = $candidature->timelineSteps()->where('step_number', 6)->first();
            if ($step6) {
                $step6->update(['status' => 'completed', 'status_date' => now()]);
            }
            if (!$request->training_id) {
                // If program attestation, then complete the timeline
                $step7 = $candidature->timelineSteps()->where('step_number', 7)->first();
                if ($step7) {
                    $step7->update(['status' => 'completed', 'status_date' => now()]);
                }
            }
        }

        \App\Models\Notification::send(
            $candidate->id,
            'feedback_published',
            'Nouvelle attestation disponible',
            'Votre attestation de réussite pour le programme/formation a été générée. Vous pouvez la télécharger dès maintenant.'
        );

        return redirect()->back()->with('success', 'Attestation générée avec succès !');
    }
}
