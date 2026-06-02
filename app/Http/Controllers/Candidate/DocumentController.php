<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Document;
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
        $documents = Auth::user()->documents()->latest()->get();
        return view('candidate.documents', compact('documents'));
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

            Document::create([
                'user_id' => Auth::id(),
                'title' => $request->title,
                'file' => $path,
            ]);

            return redirect()->route('candidate.documents.index')->with('success', 'Document uploaded successfully!');
        }

        return back()->with('error', 'Failed to upload document.');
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
