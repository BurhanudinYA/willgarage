<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthService {
    public function attemptLogin(array $credentials, bool $remember, Request $request): bool {
        if (!Auth::attempt($credentials, $remember)) {
            return false;
        }

        $request->session()->regenerate();

        return true;
    }

    public function registerCustomer(array $data): User {
        return DB::transaction(function () use ($data) {
            return User::create([
                'name' => trim($data['name']),
                'email' => strtolower(trim($data['email'])),
                'phone' => trim($data['phone']),
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_CUSTOMER,
            ]);
        });
    }

    public function logout(Request $request): void {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function resetUserPassword(array $credentials): string {
        return Password::reset($credentials, function (User $user, string $password){
            $user->forceFill([
                'password' => Hash::make($password),
            ])->setRememberToken(Str::random(60));

            $user->save();

            event(new PasswordReset($user));
        });
    }

    public function sendPasswordResetLink(array $credentials): string {
        return Password::sendResetLink($credentials);
    }
}
