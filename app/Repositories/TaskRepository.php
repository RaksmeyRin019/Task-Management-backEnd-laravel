<?php

namespace App\Repositories;

use App\Interfaces\TaskRepositoryInterface;
use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskRepository implements TaskRepositoryInterface
{
    public function paginateForUser(int $userId,array $filters = [],int $perPage = 10): LengthAwarePaginator {

        // $query = Task::query()
        //     ->with(['project', 'creator', 'assignee'])
        //     ->whereHas('project.users', function ($q) use ($userId) {
        //         $q->where('users.id', $userId);
        //     });

        $query = Task::query()
            ->with(['project', 'creator', 'assignee'])
            ->whereHas('project', function ($q) use ($userId) {
                $q->where('owner_id', $userId)
                ->orWhereHas('members', function ($memberQuery) use ($userId) {
                    $memberQuery->where('users.id', $userId);
                });
            });

        // Search
        if (!empty($filters['search'])) {
            $query->where('title', 'like', '%' . $filters['search'] . '%');
        }

        // Filter Status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter Priority
        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        // Filter Project
        if (!empty($filters['project_id'])) {
            $query->where('project_id', $filters['project_id']);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function findForUser(int $id, int $userId): ?Task
    {
        // return Task::with([
        //     'project',
        //     'creator',
        //     'assignee',
        //     'comments.user',
        //     'attachments',
        // ])
        // ->where(function ($query) use ($userId) {
        //     $query->whereHas('project', function ($q) use ($userId) {
        //         $q->where('owner_id', $userId);
        //     })
        //     ->orWhereHas('project.users', function ($q) use ($userId) {
        //         $q->where('users.id', $userId);
        //     });
        // })
        // ->find($id);

        return Task::with([
            'project',
            'creator',
            'assignee',
            'comments.user',
            'attachments',
            ])
            ->where('id', $id)
            ->whereHas('project', function ($query) use ($userId) {

                $query->where(function ($q) use ($userId) {

                    $q->where('owner_id', $userId)

                    ->orWhereHas('members', function ($memberQuery) use ($userId) {
                        $memberQuery->where('users.id', $userId);
                    });

                });

            })
            ->first();
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);

        return $task->refresh();
    }

    public function delete(Task $task): bool
    {
        return (bool) $task->delete();
    }
}