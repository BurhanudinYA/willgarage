@extends('layouts.app')

@section('title', 'Tambah Kendaraan - WillGarage')

@push('styles')
    <link href="{{ asset('css/vehicles.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="wg-vehicles-page">
        <div class="wg-form-header">
            <h1 class="wg-page-heading m-0">Tambah Kendaraan</h1>
            <div class="wg-form-actions">
                <a href="{{ route('vehicles.index') }}" class="wg-btn-secondary">Kembali</a>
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

        <div class="wg-form-card">
            <form action="{{ route('vehicles.store') }}" method="POST">
                @csrf

                <div class="wg-form-group">
                    <label for="license_plate">Nomor Plat</label>
                    <input
                        type="text"
                        id="license_plate"
                        name="license_plate"
                        value="{{ old('license_plate') }}"
                        placeholder="Contoh: B 1234 ABC"
                        required
                    >
                </div>

                <div class="wg-form-group">
                    <label for="vehicle_type">Tipe Kendaraan</label>
                    <select id="vehicle_type" name="vehicle_type" required>
                        <option value="">-- Pilih Tipe Kendaraan --</option>
                        <option value="Mobil" @selected(old('vehicle_type') === 'Mobil')>Mobil</option>
                        <option value="Motor" @selected(old('vehicle_type') === 'Motor')>Motor</option>
                    </select>
                </div>

                <div class="wg-form-group">
                    <label for="brand_and_model">Merk &amp; Model</label>
                    <input
                        type="text"
                        id="brand_and_model"
                        name="brand_and_model"
                        value="{{ old('brand_and_model') }}"
                        placeholder="Contoh: Toyota Avanza"
                        required
                    >
                </div>

                <div class="wg-form-group">
                    <label for="year">Tahun</label>
                    <input
                        type="number"
                        id="year"
                        name="year"
                        value="{{ old('year') }}"
                        min="1900"
                        max="{{ date('Y') + 1 }}"
                        placeholder="Contoh: 2020"
                        required
                    >
                </div>

                <button type="submit" class="wg-btn-submit">Simpan Kendaraan</button>
            </form>
        </div>
    </div>
@endsection