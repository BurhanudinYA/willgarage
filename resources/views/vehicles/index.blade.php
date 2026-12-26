@extends('layouts.app')

@section('title', 'Data Kendaraan - WillGarage')

@push('styles')
    <link href="{{ asset('css/vehicles.css') }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $currentFilters = $filters ?? [];
        $rows = isset($vehicles)
            ? $vehicles
            : collect([
                (object) [
                    'id' => 1,
                    'license_plate' => 'B 1234 SKD',
                    'owner_name' => 'Budi',
                    'vehicle_type' => 'Mobil',
                    'brand_and_model' => 'Toyota Avanza',
                    'year' => '2019',
                    'phone' => '081234567890',
                ],
                (object) [
                    'id' => 2,
                    'license_plate' => 'D 5678 ABG',
                    'owner_name' => 'Siti',
                    'vehicle_type' => 'Motor',
                    'brand_and_model' => 'Honda Vario 150',
                    'year' => '2010',
                    'phone' => '081234567890',
                ],
                (object) [
                    'id' => 3,
                    'license_plate' => 'B 9999 VIP',
                    'owner_name' => 'Ahmad',
                    'vehicle_type' => 'Mobil',
                    'brand_and_model' => 'Honda CR-V',
                    'year' => '2018',
                    'phone' => '081234567890',
                ],
                (object) [
                    'id' => 4,
                    'license_plate' => 'F 4321 XYZ',
                    'owner_name' => 'Dewi',
                    'vehicle_type' => 'Motor',
                    'brand_and_model' => 'Yamaha NMAX',
                    'year' => '2015',
                    'phone' => '081234567890',
                ],
            ]);
    @endphp

    <div class="wg-vehicles-page">
        <h1 class="wg-page-heading">Data Kendaraan</h1>

        @if (session('success'))
            <div class="wg-alert wg-alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="wg-alert wg-alert-error">
                <ul class="m-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('vehicles.index') }}" method="GET" class="wg-toolbar">
            <div class="wg-search-filter-group">
                <input
                    type="text"
                    id="vehicleSearchInput"
                    name="search"
                    value="{{ $currentFilters['search'] ?? '' }}"
                    class="wg-search-input"
                    placeholder="Cari Plat / Pemilik"
                >
                <button type="button" id="vehicleFilterBtn" class="wg-filter-btn" title="Filter Tipe Kendaraan">
                    <span id="vehicleFilterLabel">Filter</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                    </svg>
                </button>
                <select name="vehicle_type" id="vehicleTypeSelect" class="wg-filter-btn d-none" aria-hidden="true">
                    <option value="">Semua Tipe</option>
                    <option value="Mobil" @selected(($currentFilters['vehicle_type'] ?? '') === 'Mobil')>Mobil</option>
                    <option value="Motor" @selected(($currentFilters['vehicle_type'] ?? '') === 'Motor')>Motor</option>
                </select>
            </div>
            <a href="{{ route('vehicles.create') }}" class="wg-btn-add">
                <span>Tambah Kendaraan</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </a>
        </form>

        <div class="wg-table-card">
            <table class="wg-workshop-table">
                <thead>
                    <tr>
                        <th>Nomor Plat</th>
                        <th>Pemilik</th>
                        <th>Tipe Kendaraan</th>
                        <th>Merk &amp; Model</th>
                        <th>Tahun</th>
                        <th>No HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="vehiclesTableBody">
                    @forelse ($rows as $vehicle)
                        @php
                            $vehicleKey = $vehicle->vehicle_id ?? $vehicle->id;
                        @endphp
                        <tr data-type="{{ strtolower($vehicle->vehicle_type ?? '') }}">
                            <td>{{ $vehicle->license_plate }}</td>
                            <td>{{ data_get($vehicle, 'user.name') ?? ($vehicle->owner_name ?? '-') }}</td>
                            <td>{{ $vehicle->vehicle_type }}</td>
                            <td>{{ $vehicle->brand_and_model }}</td>
                            <td>{{ $vehicle->year }}</td>
                            <td>{{ data_get($vehicle, 'user.phone') ?? ($vehicle->phone ?? '-') }}</td>
                            <td>
                                <div class="wg-action-group">
                                    <a href="{{ route('vehicles.edit', $vehicleKey) }}" class="wg-btn-edit">Edit</a>
                                    <form action="{{ route('vehicles.destroy', $vehicleKey) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="wg-btn-delete" onclick="return confirm('Hapus kendaraan ini?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="wg-empty-row">Belum ada data kendaraan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (isset($vehicles) && method_exists($vehicles, 'links'))
            <div class="wg-pagination-wrap">
                {{ $vehicles->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/vehicles.js') }}"></script>
@endpush