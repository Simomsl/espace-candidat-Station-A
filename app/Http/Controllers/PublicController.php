<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\User;
use App\Models\Candidature;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Show the application landing page.
     */
    public function home()
    {
        $programs = Program::latest()->take(3)->get();
        $stats = [
            'programs' => Program::count(),
            'candidates' => User::where('role', 'user')->count(),
            'accepted' => Candidature::where('status', 'accepted')->count(),
        ];
        return view('public.home', compact('programs', 'stats'));
    }

    /**
     * Show the about page.
     */
    public function about()
    {
        return view('public.about');
    }
}
