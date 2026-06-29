<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Attestation;
use Illuminate\Support\Facades\Auth;

class AttestationController extends Controller
{
    /**
     * Download the certificate/attestation.
     */
    public function download(Attestation $attestation)
    {
        // Security check
        if ($attestation->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Accès non autorisé.');
        }

        $attestation->load(['user', 'program', 'training']);

        return view('candidate.attestation_pdf', compact('attestation'));
    }
}
