<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kendaraan - Will Garage</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .app-shell {
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            width: 220px;
            background-color: #0b192c;
            color: #cbd5e1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }
        .brand-box {
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-weight: 800;
            font-size: 24px;
            color: #f97316;
            letter-spacing: 1px;
        }
        .nav-section-title {
            font-size: 11px;
            color: #94a3b8;
            padding: 16px 18px 6px;
        }
        .nav-list {
            list-style: none;
            margin: 0;
            padding: 0 10px;
        }
        .nav-item {
            margin-bottom: 4px;
        }
        .nav-link {
            display: block;
            padding: 10px 14px;
            border-radius: 8px;
            color: #e2e8f0;
            text-decoration: none;
            font-size: 14px;
        }
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
        }
        .nav-link.active {
            background-color: #f97316;
            color: #ffffff;
            font-weight: 600;
        }
        /* Main Area */
        .main-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .topbar {
            height: 68px;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .topbar-title {
            font-size: 26px;
            font-weight: 700;
            color: #f97316;
            margin: 0;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .status-pill {
            background-color: #f97316;
            color: #ffffff;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
        }
        .icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #f97316;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            text-decoration: none;
        }
        .signout-btn {
            background-color: #f97316;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        /* Content */
        .content {
            padding: 24px 28px;
        }
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .page-heading {
            color: #f97316;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }
        .header-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn-secondary {
            background-color: #e2e8f0;
            color: #0f172a;
            text-decoration: none;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #f97316;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-primary:hover {
            background-color: #ea580c;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .form-card {
            max-width: 680px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            padding: 24px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }
        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #ffffff;
            color: #1e293b;
        }
        input:focus,
        select:focus {
            outline: none;
            border-color: #f97316;
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand-box">WG</div>

            <div class="nav-section-title">Main Menu</div>
            <ul class="nav-list">
                <li class="nav-item"><a href="#" class="nav-link">Homepage</a></li>
                <li class="nav-item"><a href="{{ route('vehicles.index') }}" class="nav-link active">Data Kendaraan</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Jadwal Service</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Riwayat Service</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Layanan Service</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Sparepart</a></li>
            </ul>

            <div class="nav-section-title">Keuangan &amp; Operasional</div>
            <ul class="nav-list">
                <li class="nav-item"><a href="#" class="nav-link">Kasir</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Transaksi</a></li>
            </ul>

            <div class="nav-section-title">Sistem</div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <h2 class="topbar-title">Will Garage</h2>
                <div class="topbar-right">
                    <span class="status-pill">Bengkel Buka (08.00 - 18.00)</span>
                    <a href="#" class="icon-btn" title="Notifikasi">&#128276;</a>
                    <button type="button" class="signout-btn">Sign Out</button>
                </div>
            </header>

            <main class="content">
                <div class="page-header">
                    <h1 class="page-heading">Edit Kendaraan</h1>
                    <div class="header-actions">
                        <a href="{{ route('vehicles.index') }}" class="btn-secondary">Kembali ke Daftar</a>
                        <a href="{{ route('vehicles.show', $vehicle->vehicle_id) }}" class="btn-secondary">Detail</a>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert-error">
                        <ul style="margin:0; padding-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    $selectedType = old('vehicle_type', $vehicle->vehicle_type);
                @endphp

                <div class="form-card">
                    <form action="{{ route('vehicles.update', $vehicle->vehicle_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="license_plate">Plat Nomor</label>
                            <input type="text" id="license_plate" name="license_plate" value="{{ old('license_plate', $vehicle->license_plate) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="vehicle_type">Jenis Kendaraan</label>
                            <select id="vehicle_type" name="vehicle_type" required>
                                <option value="" disabled {{ $selectedType ? '' : 'selected' }}>Pilih jenis kendaraan</option>
                                <option value="Mobil" {{ $selectedType === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                                <option value="Motor" {{ $selectedType === 'Motor' ? 'selected' : '' }}>Motor</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="brand_and_model">Merk &amp; Model</label>
                            <input type="text" id="brand_and_model" name="brand_and_model" value="{{ old('brand_and_model', $vehicle->brand_and_model) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="year">Tahun</label>
                            <input type="number" id="year" name="year" value="{{ old('year', $vehicle->year) }}" required>
                        </div>

                        <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>