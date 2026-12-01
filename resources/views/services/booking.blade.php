@extends('layouts.app')

@section('title', 'Booking Layanan Service - WillGarage')

@section('content')
@php
    $packages = [
        'paket-berkala-5000' => [
            'name' => 'Paket Berkala 5.000 km',
            'price' => 450000,
            'items' => ['Oli Engine 4L', 'Original Filter Oli', 'Free Multi-Point Inspection'],
        ],
        'performa-mesin' => [
            'name' => 'Performa Mesin',
            'price' => 550000,
            'items' => ['Carbon Chamber Cleaner', 'Throttle Body Wash', 'Reset ECU & Diagnostic Scan'],
        ],
        'spooring-balancing' => [
            'name' => 'Spooring & Balancing',
            'price' => 300000,
            'items' => ['Computerized 3D Balancing', 'Balancing 4 Roda', 'Nitrogen Refill 4 Ban'],
        ],
    ];
    $selectedKey = request('paket', 'paket-berkala-5000');
    $selectedPackage = $packages[$selectedKey] ?? $packages['paket-berkala-5000'];
@endphp

<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2 border-bottom gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: #f96714;">Booking Layanan Service</h1>
            <p class="text-muted mb-0">Lengkapi data kendaraan dan jadwal kedatangan di WillGarage.</p>
        </div>
        <a href="{{ url('/services') }}" class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3">
            &larr; Kembali ke Katalog
        </a>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="bg-white border rounded-4 p-4">
                <form action="#" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="package_key" class="form-label fw-semibold">Paket Layanan</label>
                        <select id="package_key" name="package_key" class="form-select">
                            @foreach ($packages as $key => $pkg)
                                <option value="{{ $key }}" @selected($key === $selectedKey)>
                                    {{ $pkg['name'] }} - Rp {{ number_format($pkg['price'], 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="vehicle_info" class="form-label fw-semibold">Kendaraan &amp; Nomor Plat</label>
                        <input type="text" id="vehicle_info" name="vehicle_info" class="form-control"
                               placeholder="Contoh: Honda Brio - D 1234 ABC">
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="booking_date" class="form-label fw-semibold">Tanggal Service</label>
                            <input type="date" id="booking_date" name="booking_date" class="form-control">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="booking_time" class="form-label fw-semibold">Jam Kedatangan</label>
                            <input type="time" id="booking_time" name="booking_time" class="form-control">
                        </div>
                    </div>

                    <button type="submit" class="btn text-white fw-semibold px-4 py-2 rounded-3"
                            style="background-color: #f96714;">
                        Konfirmasi Booking
                    </button>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="bg-white border rounded-4 p-4">
                <h2 class="h5 fw-bold mb-2" style="color: #f96714;">{{ $selectedPackage['name'] }}</h2>
                <ul class="list-unstyled text-secondary mb-3 lh-lg">
                    @foreach ($selectedPackage['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
                <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                    <span class="text-muted">Estimasi Biaya</span>
                    <span class="fs-5 fw-bold text-dark">
                        Rp {{ number_format($selectedPackage['price'], 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection