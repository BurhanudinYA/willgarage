<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kendaraan - Will Garage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .app-shell {
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            width: 245px;
            background-color: #071322;
            color: #e2e8f0;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            padding-bottom: 18px;
        }
        .brand-box {
            padding: 18px 20px 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .brand-logo-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .brand-logo-img {
            max-height: 64px;
            max-width: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }
        .nav-section-title {
            font-size: 12px;
            font-weight: 400;
            color: #94a3b8;
            padding: 18px 22px 10px;
            line-height: 1.3;
        }
        .nav-list {
            list-style: none;
            margin: 0;
            padding: 0 12px;
        }
        .nav-item {
            margin-bottom: 8px;
        }
        .nav-link {
            display: block;
            padding: 12px 16px;
            border-radius: 10px;
            color: #f1f5f9;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            line-height: 1.35;
        }
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
        }
        .nav-link.active {
            background-color: #f97316;
            color: #ffffff;
            font-weight: 600;
        }
        .sidebar-footer {
            margin-top: auto;
            padding: 20px 18px 4px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .sidebar-user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .sidebar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1.5px solid #cbd5e1;
            color: #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-user-text {
            line-height: 1.25;
            min-width: 0;
        }
        .sidebar-user-name {
            font-size: 13px;
            font-weight: 600;
            color: #f8fafc;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-role {
            font-size: 11px;
            font-weight: 400;
            color: #f97316;
        }
        .sidebar-logout-btn {
            background: transparent;
            border: none;
            color: #f97316;
            padding: 4px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-logout-btn:hover {
            opacity: 0.85;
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
            letter-spacing: -0.01em;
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
            letter-spacing: -0.01em;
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
        .btn-secondary:hover {
            background-color: #cbd5e1;
        }
        .btn-primary {
            background-color: #f97316;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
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
            font-family: inherit;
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
            <div class="brand-box">
                <a href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}" class="brand-logo-link" title="Will Garage">
                    <img src="{{ asset('images/logo-wg-light.png') }}" alt="Logo Will Garage" class="brand-logo-img">
                </a>
            </div>

            <div class="nav-section-title">Main Menu</div>
            <ul class="nav-list">
                <li class="nav-item"><a href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}" class="nav-link">Homepage</a></li>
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
            <ul class="nav-list">
                <li class="nav-item"><a href="#" class="nav-link">User &amp; Staff</a></li>
                <li class="nav-item"><a href="#" class="nav-link">About Us</a></li>
            </ul>

            <div class="sidebar-footer">
                <div class="sidebar-user-info">
                    <span class="sidebar-avatar" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21a8 8 0 0 0-16 0"></path>
                            <circle cx="12" cy="8" r="4"></circle>
                        </svg>
                    </span>
                    <div class="sidebar-user-text">
                        <div class="sidebar-user-name">{{ auth()->user()->name ?? 'M. Wildan' }}</div>
                        <div class="sidebar-user-role">{{ auth()->user()->role ?? 'Owner' }}</div>
                    </div>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="sidebar-logout-btn" title="Keluar" aria-label="Keluar">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                        </button>
                    </form>
                @else
                    <button type="button" class="sidebar-logout-btn" title="Keluar" aria-label="Keluar">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                    </button>
                @endif
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <h2 class="topbar-title">Will Garage</h2>
                <div class="topbar-right">
                    <span class="status-pill">Bengkel Buka (08.00 - 18.00)</span>
                    <a href="#" class="icon-btn" title="Notifikasi">&#128276;</a>
                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="signout-btn">Sign Out</button>
                        </form>
                    @else
                        <button type="button" class="signout-btn">Sign Out</button>
                    @endif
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
                    $currentPhone = old('phone', data_get($vehicle, 'user.phone', ''));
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

                        <div class="form-group">
                            <label for="phone">No HP</label>
                            <input type="text" id="phone" name="phone" value="{{ $currentPhone }}" placeholder="Contoh: 082567198279">
                        </div>

                        <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>