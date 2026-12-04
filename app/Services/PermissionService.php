<?php

namespace App\Services;

use App\Interfaces\PermissionRepositoryInterface;
use App\Interfaces\PermissionServiceInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;

class PermissionService implements PermissionServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected PermissionRepositoryInterface $permissionRepository
    )
    {}

    public function getPermissions(): LengthAwarePaginator
    {
        return $this->permissionRepository->paginatePermissions();
    }

    public function getPermission(int $id): Permission
    {
        $permission = $this->permissionRepository->findById($id);

        if (!$permission) {
            abort(404, 'Permission not found.');
        }

        return $permission;
    }

    public function createPermission(array $data): Permission
    {
        $name = $data['name'];

        if ($this->permissionRepository->findByName($name)) {
            throw ValidationException::withMessages([
                'name' => 'This permission already exits.'
            ]);
        }

        return $this->permissionRepository->create($data);
    }

    public function updatePermission(int $id, array $data): Permission
    {
        $permission = $this->getPermission($id);

        $name = $data['name'];

        $existingPermission = $this->permissionRepository->findByName($name);

        if ($existingPermission && $existingPermission->id !== $permission->id) {
            throw ValidationException::withMessages([
                'name' => 'This permission name already exits.'
            ]);
        }

        return $this->permissionRepository->update($permission, $data);
    }

    public function deletePermission(int $id): bool
    {
        $permission = $this->getPermission($id);

        return $this->permissionRepository->delete($permission);
    }
}
