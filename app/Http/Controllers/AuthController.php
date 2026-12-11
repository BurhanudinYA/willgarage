<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use App\Services\AuthService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class AuthController extends Controller {
    public function __construct(
        protected AuthService $authService
    ) {}

    public function showLoginForm(): View {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (!$this->authService->attemptLogin($credentials, $remember, $request)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Email atau password yang kamu masukkan salah.');
        }

        return redirect()->intended(route('homepage'));
    }

    public function showRegisterForm(): View {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse {
        try {
            $this->authService->registerCustomer($request->validated());

            return redirect()
                ->route('login')
                ->with('status', 'Registrasi berhasil! Silakan Sign In menggunakan akun kamu.');
        } catch (Exception $e) {
            Log::error('Gagal melakukan registrasi user: ' . $e->getMessage());

            return back()
                ->withInput($request->except('password'))
                ->with('error', 'Terjadi kesalahan saat membuat akun. Silakan coba lagi.');
        }
    }

    public function logout(Request $request): RedirectResponse {
        $this->authService->logout($request);

        return redirect()
            ->route('login');
    }

    public function showForgotPasswordForm(): View {
        return view('auth.forgot-password');
    }

    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse {
        $status = $this->authService->sendPasswordResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Tautan reset password telah dikirim ke email kamu.');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Gagal mengirim tautan reset password. Coba beberapa saat lagi.');
    }

    public function showResetPasswordForm(Request $request, string $token): View|RedirectResponse {
        $email = (string) $request->query('email', '');
        $user = User::where('email', $email)->first();

        if (!$user || !Password::tokenExists($user, $token)) {
            return redirect()
                ->route('password.request')
                ->with('erroe', ' Tautan reset password sudah tidak valid atau telah digunakan.');
        }

        return view ('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request): RedirectResponse {
        $status = $this->authService->resetUserPassword(
            $request->only('email', 'password', 'password_confirmation', 'token')
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Password berhasil diperbarui! Silakan Sign In dengan password baru.');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Token reset password tidak valid atau sudah kedaluwarsa.');
    }
}
