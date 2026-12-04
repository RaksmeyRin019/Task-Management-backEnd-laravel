<?php

namespace App\Interfaces;

use App\Models\User;

interface SettingServiceInterface
{
    public function updateProfile(User $user, array $data): User;

    public function updatePassword(
        User $user,
        string $currentPassword,
        string $newPassword
    ): void;
}
