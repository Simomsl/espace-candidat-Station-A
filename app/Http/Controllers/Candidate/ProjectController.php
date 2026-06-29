<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidature;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ProjectController extends Controller
{
    /**
     * Display the candidate project form prefilled with existing data.
     */
    public function create()
    {
        // Retrieve or initialize the candidature dossier for the authenticated candidate
        $candidature = Auth::user()->candidature ?: Auth::user()->candidature()->create([
            'status' => 'pending',
            'note_admin' => 'Welcome to our incubation platform! Your application is currently under review.',
        ]);

        return view('candidate.project', compact('candidature'));
    }

    /**
     * Save or update the candidate project details.
     */
    public function store(Request $request)
    {
        // Validate all form fields required for the INDH Project Sheet
        $validatedData = $request->validate([
            'project_name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'cin' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'birth_date' => 'required|date',
            'education_level' => 'required|string|max:255',
            'profession' => 'required|string|max:255',
            'thematics' => 'nullable|array',
            'avancement' => 'required|string',
            'statut_juridique' => 'required|string',
            'description' => 'required|string',
            'beneficiaires' => 'nullable|string',
            'realisations' => 'nullable|string',
            'budget_estimation' => 'nullable|string|max:255',
            'innovation_side' => 'nullable|string|max:255',
            'expectations' => 'nullable|string',
        ]);

        // Assign raw array directly; Eloquent's array cast handles JSON serialization automatically
        $validatedData['thematics'] = $request->input('thematics', []);
        $validatedData['status'] = 'pending';

        // Update existing candidature or create new one
        $candidature = Candidature::updateOrCreate(
            ['user_id' => Auth::id()],
            $validatedData
        );

        return redirect()->route('candidate.project.print')->with('success', __('Votre projet a été enregistré avec succès.'));
    }

    /**
     * Display the print-friendly layout of the project sheet.
     */
    public function printProject()
    {
        $candidature = Auth::user()->candidature;

        if (!$candidature) {
            return redirect()->route('candidate.project.create')->with('error', __('Veuillez d\'abord remplir votre fiche projet.'));
        }

        // Eloquent cast handles decoding automatically
        $thematics_array = $candidature->thematics ?? [];

        return view('candidate.print-fiche', compact('candidature', 'thematics_array'));
    }

    public function download()
{
    $candidature = Auth::user()->candidature;

    if (!$candidature) {
        return redirect()
            ->route('candidate.project.create')
            ->with('error', __('Veuillez d\'abord remplir votre fiche projet.'));
    }

    $thematics_array = $candidature->thematics ?? [];

    $pdf = Pdf::loadView('candidate.print-fiche', compact(
        'candidature',
        'thematics_array'
    ));

    return $pdf->download(
        'fiche-projet-' . $candidature->id . '.pdf'
    );
}
}
