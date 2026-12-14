<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kendaraan - Will Garage</title>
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
        .page-heading {
            color: #f97316;
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 18px;
            letter-spacing: -0.01em;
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
            font-family: inherit;
            background: #ffffff;
            color: #1e293b;
        }
        .filter-btn {
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            color: #1e293b;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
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

                <form action="{{ route('vehicles.index') }}" method="GET" class="toolbar">
                    <div class="search-filter-group">
                        <input
                            type="text"
                            id="vehicleSearchInput"
                            name="search"
                            value="{{ $currentFilters['search'] ?? '' }}"
                            class="search-input"
                            placeholder="Cari Plat / Pemilik / Merk"
                        >
                        <button type="button" id="vehicleFilterBtn" class="filter-btn" title="Filter Tipe Kendaraan">
                            <span id="vehicleFilterLabel">Filter</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                            </svg>
                        </button>
                        <select name="vehicle_type" id="vehicleTypeSelect" class="filter-btn" onchange="this.form.submit()">
                            <option value="">Semua Tipe</option>
                            <option value="Mobil" @selected(($currentFilters['vehicle_type'] ?? '') === 'Mobil')>Mobil</option>
                            <option value="Motor" @selected(($currentFilters['vehicle_type'] ?? '') === 'Motor')>Motor</option>
                        </select>
                    </div>
                    <a href="{{ route('vehicles.create') }}" class="btn-add">Tambah Kendaraan <span>+</span></a>
                </form>

                <div class="table-card">
                    <table>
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
                                        <div class="action-group">
                                            <a href="{{ route('vehicles.edit', $vehicleKey) }}" class="btn-edit">Edit</a>
                                            <form action="{{ route('vehicles.destroy', $vehicleKey) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete" onclick="return confirm('Hapus kendaraan ini?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-row">Belum ada data kendaraan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (isset($vehicles) && method_exists($vehicles, 'links'))
                    <div class="pagination-wrap">
                        {{ $vehicles->links() }}
                    </div>
                @endif
            </main>
        </div>
    </div>

    <script>
        (function () {
            const searchInput = document.getElementById('vehicleSearchInput');
            const filterBtn = document.getElementById('vehicleFilterBtn');
            const filterLabel = document.getElementById('vehicleFilterLabel');
            const typeSelect = document.getElementById('vehicleTypeSelect');
            const tbody = document.getElementById('vehiclesTableBody');
            if (!tbody) return;

            const dataRows = Array.from(tbody.querySelectorAll('tr[data-type]'));
            const filterCycle = ['all', 'mobil', 'motor'];
            const filterText = {
                all: 'Filter',
                mobil: 'Filter: Mobil',
                motor: 'Filter: Motor'
            };
            let currentFilterIndex = 0;

            function applyFilter() {
                const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
                const activeType = filterCycle[currentFilterIndex];
                let visibleCount = 0;

                dataRows.forEach((row) => {
                    const rowText = row.textContent.toLowerCase();
                    const rowType = row.getAttribute('data-type') || '';
                    const matchText = !keyword || rowText.includes(keyword);
                    const matchType = activeType === 'all' || rowType === activeType;
                    const show = matchText && matchType;
                    row.style.display = show ? '' : 'none';
                    if (show) visibleCount++;
                });

                const existingEmpty = tbody.querySelector('tr.js-empty-filter');
                if (existingEmpty) existingEmpty.remove();

                if (dataRows.length > 0 && visibleCount === 0) {
                    const emptyTr = document.createElement('tr');
                    emptyTr.className = 'js-empty-filter';
                    emptyTr.innerHTML = '<td colspan="7" class="empty-row">Data kendaraan tidak ditemukan.</td>';
                    tbody.appendChild(emptyTr);
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', applyFilter);
            }
            if (filterBtn && filterLabel) {
                filterBtn.addEventListener('click', function () {
                    currentFilterIndex = (currentFilterIndex + 1) % filterCycle.length;
                    const nextType = filterCycle[currentFilterIndex];
                    filterLabel.textContent = filterText[nextType];
                    if (typeSelect) {
                        typeSelect.value = nextType === 'all' ? '' : (nextType === 'mobil' ? 'Mobil' : 'Motor');
                    }
                    applyFilter();
                });
            }
        })();
    </script>
</body>
</html>