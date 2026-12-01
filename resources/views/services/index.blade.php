@extends('layouts.app')

@section('title', 'Layanan Service - WillGarage')

@section('content')
@php
    $servicePackages = [
        [
            'slug' => 'paket-berkala-5000',
            'name' => 'Paket Berkala 5.000 km',
            'items' => [
                'Oli Engine 4L',
                'Original Filter Oli',
                'Free Multi-Point Inspection',
            ],
            'price' => 450000,
        ],
        [
            'slug' => 'performa-mesin',
            'name' => 'Performa Mesin',
            'items' => [
                'Carbon Chamber Cleaner',
                'Throttle Body Wash',
                'Reset ECU & Diagnostic Scan',
            ],
            'price' => 550000,
        ],
        [
            'slug' => 'spooring-balancing',
            'name' => 'Spooring & Balancing',
            'items' => [
                'Computerized 3D Balancing',
                'Balancing 4 Roda',
                'Nitrogen Refill 4 Ban',
            ],
            'price' => 300000,
        ],
    ];
@endphp

<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2 border-bottom gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: #f96714;">Layanan Service &amp; Perbaikan</h1>
            <p class="text-muted mb-0">Kelola daftar layanan servis mobil dan motor WillGarage.</p>
        </div>
        <a href="{{ url('/services/vehicles/create') }}" class="btn btn-dark fw-semibold px-3 py-2 rounded-3">
            Tambah Kendaraan +
        </a>
    </div>

    <div class="row g-4">
        @foreach ($servicePackages as $package)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="bg-white border rounded-4 p-4 h-100 d-flex flex-column justify-content-between text-center">
                    <div>
                        <h2 class="h5 fw-bold mb-3" style="color: #f96714;">{{ $package['name'] }}</h2>
                        <ul class="list-unstyled text-secondary mb-4 lh-lg">
                            @foreach ($package['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="pt-3 border-top">
                        <div class="fs-5 fw-bold text-dark mb-3">
                            Rp {{ number_format($package['price'], 0, ',', '.') }}
                        </div>
                        <a href="{{ url('/services/booking?paket=' . $package['slug']) }}"
                           class="btn text-white fw-semibold px-4 py-2 rounded-3"
                           style="background-color: #f96714;">
                            Pilih Paket
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection