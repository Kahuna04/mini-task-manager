<?php

namespace App\Http\Controllers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    use AuthorizesRequests;
    /**
     * Store a newly created task under the project.
     */
    public function store(StoreTaskRequest $request, Project $project): RedirectResponse
    {
        $project->tasks()->create($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Task added successfully!');
    }

    /**
     * Show the form for editing the task.
     */
    public function edit(Project $project, Task $task): View
    {
        $this->authorize('update', $project);

        abort_unless($task->project_id === $project->id, 404);

        $statuses = TaskStatus::cases();
        $priorities = TaskPriority::cases();

        return view('tasks.edit', compact('project', 'task', 'statuses', 'priorities'));
    }

    /**
     * Update the specified task.
     */
    public function update(UpdateTaskRequest $request, Project $project, Task $task): RedirectResponse
    {
        abort_unless($task->project_id === $project->id, 404);

        $task->update($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Task updated successfully!');
    }

    /**
     * Quick toggle completion status.
     */
    public function toggle(Request $request, Project $project, Task $task): RedirectResponse
    {
        $this->authorize('update', $project);
        abort_unless($task->project_id === $project->id, 404);

        $newStatus = $task->status === TaskStatus::COMPLETED
            ? TaskStatus::PENDING
            : TaskStatus::COMPLETED;

        $task->update(['status' => $newStatus]);

        return back()->with('success', "Task marked as {$newStatus->label()}!");
    }

    /**
     * Soft delete a task.
     */
    public function destroy(Project $project, Task $task): RedirectResponse
    {
        $this->authorize('update', $project);
        abort_unless($task->project_id === $project->id, 404);

        $task->delete();

        return back()->with('success', 'Task moved to trash.');
    }

    /**
     * List trashed tasks for this project.
     */
    public function trash(Project $project): View
    {
        $this->authorize('view', $project);

        $trashedTasks = $project->tasks()->onlyTrashed()->latest('deleted_at')->paginate(15);

        return view('tasks.trash', compact('project', 'trashedTasks'));
    }

    /**
     * Restore a soft-deleted task.
     */
    public function restore(Project $project, int $taskId): RedirectResponse
    {
        $this->authorize('update', $project);

        $task = $project->tasks()->onlyTrashed()->where('id', $taskId)->firstOrFail();
        $task->restore();

        return back()->with('success', 'Task restored successfully!');
    }

    /**
     * Permanently delete a task.
     */
    public function forceDelete(Project $project, int $taskId): RedirectResponse
    {
        $this->authorize('update', $project);

        $task = $project->tasks()->onlyTrashed()->where('id', $taskId)->firstOrFail();
        $task->forceDelete();

        return back()->with('success', 'Task permanently deleted.');
    }
}
