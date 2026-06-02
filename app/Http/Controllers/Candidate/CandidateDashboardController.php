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

        return view('candidate.dashboard', compact(
            'user',
            'candidature',
            'documentCount',
            'feedbackCount',
            'unreadMessagesCount',
            'latestFeedback'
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

        return view('candidate.formations', compact('trainings', 'attendedCount', 'totalSessions', 'progressPct'));
    }
}