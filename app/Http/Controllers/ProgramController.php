<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $programs = Program::latest()->get();
        return view('public.programs', compact('programs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('programs', 'public');
            $data['image'] = $path;
        }

        Program::create($data);

        return redirect()->route('programs.index')->with('success', 'Program added successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Program $program)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($program->image) {
                Storage::disk('public')->delete($program->image);
            }
            $path = $request->file('image')->store('programs', 'public');
            $data['image'] = $path;
        }

        $program->update($data);

        return redirect()->route('programs.index')->with('success', 'Program updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Program $program)
    {
        if ($program->image) {
            Storage::disk('public')->delete($program->image);
        }
        $program->delete();

        return redirect()->route('programs.index')->with('success', 'Program deleted successfully!');
    }

    /**
     * Handle public access link redirection.
     */
    public function access(Program $program)
    {
        if (Auth::check()) {
            return redirect()->route('candidate.programs.show', $program->id);
        }

        // Store target URL in session so Laravel's intended() handles redirection after login/register
        session()->put('url.intended', route('candidate.programs.show', $program->id));

        return redirect()->route('login')->with('info', __('Veuillez vous connecter ou vous inscrire pour accéder au programme.'));
    }
}
