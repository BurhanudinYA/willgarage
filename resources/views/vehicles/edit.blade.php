@extends('layouts.app')

@section('title', 'Edit Kendaraan - WillGarage')

@push('styles')
    <link href="{{ asset('css/vehicles.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="wg-vehicles-page">
        <div class="wg-form-header">
            <h1 class="wg-page-heading m-0">Edit Kendaraan</h1>
            <div class="wg-form-actions">
                <a href="{{ route('vehicles.index') }}" class="wg-btn-secondary">Kembali ke Daftar</a>
                <a href="{{ route('vehicles.show', $vehicle->vehicle_id) }}" class="wg-btn-secondary">Detail</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="wg-alert wg-alert-error">
                <ul class="m-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $selectedType = old('vehicle_type', $vehicle->vehicle_type);
            $currentPhone = old('phone', data_get($vehicle, 'user.phone', ''));
        @endphp

        <div class="wg-edit-grid">
            <div class="wg-form-card">
                <form action="{{ route('vehicles.update', $vehicle->vehicle_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="wg-form-group">
                        <label for="license_plate">Plat Nomor</label>
                        <input type="text" id="license_plate" name="license_plate" value="{{ old('license_plate', $vehicle->license_plate) }}" required>
                    </div>

                    <div class="wg-form-group">
                        <label for="vehicle_type">Jenis Kendaraan</label>
                        <select id="vehicle_type" name="vehicle_type" required>
                            <option value="" disabled {{ $selectedType ? '' : 'selected' }}>Pilih jenis kendaraan</option>
                            <option value="Mobil" {{ $selectedType === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                            <option value="Motor" {{ $selectedType === 'Motor' ? 'selected' : '' }}>Motor</option>
                        </select>
                    </div>

                    <div class="wg-form-group">
                        <label for="brand_and_model">Merk &amp; Model</label>
                        <input type="text" id="brand_and_model" name="brand_and_model" value="{{ old('brand_and_model', $vehicle->brand_and_model) }}" required>
                    </div>

                    <div class="wg-form-group">
                        <label for="year">Tahun</label>
                        <input type="number" id="year" name="year" value="{{ old('year', $vehicle->year) }}" required>
                    </div>

                    <div class="wg-form-group">
                        <label for="phone">No HP</label>
                        <input type="text" id="phone" name="phone" value="{{ $currentPhone }}" placeholder="Contoh: 082567198279">
                    </div>

                    <button type="submit" class="wg-btn-submit">Simpan Perubahan</button>
                </form>
            </div>

            <aside class="wg-side-card">
                <h2 class="wg-side-title">Ringkasan Kendaraan</h2>
                <dl class="wg-meta-list">
                    <div>
                        <dt>Plat Saat Ini</dt>
                        <dd>{{ $vehicle->license_plate }}</dd>
                    </div>
                    <div>
                        <dt>Pemilik</dt>
                        <dd>{{ data_get($vehicle, 'user.name') ?? ($vehicle->owner_name ?? '-') }}</dd>
                    </div>
                    <div>
                        <dt>Tipe</dt>
                        <dd>{{ $vehicle->vehicle_type }}</dd>
                    </div>
                </dl>
                <p class="wg-side-note">
                    Pastikan nomor plat dan nomor HP aktif agar riwayat servis serta notifikasi pelanggan tetap sinkron.
                </p>
            </aside>
        </div>
    </div>
@endsection