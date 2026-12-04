<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Role;

interface RoleServiceInterface
{
    public function getRoles(): LengthAwarePaginator;

    public function getRole(int $id): Role;

    public function createRole(array $data): Role;

    public function updateRole(int $id, array $data): Role;

    public function deleteRole(int $id): bool;

    public function syncPermissions(int $id, array $permissions): Role;
}
