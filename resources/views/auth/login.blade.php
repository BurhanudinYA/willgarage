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

        <form action="{{ route('login') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label text-wg-orange wg-auth-label">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control wg-auth-input"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
                @error('email')
                    <span class="text-wg-orange wg-auth-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label text-wg-orange wg-auth-label">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control wg-auth-input"
                    required
                >
                @error('password')
                    <span class="text-wg-orange wg-auth-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="wg-auth-submit-box">
                <button type="submit" class="btn btn-wg-orange wg-auth-submit">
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
