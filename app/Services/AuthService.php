<?php

namespace App\Services;

use App\Interfaces\AuthRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Interfaces\AuthServiceInterface;

class AuthService implements AuthServiceInterface
{
    public function __construct(
        protected AuthRepositoryInterface $authRepository
    ) {}

    public function register(array $data): User
    {
        $data['password'] = Hash::make($data['password']);

        return $this->authRepository->register($data);
    }

    public function login(array $credentials): bool
    {
        $user = $this->authRepository->findByEmail(
            $credentials['email']
        );

        if (
            !$user ||
            !Hash::check($credentials['password'], $user->password)
        ) {
            throw ValidationException::withMessages([
                'email' => 'Email or password is incorrect.',
            ]);
        }

        Auth::login($user, $credentials['remember'] ?? false);

        request()->session()->regenerate();

        return true;
    }

    public function logout(): void
    {
        Auth::logout();

        request()->session()->invalidate();

        request()->session()->regenerateToken();
    }

    // API login - Generate Sanctum token
    public function loginApi(array $credentials): string
    {
        $user = $this->authRepository->findByEmail(
            $credentials['email']
        );

        if (!$user || !Hash::check($credentials['password'], $user->password)) 
            {
                throw ValidationException::withMessages([
                    'email' => 'Email or password is incorrect.',
                ]);
            }

        return $user->createToken('auth_token')->plainTextToken;
    }

    // API logout - Revoke Sanctum token 
    public function logoutApi(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}