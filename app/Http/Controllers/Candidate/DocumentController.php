<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display a listing of candidate documents.
     */
    public function index()
    {
        $user = Auth::user();
        $documents = $user->documents()->latest()->get();

        // Retrieve pending upload_document tasks for the user's program
        $pendingTasks = collect();
        $candidature = $user->candidature;
        if ($candidature && $candidature->program_id) {
            $allTasks = Task::where('program_id', $candidature->program_id)
                ->where('action_type', 'upload_document')
                ->get();
            $pendingTasks = $allTasks->filter(function ($task) use ($user) {
                $pivot = $user->tasks()->where('task_id', $task->id)->first()?->pivot;
                return !$pivot || $pivot->status !== 'completed';
            });
        }

        return view('candidate.documents', compact('documents', 'pendingTasks'));
    }

    /**
     * Store a newly uploaded document.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('documents', 'public');
            $user = Auth::user();

            Document::create([
                'user_id' => $user->id,
                'title' => $request->title,
                'file' => $path,
            ]);

            // Auto-complete upload_document tasks for this user's program
            $candidature = $user->candidature;
            if ($candidature && $candidature->program_id) {
                $uploadTasks = Task::where('program_id', $candidature->program_id)
                    ->where('action_type', 'upload_document')
                    ->get();
                foreach ($uploadTasks as $task) {
                    $existing = $user->tasks()->where('task_id', $task->id)->first();
                    if (!$existing || $existing->pivot->status !== 'completed') {
                        $user->tasks()->syncWithoutDetaching([
                            $task->id => [
                                'status' => 'completed',
                                'completed_at' => now(),
                            ]
                        ]);
                    }
                }
            }

            return redirect()->route('candidate.documents.index')->with('success', __('Document téléchargé avec succès!'));
        }

        return back()->with('error', __('Échec du téléchargement du document.'));
    }

    /**
     * Remove the specified document.
     */
    public function destroy(Document $document)
    {
        // Safety check to ensure candidates only delete their own documents
        if ($document->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        Storage::disk('public')->delete($document->file);
        $document->delete();

        return redirect()->route('candidate.documents.index')->with('success', 'Document deleted successfully!');
    }
}
