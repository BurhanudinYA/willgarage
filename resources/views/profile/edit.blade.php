@extends('layouts.app')

@section('title', 'Edit Profil - WillGarage')

@section('content')
<div class="container-fluid py-3 px-3 px-lg-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden w-100">
        <div class="px-4 py-3 d-flex align-items-center justify-content-between" style="background-color: #0f1f38;">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('images/logo-wg-light.png') }}" alt="WillGarage" style="height: 36px; width: auto;">
                <div>
                    <div class="small fw-semibold text-uppercase" style="color: #fb923c; letter-spacing: 0.05em;">WillGarage</div>
                    <h1 class="h5 mb-0 fw-bold text-white">Edit Profil</h1>
                </div>
            </div>

            <a href="{{ route('profile.show') }}" class="btn btn-sm btn-outline-light">
                Kembali
            </a>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="card-body p-4">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold small" style="color: #0f1f38;">Nama Lengkap</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       maxlength="100"
                       required
                       class="form-control @error('name') is-invalid @enderror">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold small" style="color: #0f1f38;">Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       maxlength="100"
                       required
                       class="form-control @error('email') is-invalid @enderror">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="phone" class="form-label fw-semibold small" style="color: #0f1f38;">No. Telepon</label>
                <input type="text"
                       id="phone"
                       name="phone"
                       value="{{ old('phone', $user->phone ?? '') }}"
                       maxlength="20"
                       class="form-control @error('phone') is-invalid @enderror">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
                <button type="submit"
                        class="btn fw-semibold text-white px-4"
                        style="background-color: #f97316; border-color: #f97316;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection