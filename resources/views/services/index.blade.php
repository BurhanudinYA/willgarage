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
            <a href="{{ route('about-us.index') }}" class="wg-nav-link">About