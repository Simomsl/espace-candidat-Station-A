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
            'start_date'     => 'required|date',
            'total_sessions' => 'required|integer|min:1|max:50',
            'program_id'     => 'nullable|exists:programs,id',
        ]);

        $training = Training::create($validated);

        for ($i = 1; $i <= $training->total_sessions; $i++) {
            TrainingSession::create([
                'training_id'    => $training->id,
                'session_number' => $i,
                'session_date'   => \Carbon\Carbon::parse($training->start_date)->addWeeks($i - 1),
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
        }

        return redirect()
            ->route('admin.trainings.show', $training->id)
            ->with('success', 'Les candidats ont été affectés à la formation avec succès.');
    }

    public function qrcodes(string $id)
    {
        $training = Training::with('sessions')->findOrFail($id);

        $sessions = $training->sessions;

        return view('admin.trainings.qrcodes', compact('training', 'sessions'));
    }
}
