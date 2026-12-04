<?php

namespace App\Repositories;

use App\Models\Project;
use App\Models\User;
use App\Interfaces\ProjectRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function paginateForUser(
        int $userId,
        array $filters = [],
        int $perPage = 10
    ): LengthAwarePaginator {
        $query = Project::query()
            ->with('owner')
            ->withCount('tasks')
            ->whereHas('users', function ($q) use ($userId) {
                $q->where('users.id', $userId);
            });

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function findForUser(int $id, int $userId): ?Project
    {
        return Project::with([
            'owner',
            'users',
            'tasks.assignee',
            'tasks.creator',
        ])
        ->whereHas('users', function ($q) use ($userId) {
            $q->where('users.id', $userId);
        })
        ->find($id);
    }

    public function create(array $data): Project
    {
        return Project::create($data);
    }

    public function update(Project $project, array $data): bool
    {
        return $project->update($data);
    }

    public function delete(Project $project): bool
    {
        return $project->delete();
    }

    public function getAvailableUsers(Project $project): Collection
    {
        return User::whereDoesntHave('projects', function ($query) use ($project) {
            $query->where('projects.id', $project->id);
        })
            ->orderBy('name')
            ->get();
    }

    public function syncMembers(Project $project, array $members): void
    {
        $project->users()->sync($members);
    }

    public function getProjectMembers(Project $project): Collection
    {
        // return $project->users()
        //     ->orderBy('name')
        //     ->get();

        return $project->users()
            ->select('users.id', 'users.name', 'users.email')
            ->withPivot('role')
            ->get();
    }

    public function updateMemberRole(Project $project, int $userId, string $role): bool
    {
        return $project->users()->updateExistingPivot($userId, ['role' => $role]) > 0;
    }

    public function addMember(Project $project, int $userId, string $role): void
    {
        $project->users()->attach($userId, [
            'role' => $role,
        ]);
    }

    public function removeMember(Project $project, int $userId): void
    {
        $project->users()->detach($userId);
    }

    public function getMemberRole(Project $project, int $userId): ?string
    {
        $member = $project->users()
            ->where('users.id', $userId)
            ->first();

        return $member?->pivot?->role;
    }
}