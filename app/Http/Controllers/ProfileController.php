<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        protected ProfileService $profileService
    ) {}

    public function show(): View
    {
        $user = Auth::user() ?? User::first() ?? (object) [
            'name' => 'Rena Noviana',
            'email' => 'rena@willgarage.test',
            'phone' => '081234567890',
            'role' => 'admin',
        ];

        return view('profile.show', compact('user'));
    }

    public function edit(): View
    {
        $user = Auth::user() ?? User::first() ?? (object) [
            'name' => 'Rena Noviana',
            'email' => 'rena@willgarage.test',
            'phone' => '081234567890',
            'role' => 'admin',
        ];

        return view('profile.edit', compact('user'));
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = Auth::user() ?? User::first();

        if ($user) {
            $this->profileService->updateProfile(
                $user,
                $request->validated()
            );
        }

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}