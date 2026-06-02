<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\Document;
use App\Models\Feedback;
use App\Models\Message;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        return redirect()->route('admin.candidates.show', $candidate->id)
            ->with('success', 'Feedback submitted successfully!');
    }

    /**
     * Send direct message to candidate.
     */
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

        return redirect()->route('admin.candidates.show', $candidate->id)
            ->with('success', 'Message sent successfully!');
    }
}
