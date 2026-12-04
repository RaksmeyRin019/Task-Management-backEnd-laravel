<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Permission;

interface PermissionServiceInterface
{
    public function getPermissions(): LengthAwarePaginator;

    public function getPermission(int $id): Permission;

    public function createPermission(array $data): Permission;

    public function updatePermission(int $id, array $data): Permission;

    public function deletePermission(int $id): bool;
}
