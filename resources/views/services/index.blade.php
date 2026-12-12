<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Service & Perbaikan - WillGarage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --wg-navy: #0f1c2e;
            --wg-navy-dark: #09121e;
            --wg-orange: #ff6b00;
            --wg-orange-hover: #e55f00;
            --wg-bg: #f5f7fa;
            --wg-border: #d8dee6;
        }
        body {
            background-color: var(--wg-bg);
            color: #1e293b;
            margin: 0;
        }
        .wg-layout {
            display: flex;
            min-height: 100vh;
        }
        .wg-sidebar {
            width: 220px;
            flex-shrink: 0;
            background-color: var(--wg-navy);
            color: #cbd5e1;
            display: flex;
            flex-direction: column;
        }
        .wg-sidebar-brand {
            padding: 18px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .wg-logo-badge {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(255, 107, 0, 0.14);
            border: 1px solid rgba(255, 107, 0, 0.45);
            color: var(--wg-orange);
            font-weight: 900;
            font-size: 1.05rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            letter-spacing: -0.5px;
        }
        .wg-nav-group-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            padding: 14px 18px 6px;
            font-weight: 700;
        }
        .wg-nav-link {
            display: block;
            padding: 9px 18px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.9rem;
            border-radius: 6px;
            margin: 2px 10px;
        }
        .wg-nav-link:hover {
            background-color: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }
        .wg-nav-link.active {
            background-color: var(--wg-orange);
            color: #ffffff;
            font-weight: 600;
        }
        .wg-main-wrap {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .wg-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--wg-border);
            padding: 12px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .wg-topbar-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--wg-orange);
            margin: 0;
        }
        .wg-hours-pill {
            background-color: var(--wg-orange);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.82rem;
            padding: 7px 14px;
            border-radius: 8px;
        }
        .wg-content {
            padding: 24px 28px;
        }
        .wg-page-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 20px;
        }
        .wg-page-heading {
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--wg-orange);
            margin: 0;
        }
        .btn-wg-dark {
            background-color: var(--wg-navy);
            color: #ffffff;
            border: none;
            font-weight: 700;
            border-radius: 8px;
            padding: 9px 16px;
        }
        .btn-wg-dark:hover {
            background-color: var(--wg-navy-dark);
            color: #ffffff;
        }
        .btn-wg-orange {
            background-color: var(--wg-orange);
            color: #ffffff;
            border: none;
            font-weight: 700;
            border-radius: 8px;
        }
        .btn-wg-orange:hover {
            background-color: var(--wg-orange-hover);
            color: #ffffff;
        }
        .wg-filter-box {
            background-color: #ffffff;
            border: 1px solid var(--wg-border);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 22px;
        }
        .wg-service-card {
            background-color: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 14px;
            padding: 22px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .wg-card-title {
            color: var(--wg-orange);
            font-weight: 800;
            font-size: 1.15rem;
            text-align: center;
            margin-bottom: 14px;
        }
        .wg-card-desc {
            color: #334155;
            font-size: 0.92rem;
            line-height: 1.55;
            text-align: center;
            margin-bottom: 18px;
        }
        .wg-card-price {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0f172a;
            text-align: center;
            margin-bottom: 16px;
        }
        .wg-cat-tag {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 999px;
            background-color: #f1f5f9;
            color: #334155;
        }
        @media (max-width: 768px) {
            .wg-layout {
                flex-direction: column;
            }
            .wg-sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="wg-layout">
        <aside class="wg-sidebar">
            <div class="wg-sidebar-brand">
                <div class="wg-logo-badge">WG</div>
                <div>
                    <div class="fw-bold text-white small">Will Garage</div>
                    <div style="font-size: 0.72rem; color: #94a3b8;">Sistem Servis</div>
                </div>
            </div>

            <div class="wg-nav-group-label">Main Menu</div>
            <a href="{{ url('/') }}" class="wg-nav-link">Homepage</a>
            <a href="{{ url('/vehicles') }}" class="wg-nav-link">Data Kendaraan</a>
            <a href="{{ url('/schedules') }}" class="wg-nav-link">Jadwal Service</a>
            <a href="{{ url('/service-history') }}" class="wg-nav-link">Riwayat Service</a>
            <a href="{{ route('services.index') }}" class="wg-nav-link active">Layanan Service</a>
            <a href="{{ url('/spareparts') }}" class="wg-nav-link">Sparepart</a>

            <div class="wg-nav-group-label">Keuangan & Operasional</div>
            <a href="{{ url('/kasir') }}" class="wg-nav-link">Kasir</a>
            <a href="{{ url('/transactions') }}" class="wg-nav-link">Transaksi</a>

            <div class="wg-nav-group-label">Sistem</div>
            <a href="{{ url('/users') }}" class="wg-nav-link">User & Staff</a>
            <a href="{{ route('about-us.index') }}" class="wg-nav-link">About Us</a>
        </aside>

        <div class="wg-main-wrap">
            <header class="wg-topbar">
                <p class="wg-topbar-title">Will Garage</p>
                <div class="d-flex align-items-center gap-2">
                    <span class="wg-hours-pill">Bengkel Buka [08.00 - 18.00]</span>
                    <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary fw-semibold">Beranda</a>
                </div>
            </header>

            <main class="wg-content">
                <div class="wg-page-header">
                    <h1 class="wg-page-heading">Layanan Service & Perbaikan</h1>
                    <button type="button" class="btn-wg-dark" data-bs-toggle="modal" data-bs-target="#createServiceModal">
                        + Tambah Layanan
                    </button>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Periksa kembali input Anda:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                <div class="wg-filter-box">
                    <form action="{{ route('services.index') }}" method="GET" class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <div class="btn-group w-100" role="group">
                                <a href="{{ route('services.index', ['search' => $search]) }}"
                                   class="btn btn-sm {{ empty($category) ? 'btn-wg-dark' : 'btn-outline-secondary' }}">
                                    Semua
                                </a>
                                <a href="{{ route('services.index', ['category' => 'mobil', 'search' => $search]) }}"
                                   class="btn btn-sm {{ ($category ?? '') === 'mobil' ? 'btn-wg-dark' : 'btn-outline-secondary' }}">
                                    Mobil
                                </a>
                                <a href="{{ route('services.index', ['category' => 'motor', 'search' => $search]) }}"
                                   class="btn btn-sm {{ ($category ?? '') === 'motor' ? 'btn-wg-dark' : 'btn-outline-secondary' }}">
                                    Motor
                                </a>
                            </div>
                            @if (!empty($category))
                                <input type="hidden" name="category" value="{{ $category }}">
                            @endif
                        </div>

                        <div class="col-md-5">
                            <input type="text"
                                   name="search"
                                   value="{{ $search ?? '' }}"
                                   class="form-control form-control-sm"
                                   placeholder="Cari nama layanan atau deskripsi...">
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-wg-orange w-100">Cari</button>
                            @if (!empty($category) || !empty($search))
                                <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>

                @php
                    $items = $services ?? collect();
                @endphp

                @if ($items->count() > 0)
                    <div class="row g-4">
                        @foreach ($items as $service)
                            @php
                                $serviceKey = $service->service_id ?? $service->id;
                            @endphp
                            <div class="col-md-6 col-lg-4">
                                <div class="wg-service-card">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="wg-cat-tag">{{ ucfirst($service->category) }}</span>
                                            <span class="text-muted small">#{{ $serviceKey }}</span>
                                        </div>

                                        <h2 class="wg-card-title">{{ $service->service_name }}</h2>
                                        <p class="wg-card-desc">
                                            {{ $service->description ?: 'Paket perawatan dan pemeriksaan kendaraan sesuai standar bengkel.' }}
                                        </p>
                                    </div>

                                    <div>
                                        <div class="wg-card-price">
                                            Rp {{ number_format((float) $service->price, 0, ',', '.') }}
                                        </div>

                                        <div class="d-grid gap-2">
                                            <button type="button"
                                                    class="btn btn-wg-orange py-2"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editServiceModal-{{ $serviceKey }}">
                                                Edit Layanan
                                            </button>

                                            <form action="{{ route('services.destroy', $serviceKey) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus layanan {{ addslashes($service->service_name) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="editServiceModal-{{ $serviceKey }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-3 border-0 shadow">
                                        <form action="{{ route('services.update', $serviceKey) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Layanan Service</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Nama Layanan</label>
                                                    <input type="text"
                                                           name="service_name"
                                                           class="form-control"
                                                           value="{{ old('service_name', $service->service_name) }}"
                                                           required maxlength="100">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Kategori</label>
                                                    <select name="category" class="form-select" required>
                                                        <option value="mobil" {{ old('category', $service->category) === 'mobil' ? 'selected' : '' }}>Mobil</option>
                                                        <option value="motor" {{ old('category', $service->category) === 'motor' ? 'selected' : '' }}>Motor</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Harga (Rp)</label>
                                                    <input type="number"
                                                           name="price"
                                                           class="form-control"
                                                           value="{{ old('price', $service->price) }}"
                                                           min="0" max="9999999999.99" step="0.01" required>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label fw-semibold">Deskripsi</label>
                                                    <textarea name="description" class="form-control" rows="3">{{ old('description', $service->description) }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-wg-orange px-4">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white border rounded-3 text-center p-5">
                        <h2 class="h5 fw-bold mb-2">Belum ada layanan service</h2>
                        <p class="text-muted mb-3">
                            Tambahkan layanan baru atau sesuaikan filter pencarian.
                        </p>
                        <button type="button" class="btn-wg-orange px-4 py-2" data-bs-toggle="modal" data-bs-target="#createServiceModal">
                            + Tambah Layanan
                        </button>
                    </div>
                @endif
            </main>
        </div>
    </div>

    <div class="modal fade" id="createServiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 border-0 shadow">
                <form action="{{ route('services.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tambah Layanan Service</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Layanan</label>
                            <input type="text"
                                   name="service_name"
                                   class="form-control"
                                   value="{{ old('service_name') }}"
                                   placeholder="Contoh: Paket Berkala 5.000 km"
                                   required maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="category" class="form-select" required>
                                <option value="" disabled selected>Pilih kategori kendaraan</option>
                                <option value="mobil" {{ old('category') === 'mobil' ? 'selected' : '' }}>Mobil</option>
                                <option value="motor" {{ old('category') === 'motor' ? 'selected' : '' }}>Motor</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   value="{{ old('price') }}"
                                   placeholder="Contoh: 450000"
                                   min="0" max="9999999999.99" step="0.01" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Rincian layanan atau komponen yang dikerjakan">{{ old('description') }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-wg-orange px-4">Simpan Layanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 