<?php

namespace App\Interfaces;

use App\Models\User;

interface SettingRepositoryInterface
{
    public function updateProfile(User $user, array $data): User;

    public function updatePassword(User $user, string $password): void;
}
