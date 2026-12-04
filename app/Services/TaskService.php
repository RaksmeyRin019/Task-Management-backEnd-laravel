<?php

namespace App\Services;

use App\Enums\TaskStatus;
use App\Enums\TaskPriority;
use App\Interfaces\TaskRepositoryInterface;
use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Interfaces\TaskServiceInterface;
use App\Models\Project;
use Illuminate\Support\Facades\Gate;
use Override;

class TaskService implements TaskServiceInterface
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository
    ) {}

    public function getTasks(
        int $userId,
        array $filters = []
    ): LengthAwarePaginator {
        return $this->taskRepository->paginateForUser(
            $userId,
            $filters
        );
    }

    public function getTask(int $id, int $userId): Task
    {
        $task = $this->taskRepository->findForUser($id, $userId);

        if (!$task) {
            abort(404);
        }

        return $task;
    }

    public function createTask(array $data, int $userId): Task
    {
        $project = Project::findOrFail($data['project_id']);

        Gate::authorize('create', [Task::class, $project]);

        $this->ensureProjectMembership($data['project_id'], $userId);

        $this->ensureAssigneeMembership(
            $data['project_id'],
            $data['assigned_to'] ?? null
        );

        $data['created_by'] = $userId;
        $data['status'] = $data['status'] ?? TaskStatus::PENDING->value;
        $data['priority'] = $data['priority'] ?? TaskPriority::MEDIUM->value;

        return DB::transaction(function () use ($data) {
            return $this->taskRepository->create($data);
        });
    }

    // code function updateTask old 

    // public function updateTask(
    //     int $id,
    //     array $data,
    //     int $userId
    // ): Task {

    //     $task = $this->getTask($id, $userId);

    //     Gate::authorize('update', $task);

    //     $projectId = $data['project_id'] ?? $task->project_id;

    //     $this->ensureProjectMembership($projectId, $userId);

    //     $this->ensureAssigneeMembership(
    //         $projectId,
    //         $data['assigned_to'] ?? $task->assigned_to
    //     );

    //     return DB::transaction(function () use ($task, $data) {
    //         return $this->taskRepository->update($task, $data);
    //     });
    // }

    // code function updateTask new
    public function updateTask(
        int $id,
        array $data,
        int $userId
    ): Task {
        $task = $this->getTask($id, $userId);

        // Check permission on the original task
        Gate::authorize('update', $task);

        $projectId = (int) ($data['project_id'] ?? $task->project_id);

        // Check membership in destination project
        $this->ensureProjectMembership($projectId, $userId);

        // If moving to another project, check create permission there
        if ($projectId !== (int) $task->project_id) {
            $newProject = Project::findOrFail($projectId);

            Gate::authorize('create', [Task::class, $newProject]);
        }

        $this->ensureAssigneeMembership(
            $projectId,
            isset($data['assigned_to'])
                ? (int) $data['assigned_to']
                : $task->assigned_to
        );

        return DB::transaction(function () use ($task, $data) {
            return $this->taskRepository->update($task, $data);
        });
    }

    public function deleteTask(int $id, int $userId): bool
    {
        $task = $this->getTask($id, $userId);

        Gate::authorize('delete', $task);

        return $this->taskRepository->delete($task);
    }
// code function ensureProjectMembership old

    // private function ensureProjectMembership(
    //     int $projectId,
    //     int $userId
    // ): void {
    //     $isMember = DB::table('project_user')
    //         ->where('project_id', $projectId)
    //         ->where('user_id', $userId)
    //         ->exists();

    //     if (!$isMember) {
    //         throw ValidationException::withMessages([
    //             'project_id' => 'You are not a member of this project.',
    //         ]);
    //     }
    // }

    // code function ensureAssigneeMembership new

    // private function ensureProjectMembership(
    //     int $projectId,
    //     int $userId
    // ): void {
    //     $isMember = Project::query()
    //         ->where('id', $projectId)
    //         ->where(function ($query) use ($userId) {
    //             $query->where('owner_id', $userId)
    //                 ->orWhereHas('users', function ($q) use ($userId) {
    //                     $q->where('users.id', $userId);
    //                 });
    //         })
    //         ->exists();

    //     if (! $isMember) {
    //         throw ValidationException::withMessages([
    //             'project_id' => 'You are not a member of this project.',
    //         ]);
    //     }
    // }

    private function ensureProjectMembership(int $projectId,int $userId): void {

        $isMember = Project::query()
            ->where('id', $projectId)
            ->where(function ($query) use ($userId) {
                $query->where('owner_id', $userId)
                    ->orWhereHas('members', function ($q) use ($userId) {
                        $q->where('users.id', $userId);
                    });
            })
            ->exists();

        if (! $isMember) {
            throw ValidationException::withMessages([
                'project_id' => 'You are not a member of this project.',
            ]);
        }
    }

    // code function ensureAssigneeMembership old

    // private function ensureAssigneeMembership(
    //     int $projectId,
    //     ?int $assigneeId
    // ): void {
    //     if (!$assigneeId) {
    //         return;
    //     }

    //     $isMember = DB::table('project_user')
    //         ->where('project_id', $projectId)
    //         ->where('user_id', $assigneeId)
    //         ->exists();

    //     if (!$isMember) {
    //         throw ValidationException::withMessages([
    //             'assigned_to' => 'The assigned user is not a project member.',
    //         ]);
    //     }
    // }

    // code function ensureAssigneeMembership new

    private function ensureAssigneeMembership(int $projectId,?int $assigneeId ): void {

        if (! $assigneeId) {
            return;
        }

        $isMember = Project::query()
            ->where('id', $projectId)
            ->where(function ($query) use ($assigneeId) {
                $query->where('owner_id', $assigneeId)
                    ->orWhereHas('members', function ($q) use ($assigneeId) {
                        $q->where('users.id', $assigneeId);
                    });
            })
            ->exists();

        if (! $isMember) {
            throw ValidationException::withMessages([
                'assigned_to' => 'The assigned user is not a project member.',
            ]);
        }
    }

    
    public function assignTask(int $taskId,int $assigneeId,int $userId): Task {

        $task = $this->getTask($taskId, $userId);

        Gate::authorize('assign', $task);

        $this->ensureAssigneeMembership(
            $task->project_id,
            $assigneeId
        );

        return DB::transaction(function () use ($task, $assigneeId) {

            return $this->taskRepository->update(
                $task,
                [
                    'assigned_to' => $assigneeId,
                ]
            );
        });
    }

}