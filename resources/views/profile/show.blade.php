@extends('layouts.app')

@section('title', 'Profil Saya - WillGarage')

@push('styles')
    <link href="{{ asset('css/profile.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-3 px-3 px-lg-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden w-100">
        <div class="px-4 py-3 d-flex align-items-center justify-content-between wg-profile-header">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/logo-wg-light.png') }}" alt="WillGarage" class="wg-profile-logo">
                <div>
                    <div class="small fw-semibold text-uppercase wg-profile-kicker">WillGarage</div>
                    <h1 class="h5 mb-0 fw-bold text-white">Profil Pengguna</h1>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}" class="btn btn-sm fw-semibold px-3 py-2 wg-profile-btn-primary">
                Edit Profil
            </a>
        </div>

        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success border-0 rounded-3 mb-4" role="alert" data-profile-alert>
                    {{ session('success') }}
                </div>
            @endif

            <div class="d-flex align-items-center gap-3 pb-4 mb-4 border-bottom">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4 flex-shrink-0 wg-profile-avatar">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>

                <div>
                    <h2 class="h5 fw-bold mb-1 wg-profile-navy">{{ $user->name }}</h2>
                    <div class="text-muted small mb-2">{{ $user->email }}</div>
                    <span class="badge rounded-pill px-3 py-1 wg-profile-role-badge">
                        {{ $user->role }}
                    </span>
                </div>
            </div>

            <div class="list-group list-group-flush">
                <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Nama Lengkap</span>
                    <span class="fw-semibold wg-profile-navy">{{ $user->name }}</span>
                </div>
                <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Email</span>
                    <span class="fw-semibold wg-profile-navy">{{ $user->email }}</span>
                </div>
                <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">No. Telepon</span>
                    <span class="fw-semibold wg-profile-navy">{{ $user->phone ?? '-' }}</span>
                </div>
                <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center border-bottom-0">
                    <span class="text-muted small">Role</span>
                    <span class="fw-semibold wg-profile-role-text">{{ $user->role }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/profile.js') }}"></script>
@endpush