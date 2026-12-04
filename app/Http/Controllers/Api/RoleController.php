<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\SyncRolePermissionRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Interfaces\RoleServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Contracts\Role;

class RoleController extends Controller
{
    public function __construct(
        protected RoleServiceInterface $roleService
    )
    {}

    public function index(): JsonResponse
    {

        $this->authorize('viewAny', Role::class);
        
        $roles = $this->roleService->getRoles();

        return response()->json([
            'success' => true,
            'message' => 'Roles retrieved successfully.',
            'data' => RoleResource::collection($roles),
            'meta' => [
                'current_page' => $roles->currentPage(),
                'last_page' => $roles->lastPage(),
                'per_page' => $roles->perPage(),
                'total' => $roles->total(),
            ],
        ]);
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        $this->authorize('create', Role::class);

        $role = $this->roleService->createRole($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Role created successfully.',
            'data' => new RoleResource($role),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $role = $this->roleService->getRole($id);

        $this->authorize('view', $role);

        return response()->json([
            'success' => true,
            'message' => 'Role retrieved successfully.',
            'data' => new RoleResource($role),
        ]);
    }

    public function update(UpdateRoleRequest $request, int $id): JsonResponse
    {
        $role = $this->roleService->getRole($id);

        $this->authorize('update', $role);

        $role = $this->roleService->updateRole($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Role updated successfully.',
            'data' => new RoleResource($role),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->roleService->deleteRole($id);

        $role = $this->roleService->deleteRole($id);

        $this->authorize('delete', $role);

        return response()->json([
            'success' => true,
            'message' => 'Role deleted successfully.',
        ]);
    }

    // public function syncPermissions(SyncRolePermissionRequest $request, int $id): JsonResponse
    // {
    //     $role = $this->roleService->getRole($id);

    //     $this->authorize('syncPermissions', $role);

    //     $role = $this->roleService->syncPermissions(
    //         $id,
    //         validated()['permissions']
    //     );

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Permissions assigned successfully.',
    //         'data' => new RoleResource($role),
    //     ]);
    // }

    public function syncPermissions(SyncRolePermissionRequest $request,int $id): RoleResource {
        
        $role = $this->roleService->getRole($id);

        $this->authorize('syncPermissions', $role);

        $role = $this->roleService->syncPermissions(
            $id,
            $request->validated()['permissions']
        );

        return new RoleResource($role);
    }
}
