@extends('layouts.guest')

@section('title', 'Sign In - WillGarage')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<main class="wg-auth-wrapper">
    <div class="wg-card bg-wg-navy wg-auth-card">
        <div class="wg-auth-logo-box">
            <img src="{{ asset('images/logo-wg-light.png') }}" alt="Logo WillGarage" class="wg-auth-logo">
        </div>

        <nav class="wg-auth-tabs" aria-label="Navigasi Autentikasi">
            <a href="{{ route('login') }}" class="wg-auth-tab active">Sign In</a>
            <a href="{{ route('register') }}" class="wg-auth-tab">Sign Up</a>
        </nav>

        @if (session('error'))
            <div class="wg-auth-alert" role="alert">
                {{ session('error') }}
            </div>
        @endif
        @if (session('status'))
            <div class="wg-auth-alert" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label text-wg-orange wg-auth-label">Email</label>

                <input type="email" id="email" name="email" class="form-control wg-auth-input" placeholder="Masukkan alamat email"
                value=" {{ old('email') }} " required autofocus>
                @error('email')
                    <span class="text-wg-orange wg-auth-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label text-wg-orange wg-auth-label">Password</label>
                <div class="wg-password-wrapper">
                    <input type="password" id="password" name="password" class="form-control wg-auth-input wg-password-input" placeholder="Masukkan password" required>
                    <button type="button" id="togglePassword" class="wg-password-toggle" aria-label="Tampilkan atau sembunyikan password">
                        <!-- ikon lihat password -->
                        <svg id="iconEyeOpen" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                        </svg>

                        <!-- ikon sembunyikan password -->
                        <svg id="iconEyeClosed" class="d-none" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                            <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                            <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <span class="text-wg-orange wg-auth-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="wg-auth-options">
                <label class="wg-auth-check" for="remember">
                    <input type="checkbox" id="remember" name="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>

                <a href="{{ Route::has('password.request') ? route('password.request') : '#' }}" class="wg-auth-forgot">
                    Lupa password?
                </a>
            </div>

            <div class="wg-auth-submit-box">
                <button type="submit" id="btnSignIn" class="btn btn-wg-orange wg-auth-submit" disabled>
                    Sign In
                </button>
            </div>

            <p class="wg-auth-footer-text">
                Belum punya akun ?
                <a href="{{ route('register') }}" class="text-wg-orange wg-auth-footer-link">Daftar sekarang</a>
            </p>
        </form>
    </div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}"></script>
@endpush
