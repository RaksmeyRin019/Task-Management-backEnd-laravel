<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use App\Models\Project;

class TaskPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view tasks', 'web');
    }

    public function view(User $user, Task $task): bool
    {
        return $user->hasPermissionTo('view tasks', 'web')
            && $this->isProjectMember($user, $task->project);
    }

    // Create task inside a project
    public function create(User $user, Project $project): bool
    {
        return $user->hasPermissionTo('create tasks', 'web')
            && $this->isProjectMember($user, $project);
    }

    public function update(User $user, Task $task): bool
    {
        if (! $user->hasPermissionTo('edit tasks', 'web')) {
            return false;
        }

        if (! $this->isProjectMember($user, $task->project)) {
            return false;
        }

        $projectRole = $this->getProjectRole(
            $user,
            $task->project
        );

        return in_array($projectRole, ['owner', 'manager'], true)
            || (int) $task->created_by === (int) $user->id
            || (int) $task->assigned_to === (int) $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        if (! $user->hasPermissionTo('delete tasks', 'web')) {
            return false;
        }

        if (! $this->isProjectMember($user, $task->project)) {
            return false;
        }

        $projectRole = $this->getProjectRole(
            $user,
            $task->project
        );

        return in_array($projectRole, ['owner', 'manager'], true)
            || (int) $task->created_by === (int) $user->id;
    }

    public function restore(User $user, Task $task): bool
    {
        return false;
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return false;
    }

    private function getProjectRole(User $user,Project $project): ?string {
        // Project owner
        if ((int) $project->owner_id === (int) $user->id) {
            return 'owner';
        }

        return $project->users()
            ->where('users.id', $user->id)
            ->first()?->pivot?->role;
    }

    private function isProjectMember(User $user, ?Project $project): bool {
        if (! $project) {
            return false;
        }

        return $this->getProjectRole($user, $project) !== null;
    }

    public function assign(User $user, Task $task): bool
    {
        return $task->created_by === $user->id;
    }
}
