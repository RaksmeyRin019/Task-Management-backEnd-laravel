<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreUserRequest;
use App\Http\Requests\Api\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Interfaces\UserServiceInterface;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected UserServiceInterface $userService
    )
    {
        //
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', User::class);

        $users = $this->userService->getUsers(
            $request->only(['search', 'role'])
        );

        return UserResource::collection($users);
    }

    public function show(int $id)
    {

        $user = $this->userService->getUser($id);

        Gate::authorize('view', $user);

        return new UserResource($user);
    }

    public function store(StoreUserRequest $request)
    {
        Gate::authorize('create', User::class);

        $user = $this->userService->createUser($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'User created successfully.',
            'data' => new UserResource($user),
        ], 201);
    }

    public function update(UpdateUserRequest $request, int $id)
    {

        $user = $this->userService->getUser($id);

        Gate::authorize('update', $user);

        $user = $this->userService->updateUser($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully.',
            'data' => new UserResource($user),
        ]);
    }

    public function destroy(int $id)
    {

        $user = $this->userService->getUser($id);

        Gate::authorize('delete', $user);

        $this->userService->deleteUser($id);

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully.',
        ]);
    }

    public function updateRole(Request $request, int $id)
    {

        $user = $this->userService->getUser($id);

        Gate::authorize('update', $user);

        $validated = $this->$request->validate([
            'role' => ['required', 'string', 'exists:role,name'],
        ]);

        $user = $this->userService->assignRole($id, $validated['role']);

        return response()->json([
            'success' => true,
            'message' => 'User role update successfully.',
            'data' => new UserResource($user),
        ]);
    }
}
