<?php

namespace App\Services;

use App\Interfaces\SettingServiceInterface;
use App\Interfaces\SettingRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SettingService implements SettingServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected SettingRepositoryInterface $settingRepository
    )
    {}

    public function updateProfile(User $user, array $data): User
    {
        return $this->settingRepository->updateProfile($user, $data);
    }

    public function updatePassword(User $user, string $currentPassword, string $newPassword): void
    {
        if (!Hash::check($currentPassword, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'current password is incorrect.',
            ]);
        }

        $this->settingRepository->updatePassword($user, Hash::make($newPassword));
    }
}
