<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Interfaces\TaskServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Api\Task\StoreTaskRequest;
use App\Http\Requests\Api\Task\UpdateTaskRequest;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected TaskServiceInterface $taskService)
    {
        //
    }

    // GET: all tasks
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Task::class);
        
        $filters = $request->only([
            'search',
            'status',
            'priority',
            'project_id',
            'per_page',
        ]);

        $tasks = $this->taskService->getTasks($request->user()->id, $filters);

        return response()->json([
            'success' => true,
            'message' => 'Tasks retrieved successfully.',
            'data' => $tasks
        ], 200);
    }

    // GET: task details
    public function show(Request $request, int $id): JsonResponse
    {
        $task = $this->taskService->getTask($id, $request->user()->id);

        $this->authorize('view', $task);

        return response()->json([
            'success' =>true,
            'message' => 'Task details retrieved successfully.',
            'data' => $task,
        ], 200);
    }

    // POST: create a new task
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $this->authorize('create', Task::class);

        $task = $this->taskService->createTask(
            $request->validated(),
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully.',
            'data' => $task->load([
                'project',
                'creator',
                'assignee'
            ]),
        ], 201);
    }

    // PUT: update a task
    public function update(UpdateTaskRequest $request, int $id): JsonResponse
    {
        $task = $this->taskService->updateTask(
            $id,
            $request->validated(),
            $request->user()->id
        );

        $this->authorize('update', $task);

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully.',
            'data' => $task->load([
                'project',
                'creator',
                'assignee'
            ]),
        ], 200);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $task = $this->taskService->getTask($id,$request->user()->id);

        $this->authorize('delete', $task);

        $this->taskService->deleteTask($id, $request->user()->id);

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully.',
        ], 200);
    }

    public function assign(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'assigned_to' => ['required', 'integer', 'exists:users,id'],
        ]);

        $task = $this->taskService->assignTask($id,$validated['assigned_to'], $request->user()->id);

        return response()->json([
            'success' => true,
            'message' => 'Task assigned successfully.',
            'data' => $task->load(['project', 'creator', 'assignee'])
        ], 200);
    }
}
