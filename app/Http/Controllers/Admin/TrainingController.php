<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\TrainingSession;
use App\Models\Candidature;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrainingController extends Controller
{
    public function index()
    {
        $trainings = Training::with(['program', 'sessions', 'candidatures'])
            ->withCount('sessions')
            ->latest()
            ->get();

        return view('admin.trainings.index', compact('trainings'));
    }

    public function create()
    {
        $programmes = Program::all();
        return view('admin.trainings.create', compact('programmes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'location'       => 'nullable|string|max:255',
            'start_date'     => 'required|date',
            'total_sessions' => 'required|integer|min:1|max:50',
            'program_id'     => 'nullable|exists:programs,id',
        ]);

        // Accept explicit session dates if provided
        $sessionDates = $request->input('session_dates', []);
        $sessionLocations = $request->input('session_locations', []);

        $training = Training::create($validated);

        for ($i = 1; $i <= $training->total_sessions; $i++) {
            $idx = $i - 1;
            if (isset($sessionDates[$idx])) {
                $date = $sessionDates[$idx];
            } else {
                $date = \Carbon\Carbon::parse($training->start_date)->addWeeks($idx)->format('Y-m-d H:i');
            }

            TrainingSession::create([
                'training_id'    => $training->id,
                'session_number' => $i,
                'session_date'   => $date,
                'location'       => $sessionLocations[$idx] ?? null,
                'qr_token'       => Str::uuid()->toString(),
            ]);
        }

        return redirect()
            ->route('admin.trainings.show', $training->id)
            ->with('success', "La formation \"{$training->title}\" a été créée avec {$training->total_sessions} séances.");
    }

    public function show(string $id)
    {
        $training = Training::with([
            'sessions.attendances.user.candidature',
            'program',
            'candidatures.user',
        ])->findOrFail($id);

        $attendanceStats = $training->sessions->map(function ($session) {
            return [
                'session'   => $session,
                'count'     => $session->attendances->count(),
                'attendees' => $session->attendances,
                'scan_url'  => route('attendance.scan', $session->qr_token),
            ];
        });

        $candidateProgress = $training->candidatures->map(function ($candidature) use ($training) {
            $user = $candidature->user;
            $progress = $user ? $user->progressForTraining($training) : ['total' => 0, 'attended' => 0, 'pct' => 0];
            $candidature->progress = $progress;
            return $candidature;
        });

        return view('admin.trainings.show', compact('training', 'attendanceStats', 'candidateProgress'));
    }

    public function edit(string $id)
    {
        $training = Training::with('sessions')->findOrFail($id);
        $programmes = Program::all();
        return view('admin.trainings.edit', compact('training', 'programmes'));
    }

    public function update(Request $request, string $id)
    {
        $training = Training::findOrFail($id);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'location'       => 'nullable|string|max:255',
            'start_date'     => 'required|date',
            'total_sessions' => 'required|integer|min:1|max:50',
            'program_id'     => 'nullable|exists:programs,id',
        ]);

        $training->update($validated);

        return redirect()
            ->route('admin.trainings.show', $training->id)
            ->with('success', "La formation \"{$training->title}\" a été mise à jour.");
    }

    /**
     * Update a single session's date and/or location
     */
    public function updateSession(Request $request, string $trainingId, string $sessionId)
    {
        $session = TrainingSession::where('training_id', $trainingId)->findOrFail($sessionId);

        $validated = $request->validate([
            'session_date' => 'nullable|date',
            'location'     => 'nullable|string|max:255',
            'session_number' => 'nullable|integer|min:1',
        ]);

        $session->update(array_filter($validated));

        return redirect()
            ->route('admin.trainings.show', $trainingId)
            ->with('success', "La séance #{$session->session_number} a été mise à jour.");
    }

    /**
     * Reorder sessions by swapping session_numbers
     */
    public function reorderSessions(Request $request, string $id)
    {
        $training = Training::findOrFail($id);

        $request->validate([
            'sessions' => 'required|array',
            'sessions.*.id' => 'required|exists:training_sessions,id',
            'sessions.*.session_number' => 'required|integer|min:1',
        ]);

        foreach ($request->sessions as $item) {
            TrainingSession::where('training_id', $training->id)
                ->where('id', $item['id'])
                ->update(['session_number' => $item['session_number']]);
        }

        return redirect()
            ->route('admin.trainings.show', $training->id)
            ->with('success', 'L\'ordre des séances a été mis à jour.');
    }

    public function destroy(string $id)
    {
        $training = Training::findOrFail($id);
        $title = $training->title;
        $training->delete();

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', "La formation \"{$title}\" a été supprimée.");
    }

    public function assignForm(string $id)
    {
        $training = Training::findOrFail($id);
        $candidatures = Candidature::with('user')->whereHas('user', function ($q) {
            $q->where('role', 'user');
        })->get();

        $assignedIds = $training->candidatures()->pluck('candidature_id')->toArray();

        return view('admin.trainings.assign', compact('training', 'candidatures', 'assignedIds'));
    }

    public function assign(Request $request, string $id)
    {
        $training = Training::findOrFail($id);

        $request->validate([
            'candidature_ids' => 'required|array',
            'candidature_ids.*' => 'exists:candidatures,id',
        ]);

        $candidatureIds = $request->candidature_ids;
        $currentIds = $training->candidatures()->pluck('candidature_id')->toArray();

        $newIds = array_diff($candidatureIds, $currentIds);
        $removedIds = array_diff($currentIds, $candidatureIds);

        if (!empty($removedIds)) {
            $training->candidatures()->detach($removedIds);
        }

        if (!empty($newIds)) {
            $training->candidatures()->attach($newIds);

            // Notify candidates and update their timeline
            $cands = Candidature::whereIn('id', $newIds)->get();
            foreach ($cands as $cand) {
                \App\Models\Notification::send(
                    $cand->user_id,
                    'new_training',
                    'Nouvelle formation disponible',
                    'Vous avez été inscrit à la formation : ' . $training->title
                );
                // Activate timeline step 6 if pending
                $cand->getInitializedSteps();
                $step6 = $cand->timelineSteps()->where('step_number', 6)->first();
                if ($step6 && $step6->status === 'pending') {
                    $step6->update([
                        'status' => 'active',
                        'status_date' => now(),
                        'comment' => 'Inscrit à la formation : ' . $training->title
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.trainings.show', $training->id)
            ->with('success', 'Les candidats ont été affectés à la formation avec succès.');
    }

    public function assignProgram(Request $request, string $id)
    {
        $training = Training::findOrFail($id);

        $request->validate([
            'program_id' => 'required|exists:programs,id',
        ]);

        $candidatures = Candidature::where('program_id', $request->program_id)->get();
        $candidatureIds = $candidatures->pluck('id')->toArray();

        $currentIds = $training->candidatures()->pluck('candidature_id')->toArray();
        $newIds = array_diff($candidatureIds, $currentIds);

        if (!empty($newIds)) {
            $training->candidatures()->attach($newIds);

            // Notify candidates and update timeline
            $cands = Candidature::whereIn('id', $newIds)->get();
            foreach ($cands as $cand) {
                \App\Models\Notification::send(
                    $cand->user_id,
                    'new_training',
                    'Nouvelle formation disponible',
                    'Vous avez été inscrit à la formation : ' . $training->title
                );
            }
        }

        $count = count($newIds);

        return redirect()
            ->route('admin.trainings.show', $training->id)
            ->with('success', "{$count} candidat(s) du programme ont été inscrits à la formation avec succès.");
    }

    public function qrcodes(string $id)
    {
        $training = Training::with('sessions')->findOrFail($id);

        $sessions = $training->sessions;

        return view('admin.trainings.qrcodes', compact('training', 'sessions'));
    }
}
