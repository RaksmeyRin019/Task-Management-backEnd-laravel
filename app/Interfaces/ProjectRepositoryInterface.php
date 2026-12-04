<?php

namespace App\Interfaces;

use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProjectRepositoryInterface
{
    public function paginateForUser(
        int $userId,
        array $filters = [],
        int $perPage = 10
    ): LengthAwarePaginator;

    public function findForUser(int $id, int $userId): ?Project;

    public function create(array $data): Project;

    public function update(Project $project, array $data): bool;

    public function delete(Project $project): bool;

    public function getAvailableUsers(Project $project): Collection;

    public function syncMembers(Project $project, array $members): void;

    public function getProjectMembers(Project $project): Collection;

    public function addMember(Project $project, int $userId, string $role): void;

    public function removeMember(Project $project, int $userId): void;

    public function getMemberRole(Project $project, int $userId): ?string;

    public function updateMemberRole(Project $project, int $userId, string $role): bool;

}