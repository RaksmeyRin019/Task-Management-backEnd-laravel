<?php

namespace App\Interfaces;

use App\Models\User;

interface AuthServiceInterface
{
    public function register(array $data): User;

    public function loginApi(array $credentials): string;

    public function logoutApi(User $user): void;
}
