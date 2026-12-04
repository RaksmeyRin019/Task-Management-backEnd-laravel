<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use App\Http\Resources\PermissionResource;
use App\Interfaces\PermissionServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function __construct(
        protected PermissionServiceInterface $permissionService
    ) {}

    // GET: List permissions
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Permission::class);
        
        $permissions = $this->permissionService->getPermissions();

        return PermissionResource::collection($permissions);
    }

    // POST: Create permission
    public function store(StorePermissionRequest $request): PermissionResource 
    {
        $this->authorize('create', Permission::class);

        $permission = $this->permissionService->createPermission(
            $request->validated()
        );

        return new PermissionResource($permission);
    }

    // GET: Show permission
    public function show(int $id): PermissionResource
    {
        $permission = $this->permissionService->getPermission($id);

        $this->authorize('view', $permission);

        return new PermissionResource($permission);
    }

    // PUT/PATCH: Update permission
    public function update(UpdatePermissionRequest $request, int $id): PermissionResource 
    {
        $permission = $this->permissionService->getPermission($id);

        $this->authorize('update', $permission);

        $permission = $this->permissionService->updatePermission(
            $id,
            $request->validated()
        );

        return new PermissionResource($permission);
    }

    // DELETE: Delete permission
    public function destroy(int $id): JsonResponse
    {
        $permission = $this->permissionService->getPermission($id);

        $this->authorize('delete', $permission);

        $this->permissionService->deletePermission($id);

        return response()->json([
            'success' => true,
            'message' => 'Permission deleted successfully.',
        ]);
    }
}
