<?php

namespace App\Repositories;

use App\Interfaces\RoleRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\Permission\Models\Role;

class RoleRepository implements RoleRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function paginateRoles(int $perPage = 10): LengthAwarePaginator
    {
        return Role::with('permissions')
            ->where('guard_name', 'web')
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): ?Role
    {
        return Role::with('permissions')
            ->where('guard_name', 'web')
            ->find($id);
    }

    public function findByName(string $name): ?Role
    {
        return Role::with('permissions')
            ->where('guard_name', 'web')
            ->where('name', $name)
            ->first();
    }

    public function create(array $data): Role
    {
        return Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);
    }

    public function update(Role $role, array $data): Role
    {
        $role->update($data);

        return $role->refresh()->load('permissions');
    }

    public function delete(Role $role): bool
    {
        return (bool) $role->delete();
    }
}
