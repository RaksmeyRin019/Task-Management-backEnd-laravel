<?php

namespace App\Services;

use App\Interfaces\ProjectRepositoryInterface;
use App\Interfaces\ProjectServiceInterface;
use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Collection;

class ProjectService implements ProjectServiceInterface
{
    public function __construct(
        protected ProjectRepositoryInterface $projectRepository
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Project Management
    |--------------------------------------------------------------------------
    */

    public function getProjects(
        int $userId,
        array $filters = []
    ): LengthAwarePaginator {
        return $this->projectRepository->paginateForUser(
            $userId,
            $filters
        );
    }

    public function getProject(int $id, int $userId): Project
    {
        return $this->projectRepository->findForUser($id, $userId)
            ?? abort(404, 'Project not found.');
    }

    public function createProject(array $data, int $userId): Project
    {
        return DB::transaction(function () use ($data, $userId) {

            $data['owner_id'] = $userId;

            $project = $this->projectRepository->create($data);

            // Add owner as project member.
            $project->users()->attach($userId, [
                'role' => 'owner',
            ]);

            return $project;
        });
    }

    public function updateProject(
        int $id,
        array $data,
        int $userId
    ): Project {
        $project = $this->getProject($id, $userId);

        $this->ensureOwner($project, $userId);

        $this->projectRepository->update($project, $data);

        return $project->fresh(['owner', 'users']);
    }

    public function deleteProject(int $id, int $userId): bool
    {
        $project = $this->getProject($id, $userId);

        $this->ensureOwner($project, $userId);

        return DB::transaction(function () use ($project) {

            $project->users()->detach();

            return $this->projectRepository->delete($project);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Project Team Members
    |--------------------------------------------------------------------------
    */

    public function getProjectMembers(Project $project): Collection
    {
        return $this->projectRepository->getProjectMembers($project);
    }

    public function getAvailableUsers(Project $project): Collection
    {
        return $this->projectRepository->getAvailableUsers($project);
    }

    public function updateMemberRole(int $id, int $memberId, string $role, int $userId): Project
    {
        $project = $this->getProject($id, $userId);

        return DB::transaction(function () use (
            $project,
            $memberId,
            $role,
            $userId
        ){
            // Check permission.
            $this->ensureCanManageMembers($project, $userId);

            if (!in_array($role, ['manager', 'member'], true)) {
                throw ValidationException::withMessages([
                    'role' => 'Invalid member role.',
                ]);
            }

            if ((int) $memberId === (int) $project->owner_id) {
                throw ValidationException::withMessages([
                    'member_id' => 'You cannot change the project owner role.',
                ]);
            }

            $memberRole = $this->projectRepository->getMemberRole(
                $project,
                $memberId
            );

            if ($memberRole === null) {
                throw ValidationException::withMessages([
                    'member_id' => 'This user is not a project member.',
                ]);
            }

            $this->projectRepository->updateMemberRole(
                $project,
                $memberId,
                $role
            );

            return $project->fresh(['owner', 'users']);
        });
    }

    /**
     * Add one member to project.
     */
    public function addMember(
        Project $project,
        int $actorId,
        int $memberId,
        string $role = 'member'
    ): Project {
        return DB::transaction(function () use (
            $project,
            $actorId,
            $memberId,
            $role
        ) {

            // Check permission.
            $this->ensureCanManageMembers($project, $actorId);

            // Only manager and member roles are allowed.
            if (!in_array($role, ['manager', 'member'], true)) {
                throw ValidationException::withMessages([
                    'role' => 'Invalid member role.',
                ]);
            }

            // Check if user is already a project member.
            $existingRole = $this->projectRepository->getMemberRole(
                $project,
                $memberId
            );

            if ($existingRole !== null) {
                throw ValidationException::withMessages([
                    'user_id' => 'This user is already a project member.',
                ]);
            }

            // Add member.
            $this->projectRepository->addMember(
                $project,
                $memberId,
                $role
            );

            return $project->fresh(['owner', 'users']);
        });
    }

    /**
     * Add multiple members to project.
     */
    public function addMembers(
        int $id,
        array $members,
        int $userId
    ): Project {
        $project = $this->getProject($id, $userId);

        $this->ensureOwner($project, $userId);

        return DB::transaction(function () use ($project, $members) {

            foreach ($members as $memberId) {

                if ((int) $memberId === (int) $project->owner_id) {
                    continue;
                }

                $existingRole = $this->projectRepository->getMemberRole(
                    $project,
                    (int) $memberId
                );

                if ($existingRole !== null) {
                    continue;
                }

                $this->projectRepository->addMember(
                    $project,
                    (int) $memberId,
                    'member'
                );
            }

            return $project->fresh(['owner', 'users']);
        });
    }

    /**
     * Remove member from project.
     */
    public function removeMember(
    int $id,
    int $memberId,
    int $userId
): Project {
    $project = $this->getProject($id, $userId);

    return DB::transaction(function () use (
        $project,
        $memberId,
        $userId
    ) {

        $this->ensureCanManageMembers($project, $userId);

        // Prevent removing project owner.
        if ((int) $memberId === (int) $project->owner_id) {
            throw ValidationException::withMessages([
                'member_id' => 'You cannot remove the project owner.',
            ]);
        }

        // Check whether member exists in this project.
        $memberRole = $this->projectRepository->getMemberRole(
            $project,
            $memberId
        );

        if ($memberRole === null) {
            throw ValidationException::withMessages([
                'member_id' => 'This user is not a project member.',
            ]);
        }

        $this->projectRepository->removeMember(
            $project,
            $memberId
        );

        return $project->fresh(['owner', 'users']);
    });
}

    /*
    |--------------------------------------------------------------------------
    | Authorization
    |--------------------------------------------------------------------------
    */

    private function ensureOwner(Project $project, int $userId): void
    {
        if ((int) $project->owner_id !== $userId) {
            abort(403, 'Only the project owner can perform this action.');
        }
    }

    private function ensureCanManageMembers(
        Project $project,
        int $userId
    ): void {
        $role = $this->projectRepository->getMemberRole(
            $project,
            $userId
        );

        if (!in_array($role, ['owner', 'manager'], true)) {
            throw new AuthorizationException(
                'You are not allowed to manage project members.'
            );
        }
    }
}
