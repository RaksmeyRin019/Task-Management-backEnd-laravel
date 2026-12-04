<?php

namespace App\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\User;

interface UserServiceInterface
{
    public function getUsers(array $filters = []): LengthAwarePaginator;

    public function getUser(int $id): User;

    public function createUser(array $data): User;

    public function updateUser(int $id, array $data): User;

    public function deleteUser(int $id): bool;

    public function assignRole(int $id, string $role): User;
}
