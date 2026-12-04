<?php

namespace App\Services;

use App\Interfaces\UserServiceInterface;
use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserService implements UserServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected UserRepositoryInterface $userRepository
    )
    {
        //
    }

    public function getUser(int $id): User
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
           abort(404, 'User not found.');
        }
        
        return $user;
    }

    public function createUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);

        $role = $data['role'] ?? 'member';
        unset($data['role']);

        return DB::transaction(function () use ($data, $role) {
            $user = $this->userRepository->create($data);

            $user->assignRole($role);

            return $user->load('roles');
        });
    }

    public function updateUser(int $id, array $data): User
    {
        $user = $this->getUser($id);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        unset($data['role']);

        return $this->userRepository->update($user, $data);
    }

    public function deleteUser(int $id): bool
    {
        $user = $this->getUser($id);

        return $this->userRepository->delete($user);
    }

    public function assignRole(int $id, string $role): User
    {
        $user = $this->getUser($id);

        $role = Role::findByName($role, 'web');

        $user->syncRoles([$role]);

        return $user->load('roles');
    }

    public function getUsers(array $filters = []): LengthAwarePaginator
    {
        return $this->userRepository->paginateUsers($filters);
    }
}
