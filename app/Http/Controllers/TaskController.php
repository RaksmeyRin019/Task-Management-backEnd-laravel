<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Task;

class TaskController extends Controller
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    public function index(Request $request): View
    {
        $user = auth()->user();

        $filters = $request->only([
            'search',
            'status',
            'priority',
            'project_id',
        ]);

        $tasks = $this->taskService->getTasks(
            $user->id,
            $filters
        );

        $projects = $user->projects()->orderBy('name')->get();

        return view('tasks.index', compact(
            'tasks',
            'projects',
            'filters'
        ));
    }

    public function create(Project $project): View
    {
        $this->authorize('create', [Task::class, $project]);

        $user = auth()->user();

        $projects = $user->projects()->orderBy('name')->get();

        $members = User::whereHas('projects', function ($query) use ($projects) {
            $query->whereIn('projects.id', $projects->pluck('id'));
        })->orderBy('name')->get();

        return view('tasks.create', compact('projects', 'members'));
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $this->taskService->createTask(
            $request->validated(),
            auth()->id()
        );

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function show(int $id): View
    {
        $task = $this->taskService->getTask(
            $id,
            auth()->id()
        );

        return view('tasks.show', compact('task'));
    }

    public function edit(int $id, Task $task): View
    {
        $this->authorize('update', $task);

        $user = auth()->user();

        $task = $this->taskService->getTask($id, $user->id);

        $projects = $user->projects()->orderBy('name')->get();

        $members = User::whereHas('projects', function ($query) use ($projects) {
            $query->whereIn('projects.id', $projects->pluck('id'));
        })->orderBy('name')->get();

        return view('tasks.edit', compact(
            'task',
            'projects',
            'members'
        ));
    }

    public function update(
        UpdateTaskRequest $request,
        int $id
    ): RedirectResponse {

        $this->taskService->updateTask(
            $id,
            $request->validated(),
            auth()->id()
        );

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(int $id, Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $this->taskService->deleteTask(
            $id,
            auth()->id()
        );

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}