@extends('layouts.app')

@section('title', 'About Us - Will Garage')

@push('styles')
<style>
    .wg-page-title {
        color: #f97316;
        font-weight: 700;
        font-size: 1.5rem;
    }
    .wg-hero-card,
    .wg-member-card {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .wg-member-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }
    .wg-logo-mark {
        font-size: 3rem;
        font-weight: 900;
        color: #f97316;
        letter-spacing: -2px;
        line-height: 1;
    }
    .wg-brand-title {
        color: #f97316;
        font-weight: 700;
        font-size: 1.35rem;
    }
    .wg-avatar-circle {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        border: 3px solid #1e293b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #1e293b;
        font-size: 2rem;
    }
    .wg-member-name {
        color: #f97316;
        font-weight: 700;
        font-size: 1.05rem;
    }
    .wg-github-link {
        color: #334155;
        text-decoration: none;
        font-size: 0.875rem;
        word-break: break-all;
    }
    .wg-github-link:hover {
        color: #f97316;
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
@php
    $members = [
        [
            'name' => 'Rena Noviana',
            'nim' => '2450081011',
            'role' => 'Backend',
            'github' => 'https://github.com/',
        ],
        [
            'name' => 'Burhanudin Yusuf Athallah',
            'nim' => '2450081014',
            'role' => 'Frontend',
            'github' => 'https://github.com/BurhanudinYA',
        ],
        [
            'name' => 'Muhamad Wildan',
            'nim' => '2450081018',
            'role' => 'Backend',
            'github' => 'https://github.com/',
        ],
        [
            'name' => 'Novelia Zahra Nudhar Hasan',
            'nim' => '2450081019',
            'role' => 'Backend',
            'github' => 'https://github.com/',
        ],
        [
            'name' => 'Fitian Abdurahman Assilmi',
            'nim' => '2450081034',
            'role' => 'Frontend',
            'github' => 'https://github.com/',
        ],
    ];
@endphp

<div class="container py-4">
    <h1 class="wg-page-title mb-4">About Us</h1>

    <div class="wg-hero-card text-center py-5 px-3 mb-4">
        @if (file_exists(public_path('images/NAMA_FILE_LOGO.png')))
            <img src="{{ asset('images/NAMA_FILE_LOGO.png') }}" alt="Logo Will Garage" height="72" class="mb-2">
        @else
            <div class="wg-logo-mark mb-2">WG</div>
        @endif
        <h2 class="wg-brand-title mb-2">Will Garage</h2>
        <p class="text-secondary mb-0">
            Sistem Pencatatan dan<br>Penjadwalan Servis Kendaraan
        </p>
    </div>

    <div class="row g-4 justify-content-between">
        @foreach ($members as $member)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="wg-member-card text-center p-4 h-100 d-flex flex-column justify-content-center align-items-center">
                    <div class="wg-avatar-circle mb-3">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div class="wg-member-name mb-1">{{ $member['name'] }}</div>
                    <div class="text-muted small mb-1">
                        NIM. {{ $member['nim'] }} - {{ $member['role'] }}
                    </div>
                    <a href="{{ $member['github'] }}" target="_blank" rel="noopener noreferrer" class="wg-github-link">
                        {{ $member['github'] }}
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection