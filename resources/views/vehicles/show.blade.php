@extends('layouts.app')

@section('title', 'Detail Kendaraan - WillGarage')

@push('styles')
    <link href="{{ asset('css/vehicles.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="wg-vehicles-page">
        <div class="wg-form-header">
            <h1 class="wg-page-heading m-0">Detail Kendaraan</h1>
            <div class="wg-form-actions">
                <a href="{{ route('vehicles.index') }}" class="wg-btn-secondary">Kembali ke Daftar</a>
                <a href="{{ route('vehicles.edit', $vehicle->vehicle_id) }}" class="wg-btn-edit-link">Edit</a>
            </div>
        </div>

        <div class="wg-detail-card">
            <table class="wg-detail-table">
                <tr>
                    <th>Plat Nomor</th>
                    <td>{{ $vehicle->license_plate }}</td>
                </tr>
                <tr>
                    <th>Jenis Kendaraan</th>
                    <td>{{ $vehicle->vehicle_type }}</td>
                </tr>
                <tr>
                    <th>Merk &amp; Model</th>
                    <td>{{ $vehicle->brand_and_model }}</td>
                </tr>
                <tr>
                    <th>Tahun</th>
                    <td>{{ $vehicle->year }}</td>
                </tr>
            </table>
        </div>
    </div>
@endsection
