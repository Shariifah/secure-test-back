<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks for a project.
     */
    public function index(Project $project)
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()->latest()->paginate(15);

        return response()->json($tasks);
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request, Project $project)
    {
        $this->authorize('view', $project);

        $data = $request->validate([
            'title'    => 'required|string|max:200',
            'status'   => 'sometimes|in:todo,doing,done',
            'deadline' => 'nullable|date',
        ]);

        $task = $project->tasks()->create($data);

        return response()->json($task, 201);
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        $this->authorize('view', $task->project);

        return response()->json($task);
    }

    /**
     * Update the specified task.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize('view', $task->project);

        $data = $request->validate([
            'title'    => 'sometimes|string|max:200',
            'status'   => 'sometimes|in:todo,doing,done',
            'deadline' => 'nullable|date',
        ]);

        $task->update($data);

        return response()->json($task);
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task)
    {
        $this->authorize('view', $task->project);

        $task->delete();

        return response()->noContent();
    }
}
