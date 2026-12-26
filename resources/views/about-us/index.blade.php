@extends('layouts.app')

@section('title', 'About Us - WillGarage')

@push('styles')
    <style>
        .wg-page-heading {
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--wg-orange, #ff6b00);
            margin-bottom: 18px;
        }
        .wg-hero-box {
            background-color: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 14px;
            padding: 32px 24px;
            text-align: center;
            margin-bottom: 24px;
        }
        .wg-hero-logo {
            width: 72px;
            height: 72px;
            border-radius: 16px;
            background: rgba(255, 107, 0, 0.12);
            border: 2px solid rgba(255, 107, 0, 0.35);
            color: var(--wg-orange, #ff6b00);
            font-weight: 900;
            font-size: 1.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }
        .wg-dev-card {
            background-color: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 14px;
            padding: 22px 18px;
            text-align: center;
            height: 100%;
        }
        .wg-dev-icon {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            border: 2px solid #0f172a;
            color: #0f172a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            font-weight: 800;
            font-size: 1.2rem;
        }
        .wg-dev-name {
            color: var(--wg-orange, #ff6b00);
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 4px;
        }
        .wg-dev-meta {
            color: #64748b;
            font-size: 0.85rem;
            margin-bottom: 4px;
        }
        .wg-dev-link {
            color: #64748b;
            font-size: 0.82rem;
            text-decoration: none;
            word-break: break-all;
        }
        .wg-dev-link:hover {
            color: var(--wg-orange, #ff6b00);
            text-decoration: underline;
        }
    </style>
@endpush

@section('content')
    <h1 class="wg-page-heading">About Us</h1>

    <section class="wg-hero-box">
        <div class="wg-hero-logo">WG</div>
        <h2 class="h4 fw-bold text-dark mb-1">Will Garage</h2>
        <p class="text-muted mb-0">Sistem Pencatatan dan Penjadwalan Servis Kendaraan</p>
    </section>

    <section>
        <div class="row g-4">
            @foreach ($developers ?? [] as $dev)
                <div class="col-md-6 col-lg-4">
                    <div class="wg-dev-card">
                        <div class="wg-dev-icon">
                            {{ strtoupper(substr($dev['name'], 0, 1)) }}
                        </div>
                        <div class="wg-dev-name">{{ $dev['name'] }}</div>
                        <div class="wg-dev-meta">NIM. {{ $dev['nim'] }} - {{ $dev['role'] }}</div>
                        @if (!empty($dev['github']))
                            <a href="{{ $dev['github'] }}" target="_blank" rel="noopener" class="wg-dev-link">
                                {{ $dev['github'] }}
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection