<?php

namespace App\Interfaces;

use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProjectServiceInterface
{
    public function getProjects(int $userId, array $filters = []): LengthAwarePaginator;

    public function getProject(int $id, int $userId): Project;

    public function createProject(array $data, int $userId): Project;

    public function updateProject(int $id, array $data, int $userId): Project;

    public function deleteProject(int $id, int $userId): bool;

    public function addMembers(int $id, array $members, int $userId): Project;

    public function removeMember(int $id, int $memberId, int $userId): Project;

    public function updateMemberRole(int $id, int $memberId, string $role, int $userId): Project;

    // Team Members
    public function getProjectMembers(Project $project): Collection;

    public function getAvailableUsers(Project $project): Collection;

    public function addMember(
        Project $project,
        int $actorId,
        int $memberId,
        string $role = 'member'
    ): Project;
}
