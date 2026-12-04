<?php

namespace App\Repositories;

use App\Interfaces\PermissionRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Override;
use Spatie\Permission\Models\Permission;

class PermissionRepository implements PermissionRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function paginatePermissions(int $perPage = 10): LengthAwarePaginator {
        return Permission::query()
            ->where('guard_name', 'web')
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): ?Permission
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->find($id);
    }

    #[Override]
    public function findByName(array $name): Permission
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->where('name', $name)
            ->first();
    }

    public function create(array $data): Permission
    {
        return Permission::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);
    }

    public function update(Permission $permission,array $data): Permission {
        $permission->update([
            'name' => $data['name'],
        ]);

        return $permission->refresh();
    }

    public function delete(Permission $permission): bool
    {
        return (bool) $permission->delete();
    }
}
