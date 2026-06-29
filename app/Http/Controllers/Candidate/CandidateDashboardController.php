<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Candidature;
use App\Models\Document;
use App\Models\Feedback;
use App\Models\Message;
use App\Models\Program;
use App\Models\Training;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class CandidateDashboardController extends Controller
{
    /**
     * Display candidate dashboard with analytical metrics.
     */
    public function index()
    {
        $user = Auth::user();

        // Retrieve or initialize the candidature dossier for the user
        $candidature = $user->candidature()->with('program')->first();
        if (!$candidature) {
            $candidature = $user->candidature()->create([
                'status' => 'pending',
                'note_admin' => 'Welcome to our incubation platform! Your application is currently under review.',
            ]);
            // Reload with program relation
            $candidature = $user->candidature()->with('program')->first();
        }

        // Count metrics for the dashboard
        $documentCount = $user->documents()->count();
        $feedbackCount = $user->feedbacks()->count();

        // Count unread messages from the administration
        $unreadMessagesCount = Message::where('receiver_id', $user->id)
            ->where('is_read', false) 
            ->count();

        // Get the latest coaching feedbacks
        $latestFeedback = $user->feedbacks()->latest()->take(3)->get();

        // Retrieve tasks for user's assigned program
        $tasks = collect();
        if ($candidature && $candidature->program_id) {
            $programTasks = Task::where('program_id', $candidature->program_id)->get();
            $tasks = $programTasks->map(function ($task) use ($user) {
                $pivot = $user->tasks()->where('task_id', $task->id)->first()?->pivot;
                $task->status = $pivot ? $pivot->status : 'pending';
                $task->completed_at = $pivot ? $pivot->completed_at : null;
                return $task;
            });
        }

        return view('candidate.dashboard', compact(
            'user',
            'candidature',
            'documentCount',
            'feedbackCount',
            'unreadMessagesCount',
            'latestFeedback',
            'tasks'
        ));
    }

    /**
     * Display available incubation programs.
     */
    public function programs()
    {
        $programs = Program::latest()->get();
        $candidature = Auth::user()->candidature;
        return view('candidate.programs', compact('programs', 'candidature'));
    }

    /**
     * Display the current candidatura pipeline status.
     */
    public function candidatureStatus()
    {
        $user = Auth::user();
        $candidature = $user->candidature;
        if (!$candidature) {
            $candidature = $user->candidature()->create([
                'status' => 'pending',
                'note_admin' => 'Votre candidature est en cours d’initialisation.',
            ]);
        }
        return view('candidate.candidature', compact('candidature'));
    }

    /**
     * Display advisor feedbacks received by the candidate.
     */
    public function feedback()
    {
        $feedbacks = Auth::user()->feedbacks()->latest()->get();
        return view('candidate.feedback', compact('feedbacks'));
    }

    /**
     * Show candidate profile settings form.
     */
    public function profile()
    {
        $user = Auth::user();
        return view('candidate.profile', compact('user'));
    }

    /**
     * Update candidate account profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('candidate.profile')->with('success', __('Profile updated successfully!'));
    }

    /**
     * Affiche l'onglet "Mes Formations" avec l'historique des présences.
     * Seules les formations assignées au candidat sont affichées.
     */
    public function mesFormations()
    {
        $user = Auth::user();
        $candidature = $user->candidature;

        if (!$candidature) {
            return view('candidate.formations', [
                'trainings' => collect(),
                'attendedCount' => 0,
                'totalSessions' => 0,
                'progressPct' => 0,
                'attestations' => collect(),
            ]);
        }

        // Formations assignées uniquement
        $trainingIds = $candidature->trainings()->pluck('training_id');

        $trainings = Training::whereIn('id', $trainingIds)
            ->with(['sessions' => function ($q) use ($user) {
                $q->with(['attendances' => function ($a) use ($user) {
                    $a->where('user_id', $user->id);
                }])->orderBy('session_number');
            }])
            ->latest()
            ->get();

        // Progression globale : séances validées / total des séances de toutes les formations assignées
        $totalSessions  = $trainings->sum(fn($t) => $t->sessions->count());
        $attendedCount  = $user->attendances()->count();
        $progressPct    = $totalSessions > 0 ? min(100, (int) round(($attendedCount / $totalSessions) * 100)) : 0;

        $attestations = $user->attestations()->with(['program', 'training'])->get();

        return view('candidate.formations', compact('trainings', 'attendedCount', 'totalSessions', 'progressPct', 'attestations'));
    }

    /**
     * Update candidature timeline based on progress
     */
    private function syncTimelineWithProgress(Candidature $candidature, $user)
    {
        $candidature->getInitializedSteps();

        // Check task completion for the program
        $program = $candidature->program;
        if ($program) {
            $allTasks = \App\Models\Task::where('program_id', $program->id)->get();
            $completedTasks = $allTasks->filter(function ($task) use ($user) {
                $pivot = $user->tasks()->where('task_id', $task->id)->first()?->pivot;
                return $pivot && $pivot->status === 'completed';
            })->count();

            $totalTasks = $allTasks->count();

            // If all tasks completed and program assigned, activate step 7
            if ($totalTasks > 0 && $completedTasks === $totalTasks) {
                $step7 = $candidature->timelineSteps()->where('step_number', 7)->first();
                if ($step7 && $step7->status === 'pending') {
                    $step7->update([
                        'status' => 'active',
                        'status_date' => now(),
                        'comment' => 'Toutes les tâches du programme sont complétées.'
                    ]);
                }
            }

            // Check if all trainings are completed
            $allTrainings = $candidature->trainings()->where('program_id', $program->id)->with('sessions')->get();
            $allTrainingsComplete = $allTrainings->isNotEmpty() && $allTrainings->every(function ($t) use ($user) {
                $sids = $t->sessions->pluck('id');
                $total = $sids->count();
                $attended = $user->attendances()->whereIn('training_session_id', $sids)->count();
                return $total > 0 && $attended === $total;
            });

            if ($allTrainingsComplete && $completedTasks === $totalTasks) {
                $step7 = $candidature->timelineSteps()->where('step_number', 7)->first();
                if ($step7 && $step7->status !== 'completed') {
                    $step7->update([
                        'status' => 'completed',
                        'status_date' => now(),
                        'comment' => 'Programme terminé avec succès — toutes les formations et tâches accomplies.'
                    ]);
                }
            }
        }
    }

    /**
     * Display a specific incubation program and the user's progress/tasks within it.
     */
    public function showProgram(Program $program)
    {
        $user = Auth::user();
        $candidature = $user->candidature;

        if (!$candidature) {
            $candidature = $user->candidature()->create([
                'status' => 'pending',
                'note_admin' => 'Welcome to our platform. Your candidacy file is initialized.',
            ]);
        }

        $isEnrolled = ($candidature->program_id == $program->id);

        $tasks = collect();
        $trainings = collect();
        $progress = ['total' => 0, 'completed' => 0, 'pct' => 0];

        if ($isEnrolled) {
            // Fetch program tasks and user statuses
            $programTasks = Task::where('program_id', $program->id)->get();
            $tasks = $programTasks->map(function ($task) use ($user) {
                $pivot = $user->tasks()->where('task_id', $task->id)->first()?->pivot;
                $task->status = $pivot ? $pivot->status : 'pending';
                $task->completed_at = $pivot ? $pivot->completed_at : null;
                return $task;
            });

            // Calculate task progress
            $totalTasks = $tasks->count();
            $completedTasks = $tasks->where('status', 'completed')->count();
            $progress['total'] = $totalTasks;
            $progress['completed'] = $completedTasks;
            $progress['pct'] = $totalTasks > 0 ? min(100, (int) round(($completedTasks / $totalTasks) * 100)) : 0;

            // Fetch training modules assigned to candidate for this program
            $trainingIds = $candidature->trainings()->pluck('training_id');
            $trainings = Training::whereIn('id', $trainingIds)
                ->where('program_id', $program->id)
                ->with(['sessions' => function ($q) use ($user) {
                    $q->with(['attendances' => function ($a) use ($user) {
                        $a->where('user_id', $user->id);
                    }]);
                }])
                ->get();
        }

        return view('candidate.program_show', compact('program', 'isEnrolled', 'tasks', 'trainings', 'progress', 'candidature'));
    }

    /**
     * Join/Apply to a program.
     */
    public function joinProgram(Program $program)
    {
        $user = Auth::user();
        $candidature = $user->candidature;

        if (!$candidature) {
            $candidature = $user->candidature()->create([
                'status' => 'pending',
                'note_admin' => 'Welcome to our platform. Your candidacy file is initialized.',
            ]);
        }

        // Assign program
        $candidature->update(['program_id' => $program->id]);

        // Auto-complete tasks if the candidate has already done profile or project submission
        // Check project submission task:
        if ($candidature->project_name) {
            $submitTasks = Task::where('program_id', $program->id)->where('action_type', 'submit_project')->get();
            foreach ($submitTasks as $task) {
                $user->tasks()->syncWithoutDetaching([
                    $task->id => [
                        'status' => 'completed',
                        'completed_at' => now(),
                    ]
                ]);
            }
        }

        // Check profile details
        $profileTasks = Task::where('program_id', $program->id)->where('action_type', 'complete_profile')->get();
        foreach ($profileTasks as $task) {
            $user->tasks()->syncWithoutDetaching([
                $task->id => [
                    'status' => 'completed',
                    'completed_at' => now(),
                ]
            ]);
        }

        // Sync timeline: step 2 (Affectation) -> completed, step 3 -> active, step 6 -> active
        if ($candidature) {
            $candidature->getInitializedSteps();
            $candidature->timelineSteps()->where('step_number', 2)->update([
                'status' => 'completed',
                'comment' => 'Affectation au programme : ' . $program->title,
                'status_date' => now()
            ]);
            $candidature->timelineSteps()->where('step_number', 3)->update([
                'status' => 'active',
                'status_date' => now(),
                'comment' => 'Dossier en cours d\'analyse après affectation au programme.'
            ]);
            $candidature->timelineSteps()->where('step_number', 6)->update([
                'status' => 'active',
                'status_date' => now()
            ]);
        }

        return redirect()->route('candidate.programs.show', $program->id)
            ->with('success', __('Vous vous êtes inscrit avec succès à ce programme!'));
    }

    /**
     * Manually mark a task as completed (only for 'other' type tasks).
     */
    public function completeTask(Task $task)
    {
        if ($task->action_type !== 'other') {
            return back()->with('error', __('Cette tâche ne peut pas être validée manuellement. Veuillez compléter l\'action correspondante.'));
        }

        $user = Auth::user();

        $user->tasks()->syncWithoutDetaching([
            $task->id => [
                'status' => 'completed',
                'completed_at' => now(),
            ]
        ]);

        // Sync timeline with task completion progress
        $candidature = $user->candidature;
        if ($candidature) {
            $this->syncTimelineWithProgress($candidature, $user);
        }

        return back()->with('success', __('La tâche a été marquée comme complétée.'));
    }
}