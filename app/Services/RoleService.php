<?php

namespace App\Services;

use App\Interfaces\RoleRepositoryInterface;
use App\Interfaces\RoleServiceInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleService implements RoleServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected RoleRepositoryInterface $roleRepository
    )
    {}

    protected array $systemRoles = [
        'admin',
        'manager',
        'member',
        'viewer'
    ];

    public function getRoles(): LengthAwarePaginator
    {
        return $this->roleRepository->paginateRoles();
    }

    public function getRole(int $id): Role
    {
        $role = $this->roleRepository->findById($id);

        if (!$role) {
            abort(404, 'Role not found.');
        }

        return $role;
    }

    public function createRole(array $data): Role
    {
        $name = $data['name'];

        if (in_array($name, $this->systemRoles, true)) {
            throw ValidationException::withMessages([
                'name' => 'This system role already exits.',
            ]);
        }

        return $this->roleRepository->create($data);
    }

    public function updateRole(int $id, array $data): Role
    {
        $role = $this->getRole($id);

        if (in_array($role->name, $this->systemRoles, true)) {
            throw ValidationException::withMessages([
                'name' => 'System roles cannot be renamed.',
            ]);
        }

        return $this->roleRepository->update($role, $data);
    }

    public function deleteRole(int $id): bool
    {
        $role = $this->getRole($id);

        if (in_array($role->name, $this->systemRoles, true)) {
            throw ValidationException::withMessages([
                'role' => 'System roles cannot be deleted.',
            ]);
        }

        return $this->roleRepository->delete($role);
    }

    public function syncPermissions(int $id, array $permissions): Role
    {
        $role = $this->getRole($id);

        $permissionModels = Permission::query()
        ->where('guard_name', 'web')
        ->whereIn('name', $permissions)
        ->get();

        if ($permissionModels->count() !== count(array_unique($permissions))) {
            throw ValidationException::withMessages([
                'permissions' => 'One or more permissions are invalid.',
            ]);
        }

        return DB::transaction(function () use ($role, $permissionModels) {
            $role->syncPermissions($permissionModels);

            return $role->load('permissions');
        });
    }
}
