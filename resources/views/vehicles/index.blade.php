<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kendaraan - Will Garage</title>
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
        .page-heading {
            color: #f97316;
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 18px;
        }
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .search-filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .search-input {
            width: 320px;
            max-width: 100%;
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #ffffff;
        }
        .filter-btn {
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            color: #1e293b;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-add {
            background-color: #0b192c;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .btn-add:hover {
            background-color: #162b49;
        }
        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .table-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 14px 16px;
            text-align: center;
            font-size: 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            font-weight: 600;
            color: #1e293b;
            background-color: #ffffff;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        .action-group {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            justify-content: center;
        }
        .btn-edit {
            background-color: #f97316;
            color: #ffffff;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
        .btn-delete {
            background-color: #f97316;
            color: #ffffff;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
        .btn-detail {
            background-color: #e2e8f0;
            color: #0f172a;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }
        .empty-row {
            padding: 28px 16px;
            color: #64748b;
        }
        .pagination-wrap {
            margin-top: 16px;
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
                <h1 class="page-heading">Data Kendaraan</h1>

                @if (session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">
                        <ul style="margin:0; padding-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="toolbar">
                    <div class="search-filter-group">
                        <input type="text" class="search-input" placeholder="Cari Plat / Pemilik">
                        <button type="button" class="filter-btn">Filter &#969;</button>
                    </div>
                    <a href="{{ route('vehicles.create') }}" class="btn-add">Tambah Kendaraan <span>+</span></a>
                </div>

                <div class="table-card">
                    <table>
                        <thead>
                            <tr>
                                <th>Nomor Plat</th>
                                <th>Pemilik</th>
                                <th>Tipe Kendaraan</th>
                                <th>Merk &amp; Model</th>
                                <th>Tahun</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($vehicles as $vehicle)
                                <tr>
                                    <td>{{ $vehicle->license_plate }}</td>
                                    <td>{{ optional($vehicle->user)->name ?? '-' }}</td>
                                    <td>{{ $vehicle->vehicle_type }}</td>
                                    <td>{{ $vehicle->brand_and_model }}</td>
                                    <td>{{ $vehicle->year }}</td>
                                    <td>
                                        <div class="action-group">
                                            <a href="{{ route('vehicles.show', $vehicle->vehicle_id) }}" class="btn-detail">Detail</a>
                                            <a href="{{ route('vehicles.edit', $vehicle->vehicle_id) }}" class="btn-edit">Edit</a>
                                            <form action="{{ route('vehicles.destroy', $vehicle->vehicle_id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete" onclick="return confirm('Hapus kendaraan ini?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-row">Belum ada data kendaraan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrap">
                    {{ $vehicles->links() }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>