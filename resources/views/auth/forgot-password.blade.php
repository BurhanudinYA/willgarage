@extends('layouts.guest')

@section('title', 'Lupa Password - WillGarage')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<main class="wg-auth-wrapper">
    <div class="wg-auth-card">
        <div class="wg-auth-logo-box">
            <img src="{{ asset('images/logo-wg-light.png') }}" alt="WillGarage Logo" class="wg-auth-logo">
        </div>

        <div class="wg-auth-header">
            <h1 class="wg-auth-title">Lupa Password?</h1>
            <p class="wg-auth-subtitle">
                Masukkan alamat email yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang password akun kamu.
            </p>
        </div>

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

        <form action="{{ Route::has('password.email') ? route('password.email') : '#' }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label text-wg-orange wg-auth-label">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control wg-auth-input"
                    placeholder="Masukkan alamat email terdaftar"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
                @error('email')
                    <span class="text-wg-orange wg-auth-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="wg-auth-submit-box">
                <button type="submit" id="btnForgotPassword" class="btn btn-wg-orange wg-auth-submit" disabled>
                    Kirim Link Reset
                </button>
            </div>

            <p class="wg-auth-footer-text">
                Ingat password kamu?
                <a href="{{ route('login') }}" class="text-wg-orange wg-auth-footer-link">Sign In</a>
            </p>
        </form>
    </div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}"></script>
@endpush
