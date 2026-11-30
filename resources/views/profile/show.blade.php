@extends('layouts.app')

@section('title', 'Profil Saya - WillGarage')

@section('content')
<div class="container-fluid py-3 px-3 px-lg-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden w-100">
        <div class="px-4 py-3 d-flex align-items-center justify-content-between" style="background-color: #0f1f38;">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/logo-wg-light.png') }}" alt="WillGarage" style="height: 36px; width: auto;">
                <div>
                    <div class="small fw-semibold text-uppercase" style="color: #fb923c; letter-spacing: 0.05em;">WillGarage</div>
                    <h1 class="h5 mb-0 fw-bold text-white">Profil Pengguna</h1>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}"
               class="btn btn-sm fw-semibold text-white px-3 py-2"
               style="background-color: #f97316; border-color: #f97316;">
                Edit Profil
            </a>
        </div>

        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-warning border-0 rounded-3 mb-4" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="d-flex align-items-center gap-3 pb-4 mb-4 border-bottom">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4 flex-shrink-0"
                     style="width: 64px; height: 64px; background-color: #0f1f38; color: #fb923c;">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>

                <div>
                    <h2 class="h5 fw-bold mb-1" style="color: #0f1f38;">{{ $user->name }}</h2>
                    <div class="text-muted small mb-2">{{ $user->email }}</div>
                    <span class="badge rounded-pill px-3 py-1" style="background-color: #ffedd5; color: #ea580c;">
                        {{ $user->role }}
                    </span>
                </div>
            </div>

            <div class="list-group list-group-flush">
                <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Nama Lengkap</span>
                    <span class="fw-semibold" style="color: #0f1f38;">{{ $user->name }}</span>
                </div>
                <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Email</span>
                    <span class="fw-semibold" style="color: #0f1f38;">{{ $user->email }}</span>
                </div>
                <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">No. Telepon</span>
                    <span class="fw-semibold" style="color: #0f1f38;">{{ $user->phone ?? '-' }}</span>
                </div>
                <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center border-bottom-0">
                    <span class="text-muted small">Role</span>
                    <span class="fw-semibold" style="color: #ea580c;">{{ $user->role }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection