<?php

namespace App\Http\Controllers;

use App\Http\Requests\Settings\UpdateProfileRequest;
use App\Http\Requests\Settings\UpdatePasswordRequest;
use App\Interfaces\SettingServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected SettingServiceInterface $settingService
    )
    {
        //
    }

    public function index()
    {
        return view('settings.index', [
            'user' => auth()->user(),
        ]);
    }

    public function updateProfile(
        UpdateProfileRequest $request
    ): RedirectResponse {
        $this->settingService->updateProfile(
            $request->user(),
            $request->validated()
        );

        return back()->with(
            'success',
            'Profile updated successfully.'
        );
    }

    public function password(): View
    {
        return view('settings.password');
    }

    public function updatePassword(
        UpdatePasswordRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        $this->settingService->updatePassword(
            $request->user(),
            $data['current_password'],
            $data['password']
        );

        return back()->with(
            'success',
            'Password changed successfully.'
        );
    }
}
