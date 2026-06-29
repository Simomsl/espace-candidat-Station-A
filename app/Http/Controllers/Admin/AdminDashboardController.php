<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Document;
use App\Models\Feedback;
use App\Models\Candidature;
use App\Models\Message;
use App\Models\Program;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Assign a program to a candidate's dossier.
     */
    public function affecterProgramme(Request $request, $candidatureId)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,id'
        ]);

        $candidature = Candidature::findOrFail($candidatureId);

        $candidature->update([
            'program_id' => $request->program_id
        ]);

        // Auto-update timeline: step 2 (Affectation) -> completed
        $candidature->getInitializedSteps();
        $candidature->timelineSteps()->where('step_number', 2)->update([
            'status' => 'completed',
            'comment' => 'Affectation au programme : ' . $candidature->program->title,
            'status_date' => now()
        ]);
        // Step 3 (Analysis) -> active (can start after program assignment)
        $candidature->timelineSteps()->where('step_number', 3)->update([
            'status' => 'active',
            'status_date' => now(),
            'comment' => 'Dossier en cours d\'analyse après affectation au programme.'
        ]);
        // Set step 6 (Training) to active
        $candidature->timelineSteps()->where('step_number', 6)->update([
            'status' => 'active',
            'status_date' => now()
        ]);

        // Notify Candidate
        \App\Models\Notification::send(
            $candidature->user_id,
            'program_assigned',
            'Affectation à un programme',
            'Vous avez été affecté au programme : ' . $candidature->program->title
        );

        return redirect()->back()->with('success', __('Le programme a été affecté avec succès au candidat.'));
    }

    /**
     * Display the main admin dashboard overview and metrics.
     */
    public function index()
    {
        $stats = [
            'total_candidates' => User::where('role', 'user')->count(),
            'pending_candidatures' => Candidature::where('status', 'pending')->count(),
            'accepted_candidatures' => Candidature::where('status', 'accepted')->count(),
            'total_documents' => Document::count(),
            'total_programs' => Program::count(),
            'total_messages' => Message::count(),
        ];

        // Fetch recent candidates eager-loading their candidature details
        $recentCandidates = User::where('role', 'user')
            ->with('candidature')
            ->latest()
            ->take(5)
            ->get();

        // Fetch recent document uploads
        $recentDocuments = Document::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentCandidates', 'recentDocuments'));
    }

    /**
     * Display analytical center and platform statistics.
     */
    public function statistics()
    {
        $totalCandidates = User::where('role', 'user')->count();
        $pending = Candidature::where('status', 'pending')->count();
        $accepted = Candidature::where('status', 'accepted')->count();
        $rejected = Candidature::where('status', 'rejected')->count();

        $totalCandidatures = $pending + $accepted + $rejected;

        // Calculate funnel conversion percentages
        $candidatureBreakdown = [
            'Pending' => $totalCandidatures > 0 ? round(($pending / $totalCandidatures) * 100, 1) : 0,
            'Accepted' => $totalCandidatures > 0 ? round(($accepted / $totalCandidatures) * 100, 1) : 0,
            'Rejected' => $totalCandidatures > 0 ? round(($rejected / $totalCandidatures) * 100, 1) : 0,
        ];

        $recentFeedbacks = Feedback::with('user')->latest()->take(5)->get();

        return view('admin.statistics', compact('totalCandidates', 'pending', 'accepted', 'rejected', 'candidatureBreakdown', 'recentFeedbacks'));
    }

    /**
     * Show the edit form for a candidate's candidature on behalf of the administration.
     */
    public function editCandidature($id)
    {
        $candidature = Candidature::findOrFail($id);

        // Eloquent cast handles decoding automatically
        $thematics_array = $candidature->thematics ?? [];

        return view('admin.candidates.edit', compact('candidature', 'thematics_array'));
    }

    /**
     * Save the edited candidature details submitted by the administrator.
     */
    public function updateCandidature(Request $request, $id)
    {
        $candidature = Candidature::findOrFail($id);

        // Validate administrative modifications on the candidate sheet
        $validatedData = $request->validate([
            'project_name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'address' => 'required|string',
            'cin' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'birth_date' => 'required|date',
            'education_level' => 'required|string',
            'profession' => 'required|string',
            'thematics' => 'nullable|array',
            'avancement' => 'required|string',
            'statut_juridique' => 'required|string',
            'description' => 'required|string',
            'beneficiaires' => 'nullable|string',
            'realisations' => 'nullable|string',
            'budget_estimation' => 'nullable|string',
            'innovation_side' => 'nullable|string',
            'expectations' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        // Eloquent handles JSON serialization of thematics array automatically
        $validatedData['thematics'] = $request->input('thematics', []);

        $candidature->update($validatedData);

        return redirect()->back()->with('success', __('Les informations du projet ont été modifiées avec succès.'));
    }

    /**
     * Preview the candidate project sheet in the standard pixel-perfect 4-page format.
     */
    public function previewCandidature($id)
    {
        $candidature = Candidature::findOrFail($id);
        $thematics_array = $candidature->thematics ?? [];
        $admin_preview = true;

        return view('candidate.print-fiche', compact('candidature', 'thematics_array', 'admin_preview'));
    }
}

