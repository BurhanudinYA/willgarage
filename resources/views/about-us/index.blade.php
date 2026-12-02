<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - WillGarage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --wg-navy: #0f1c2e;
            --wg-orange: #ff6b00;
            --wg-bg: #f5f7fa;
            --wg-border: #cbd5e1;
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
            border-bottom: 1px solid #d8dee6;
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
        .wg-page-heading {
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--wg-orange);
            margin-bottom: 18px;
        }
        .wg-hero-box {
            background-color: #ffffff;
            border: 1.5px solid var(--wg-border);
            border-radius: 14px;
            padding: 32px 24px;
            text-align: center;
            margin-bottom: 24px;
        }
        .wg-hero-logo {
            width: 72px;
            height: 72px;
            border-radius: 16px;
            background: rgba(255, 107, 0, 0.12);
            border: 2px solid rgba(255, 107, 0, 0.35);
            color: var(--wg-orange);
            font-weight: 900;
            font-size: 1.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }
        .wg-dev-card {
            background-color: #ffffff;
            border: 1.5px solid var(--wg-border);
            border-radius: 14px;
            padding: 22px 18px;
            text-align: center;
            height: 100%;
        }
        .wg-dev-icon {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            border: 2px solid #0f172a;
            color: #0f172a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            font-weight: 800;
            font-size: 1.2rem;
        }
        .wg-dev-name {
            color: var(--wg-orange);
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 4px;
        }
        .wg-dev-meta {
            color: #64748b;
            font-size: 0.85rem;
            margin-bottom: 4px;
        }
        .wg-dev-link {
            color: #64748b;
            font-size: 0.82rem;
            text-decoration: none;
            word-break: break-all;
        }
        .wg-dev-link:hover {
            color: var(--wg-orange);
            text-decoration: underline;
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
            <a href="{{ route('services.index') }}" class="wg-nav-link">Layanan Service</a>
            <a href="{{ url('/spareparts') }}" class="wg-nav-link">Sparepart</a>

            <div class="wg-nav-group-label">Keuangan & Operasional</div>
            <a href="{{ url('/kasir') }}" class="wg-nav-link">Kasir</a>
            <a href="{{ url('/transactions') }}" class="wg-nav-link">Transaksi</a>

            <div class="wg-nav-group-label">Sistem</div>
            <a href="{{ url('/users') }}" class="wg-nav-link">User & Staff</a>
            <a href="{{ route('about-us.index') }}" class="wg-nav-link active">About Us</a>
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
                <h1 class="wg-page-heading">About Us</h1>

                <section class="wg-hero-box">
                    <div class="wg-hero-logo">WG</div>
                    <h2 class="h4 fw-bold text-dark mb-1">Will Garage</h2>
                    <p class="text-muted mb-0">Sistem Pencatatan dan Penjadwalan Servis Kendaraan</p>
                </section>

                <section>
                    <div class="row g-4">
                        @foreach ($developers ?? [] as $dev)
                            <div class="col-md-6 col-lg-4">
                                <div class="wg-dev-card">
                                    <div class="wg-dev-icon">
                                        {{ strtoupper(substr($dev['name'], 0, 1)) }}
                                    </div>
                                    <div class="wg-dev-name">{{ $dev['name'] }}</div>
                                    <div class="wg-dev-meta">NIM. {{ $dev['nim'] }} - {{ $dev['role'] }}</div>
                                    @if (!empty($dev['github']))
                                        <a href="{{ $dev['github'] }}" target="_blank" rel="noopener" class="wg-dev-link">
                                            {{ $dev['github'] }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>