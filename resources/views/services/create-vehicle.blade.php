@extends('layouts.app')

@section('title', 'Tambah Kendaraan - WillGarage')

@section('content')
<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2 border-bottom gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: #f96714;">Tambah Kendaraan</h1>
            <p class="text-muted mb-0">Simpan data mobil atau motor untuk mempermudah proses servis.</p>
        </div>
        <a href="{{ url('/services') }}" class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3">
            &larr; Kembali ke Katalog
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="bg-white border rounded-4 p-4">
                <form action="#" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="vehicle_type" class="form-label fw-semibold">Jenis Kendaraan</label>
                        <select id="vehicle_type" name="vehicle_type" class="form-select">
                            <option value="mobil">Mobil</option>
                            <option value="motor">Motor</option>
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="brand_model" class="form-label fw-semibold">Merek &amp; Model</label>
                            <input type="text" id="brand_model" name="brand_model" class="form-control"
                                   placeholder="Contoh: Toyota Avanza / Vario 160">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="plate_number" class="form-label fw-semibold">Nomor Polisi</label>
                            <input type="text" id="plate_number" name="plate_number" class="form-control"
                                   placeholder="Contoh: D 4567 XYZ">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="year" class="form-label fw-semibold">Tahun Pembuatan</label>
                            <input type="number" id="year" name="year" class="form-control" placeholder="2022">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="odometer" class="form-label fw-semibold">Kilometer (km)</label>
                            <input type="number" id="odometer" name="odometer" class="form-control" placeholder="15000">
                        </div>
                    </div>

                    <button type="submit" class="btn text-white fw-semibold px-4 py-2 rounded-3"
                            style="background-color: #f96714;">
                        Simpan Kendaraan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection