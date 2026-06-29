<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Program;
use App\Models\Candidature;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $programs = Program::with('tasks')->latest()->get();
        return view('admin.tasks.index', compact('programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'action_type' => 'required|in:upload_document,complete_profile,submit_project,other',
            'due_date' => 'nullable|date',
        ]);

        $task = Task::create($request->only(['program_id', 'title', 'description', 'action_type', 'due_date']));

        $candidatures = Candidature::where('program_id', $request->program_id)->get();

        foreach ($candidatures as $candidature) {
            if ($candidature->user_id) {
                $candidature->user->tasks()->syncWithoutDetaching([
                    $task->id => ['status' => 'pending'],
                ]);
            }
        }

        $count = $candidatures->count();

        return redirect()->route('admin.tasks.index')
            ->with('success', "Tâche créée et assignée à {$count} candidat(s) du programme.");
    }

    public function destroy(Task $task)
    {
        $task->users()->detach();
        $task->delete();

        return redirect()->route('admin.tasks.index')
            ->with('success', 'Tâche supprimée avec succès.');
    }
}
