<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(
        RegisterRequest $request
    ): RedirectResponse {
        $user = $this->authService->register(
            $request->validated()
        );

        auth()->login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Registration successful.');
    }

    public function login(
        LoginRequest $request
    ): RedirectResponse {
        $this->authService->login(
            $request->validated()
        );

        return redirect()
            ->intended(route('dashboard'))
            ->with('success', 'Welcome back!');
    }

    // public function logout(): RedirectResponse
    // {
    //     $this->authService->logout();

    //     return redirect()
    //         ->route('login')
    //         ->with('success', 'You have logged out.');
    // }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}