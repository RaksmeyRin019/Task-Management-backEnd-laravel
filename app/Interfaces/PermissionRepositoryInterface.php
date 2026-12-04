<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Permission;

interface PermissionRepositoryInterface
{
    public function paginatePermissions(int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ?Permission;

    public function findByName(array $name): Permission;

    public function create(array $data): Permission;

    public function update(Permission $permission, array $data): Permission;

    public function delete(Permission $permission): bool;
}
