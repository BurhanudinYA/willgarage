@extends('layouts.app')

@section('title', 'Penjadwalan & Service - WillGarage')

@push('styles')
<style>
    .wg-page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; flex-wrap: wrap; gap: 12px; }
    .wg-page-heading { color: #FF6500; font-size: 22px; font-weight: 700; margin: 0; }
    .btn-wg-navy { background-color: #0B192C; color: #fff; border: none; padding: 10px 20px; border-radius: 999px; font-size: 13px; font-weight: 600; cursor: pointer; }
    .board-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    @media (max-width: 992px) { .board-grid { grid-template-columns: 1fr; } }
    .board-column { background: #fff; border: 1px solid #64748B; border-radius: 16px; padding: 20px; min-height: 360px; }
    .column-title { text-align: center; font-size: 18px; font-weight: 600; color: #0F172A; margin-bottom: 18px; }
    .service-card { border: 1px solid #64748B; border-radius: 16px; padding: 20px 16px; text-align: center; margin-bottom: 18px; }
    .plate-text { font-size: 16px; font-weight: 700; margin-bottom: 8px; color: #0B192C; }
    .complaint-text { font-size: 14px; font-weight: 500; margin-bottom: 12px; color: #FF6500; }
    .meta-text { font-size: 13px; color: #1E293B; line-height: 1.5; }
    .btn-outline-wg { width: 85%; margin: 14px auto 0; display: block; background: #fff; border: 1px solid #64748B; color: #0F172A; padding: 9px; border-radius: 999px; font-size: 14px; font-weight: 600; cursor: pointer; }
    .btn-orange-full { width: 85%; margin: 14px auto 0; display: block; background: #FF6500; border: none; color: #fff; padding: 9px; border-radius: 999px; font-size: 14px; font-weight: 600; cursor: pointer; }
    .btn-navy-full { width: 85%; margin: 14px auto 0; display: block; background: #0B192C; border: none; color: #fff; padding: 9px; border-radius: 999px; font-size: 14px; font-weight: 600; text-decoration: none; }
</style>
@endpush

@section('content')
<div class="wg-page-header">
    <h1 class="wg-page-heading">Penjadwalan &amp; Service</h1>
    <button type="button" class="btn-wg-navy" onclick="document.getElementById('bookingFormPanel').classList.toggle('d-none')">
        + Booking Jadwal Service
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
@endif

<div id="bookingFormPanel" class="card p-3 mb-4 border-secondary rounded-4 d-none">
    <strong class="mb-2 d-block" style="color: #0B192C;">Buat Jadwal Service Baru</strong>
    <form action="{{ route('appointments.store') }}" method="POST" class="row g-3">
        @csrf
        <div class="col-md-3">
            <select name="vehicle_id" class="form-select" required>
                <option value="">-- Pilih Kendaraan --</option>
                @foreach ($vehicles as $vehicle)
                    <option value="{{ $vehicle->vehicle_id }}">{{ $vehicle->license_plate }} - {{ $vehicle->brand_and_model }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="service_id" class="form-select">
                <option value="">-- Pilih Paket Layanan --</option>
                @foreach ($services as $service)
                    <option value="{{ $service->service_id }}">{{ $service->name ?? $service->service_name ?? 'Layanan' }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="mechanic_id" class="form-select">
                <option value="">-- Tugaskan Mekanik --</option>
                @foreach ($mechanics as $mechanic)
                    <option value="{{ $mechanic->user_id }}">{{ $mechanic->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <input type="datetime-local" name="booking_date" class="form-control" required>
            <button type="submit" class="btn-wg-navy">Simpan</button>
        </div>
    </form>
</div>

<div class="board-grid">
    <div class="board-column">
        <div class="column-title">Menunggu Antrean</div>
        @forelse ($menunggu as $item)
            <div class="service-card">
                <div class="plate-text">{{ $item->vehicle->license_plate ?? '-' }}</div>
                <div class="complaint-text">{{ $item->serviceDetails->first()?->service?->name ?? 'Servis Umum' }}</div>
                <div class="meta-text">Pemilik : {{ $item->vehicle->user->name ?? '-' }}</div>
                <div class="meta-text">Mekanik : {{ $item->mechanic->name ?? 'Belum Ditugaskan' }}</div>
                <form action="{{ route('appointments.update-status', $item->appointment_id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Sedang Dikerjakan">
                    <button type="submit" class="btn-outline-wg">Mulai Kerjakan</button>
                </form>
            </div>
        @empty
            <p class="text-center text-muted small">Tidak ada antrean menunggu.</p>
        @endforelse
    </div>

    <div class="board-column">
        <div class="column-title">Sedang Dikerjakan</div>
        @forelse ($dikerjakan as $item)
            <div class="service-card">
                <div class="plate-text">{{ $item->vehicle->license_plate ?? '-' }}</div>
                <div class="complaint-text">{{ $item->serviceDetails->first()?->service?->name ?? 'Servis Umum' }}</div>
                <div class="meta-text">Pemilik : {{ $item->vehicle->user->name ?? '-' }}</div>
                <div class="meta-text">Mekanik : {{ $item->mechanic->name ?? '-' }}</div>
                <form action="{{ route('appointments.update-status', $item->appointment_id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Selesai">
                    <button type="submit" class="btn-orange-full">Selesai</button>
                </form>
            </div>
        @empty
            <p class="text-center text-muted small">Tidak ada unit yang sedang dikerjakan.</p>
        @endforelse
    </div>

    <div class="board-column">
        <div class="column-title">Selesai</div>
        @forelse ($selesai as $item)
            <div class="service-card">
                <div class="plate-text">{{ $item->vehicle->license_plate ?? '-' }}</div>
                <div class="complaint-text">{{ $item->serviceDetails->first()?->service?->name ?? 'Servis Umum' }}</div>
                <div class="meta-text">Pemilik : {{ $item->vehicle->user->name ?? '-' }}</div>
                <div class="meta-text">Mekanik : {{ $item->mechanic->name ?? '-' }}</div>
                <a href="{{ Route::has('cashier.index') ? route('cashier.index', ['appointment_id' => $item->appointment_id]) : '#' }}" class="btn-navy-full">
                    Pembayaran
                </a>
            </div>
        @empty
            <p class="text-center text-muted small">Belum ada servis selesai.</p>
        @endforelse
    </div>
</div>
@endsection
