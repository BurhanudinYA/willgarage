<?php
$rows = collect($transactions ?? []);
if ($rows->isEmpty()) {
    $rows = collect([
        (object) [
            'invoice_number' => 'INV-20261101-001',
            'time_label'     => '25 - 12.00',
            'customer_name'  => 'BURHAN',
            'payment_method' => 'QRIS',
            'subtotal_label' => '550.000',
            'payment_status' => 'SUKSES',
        ],
        (object) [
            'invoice_number' => 'INV-20261101-002',
            'time_label'     => '20 - 10.00',
            'customer_name'  => 'WILDAN',
            'payment_method' => 'TRANSFER',
            'subtotal_label' => '400.000',
            'payment_status' => 'SUKSES',
        ],
    ]);
}

$activeRole = $activeRole ?? 'admin';

$roleLabels = [
    'admin' => 'Owner / Admin',
    'service_advisor' => 'Service Advisor',
    'mechanic' => 'Mechanic',
    'customer' => 'Customer',
];

$userNames = [
    'admin' => 'M. Wildan',
    'service_advisor' => 'Rio Haryanto',
    'mechanic' => 'Bilal Ibrahim',
    'customer' => 'Burhanudin Athallah',
];

$displayRole = $roleLabels[$activeRole] ?? 'Owner / Admin';
$displayName = auth()->user()->name ?? ($userNames[$activeRole] ?? 'M. Wildan');

$currentRouteName = request()->route() ? request()->route()->getName() : '';
$routeIs = function (array $patterns) use ($currentRouteName): bool {
    foreach ($patterns as $pattern) {
        if ($currentRouteName !== '' && fnmatch($pattern, $currentRouteName)) {
            return true;
        }
    }
    return false;
};

$homepageUrl = Route::has('homepage.index')
    ? route('homepage.index', ['role' => $activeRole])
    : '#homepage';

$mainMenus = [
    [
        'label' => 'Homepage',
        'url' => $homepageUrl,
        'active' => $routeIs(['homepage.*']),
        'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
    ],
    [
        'label' => 'Data Kendaraan',
        'url' => Route::has('vehicles.index') ? route('vehicles.index') : '#data-kendaraan',
        'active' => $routeIs(['vehicles.*']),
        'roles' => ['admin', 'service_advisor', 'customer'],
    ],
    [
        'label' => 'Jadwal Service',
        'url' => Route::has('appointments.index') ? route('appointments.index') : '#jadwal-service',
        'active' => $routeIs(['appointments.*']),
        'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
    ],
    [
        'label' => 'Riwayat Service',
        'url' => Route::has('service-histories.index') ? route('service-histories.index') : '#riwayat-service',
        'active' => $routeIs(['service-histories.*']),
        'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
    ],
    [
        'label' => 'Layanan Service',
        'url' => Route::has('services.index') ? route('services.index') : '#layanan-service',
        'active' => $routeIs(['service.*']),
        'roles' => ['admin', 'service_advisor', 'customer'],
    ],
    [
        'label' => 'Spareparts',
        'url' => Route::has('spareparts.index') ? route('spareparts.index') : '#spareparts',
        'active' => $routeIs(['spareparts.*']),
        'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
    ],
];

$financeMenus = [
    [
        'label' => 'Kasir',
        'url' => Route::has('cashier.index')
            ? route('cashier.index')
            : (Route::has('kasir.index') ? route('kasir.index') : '#kasir'),
        'active' => $routeIs(['cashier.*', 'kasir.*']),
        'roles' => ['admin', 'service_advisor'],
    ],
    [
        'label' => 'Transaksi',
        'url' => Route::has('transactions.index')
            ? route('transactions.index')
            : (Route::has('transaksi.index') ? route('transaksi.index') : '#transaksi'),
        'active' => $routeIs(['transactions.*', 'transaksi.*']) || $currentRouteName === '',
        'roles' => ['admin', 'service_advisor'],
    ],
];

$systemMenus = [
    [
        'label' => 'User & Staff',
        'url' => Route::has('users.index') ? route('users.index') : '#user-staff',
        'active' => $routeIs(['users.*']),
        'roles' => ['admin'],
    ],
    [
        'label' => 'Abous Us',
        'url' => Route::has('about') ? route('about') : '#about-us',
        'active' => $routeIs(['about']),
        'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
    ],
];

$visibleFinanceMenus = array_filter($financeMenus, fn ($item) => in_array($activeRole, $item['roles'], true));

$profileUrl = Route::has('profile.index')
    ? route('profile.index')
    : (Route::has('profile.edit') ? route('profile.edit') : '#profile');

$logoutUrl = Route::has('login') ? route('login') : '#';

$transaksiIndexUrl = Route::has('transaksi.index')
    ? route('transaksi.index')
    : (Route::has('transactions.index') ? route('transactions.index') : '#');

$currentHour = (int) now('Asia/Jakarta')->hour;
$isWorkshopOpen = $currentHour >= 8 && $currentHour < 18;

function eAttr($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Will Garage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .wg-sidebar {
            width: 15rem;
            flex-shrink: 0;
            background-color: #0B111E;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            user-select: none;
            border-right: 1px solid rgba(51, 65, 85, 0.6);
        }

        .wg-sidebar-top {
            padding: 1.25rem 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid rgba(71, 85, 105, 0.6);
            position: relative;
        }

        .wg-sidebar-logo {
            height: 3.25rem;
            width: auto;
            object-fit: contain;
        }

        .wg-sidebar-close {
            position: absolute;
            right: 0.75rem;
            top: 0.75rem;
            color: #cbd5e1;
            padding: 0.25rem;
        }

        .wg-sidebar-nav {
            flex: 1;
            font-size: 0.875rem;
        }

        .wg-sidebar-group {
            padding: 1rem;
        }

        .wg-sidebar-heading {
            display: block;
            margin-bottom: 0.625rem;
            font-size: 0.6875rem;
            font-weight: 600;
            color: #F97316;
        }

        .wg-sidebar-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            text-align: center;
        }

        .wg-sidebar-link {
            display: block;
            padding: 0.375rem 0.75rem;
            border-radius: 0.5rem;
            color: #f1f5f9;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .wg-sidebar-link:hover {
            color: #F97316;
        }

        .wg-sidebar-link.is-active {
            background-color: #F97316;
            color: #ffffff;
            font-weight: 600;
        }

        .wg-sidebar-divider {
            border-top: 1px solid rgba(71, 85, 105, 0.6);
        }

        .wg-sidebar-footer {
            padding: 0.875rem 1rem;
            border-top: 1px solid rgba(71, 85, 105, 0.6);
        }

        .wg-user-profile {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .wg-user-profile-link {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            min-width: 0;
            text-decoration: none;
        }

        .wg-user-avatar {
            width: 2rem;
            height: 2rem;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #ffffff;
        }

        .wg-user-meta {
            min-width: 0;
            line-height: 1.25;
        }

        .wg-user-name {
            font-size: 0.75rem;
            font-weight: 600;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .wg-user-role {
            font-size: 0.625rem;
            font-weight: 500;
            color: #F97316;
        }

        .wg-sidebar-logout-icon {
            color: #F97316;
            padding: 0.25rem;
            flex-shrink: 0;
        }

        .wg-sidebar-logout-icon:hover {
            color: #FB923C;
        }

        .wg-sidebar-backdrop {
            display: none;
        }

        .wg-topbar {
            height: 96px;
            background-color: #ffffff;
            border-bottom: 1px solid #d1d5db;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .wg-topbar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .wg-topbar-menu-btn {
            color: #111827;
            padding: 0.25rem;
        }

        .wg-topbar-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #F97316;
            letter-spacing: -0.025em;
            text-decoration: none;
        }

        .wg-topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.625rem;
        }

        .wg-status-pill {
            padding: 0.375rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: #ffffff;
            background-color: #F97316;
        }

        .wg-status-pill.is-closed {
            background-color: #4b5563;
        }

        .wg-notif-btn {
            padding: 0.5rem;
            border-radius: 0.5rem;
            background-color: #F97316;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease;
        }

        .wg-notif-btn:hover {
            background-color: #EA580C;
        }

        .wg-signout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.375rem 1.25rem;
            border-radius: 0.5rem;
            background-color: #F97316;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .wg-signout-btn:hover {
            background-color: #EA580C;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
            }
        }
    </style>
</head>
<body class="bg-[#F3F4F6] text-[#111827] antialiased">
<div class="min-h-screen flex bg-[#F3F4F6]">
    <!-- Sidebar Kiri -->
    <aside id="wgSidebar" class="wg-sidebar no-print" aria-label="Navigasi Utama">
        <div class="wg-sidebar-nav" data-lenis-prevent>
            <div class="wg-sidebar-top">
                <a href="<?= eAttr($homepageUrl); ?>" class="wg-sidebar-brand">
                    <img src="<?= eAttr(asset('images/logo-wg-light.png')); ?>" alt="WillGarage Logo" class="wg-sidebar-logo">
                </a>
                <button type="button" id="wgSidebarClose" class="wg-sidebar-close lg:hidden" aria-label="Tutup Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                    </svg>
                </button>
            </div>

            <div class="wg-sidebar-group">
                <span class="wg-sidebar-heading">Main Menu</span>
                <ul class="wg-sidebar-list">
                    <?php foreach ($mainMenus as $menu): ?>
                        <?php if (in_array($activeRole, $menu['roles'], true)): ?>
                            <li>
                                <a href="<?= eAttr($menu['url']); ?>" class="wg-sidebar-link <?= $menu['active'] ? 'is-active' : ''; ?>">
                                    <span><?= eAttr($menu['label']); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>

            <?php if (count($visibleFinanceMenus) > 0): ?>
                <div class="wg-sidebar-divider"></div>
                <div class="wg-sidebar-group">
                    <span class="wg-sidebar-heading">Keuangan &amp; Operasional</span>
                    <ul class="wg-sidebar-list">
                        <?php foreach ($visibleFinanceMenus as $menu): ?>
                            <li>
                                <a href="<?= eAttr($menu['url']); ?>" class="wg-sidebar-link <?= $menu['active'] ? 'is-active' : ''; ?>">
                                    <span><?= eAttr($menu['label']); ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="wg-sidebar-divider"></div>
            <div class="wg-sidebar-group">
                <span class="wg-sidebar-heading">Sistem</span>
                <ul class="wg-sidebar-list">
                    <?php foreach ($systemMenus as $menu): ?>
                        <?php if (in_array($activeRole, $menu['roles'], true)): ?>
                            <li>
                                <a href="<?= eAttr($menu['url']); ?>" class="wg-sidebar-link <?= $menu['active'] ? 'is-active' : ''; ?>">
                                    <span><?= eAttr($menu['label']); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="wg-sidebar-footer">
            <div class="wg-user-profile">
                <a href="<?= eAttr($profileUrl); ?>" class="wg-user-profile-link" title="Lihat Profil">
                    <div class="wg-user-avatar" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                        </svg>
                    </div>
                    <div class="wg-user-meta">
                        <div class="wg-user-name" title="<?= eAttr($displayName); ?>"><?= eAttr($displayName); ?></div>
                        <div class="wg-user-role"><?= eAttr($displayRole); ?></div>
                    </div>
                </a>

                <a href="<?= eAttr($logoutUrl); ?>" class="wg-sidebar-logout-icon" title="Sign Out" aria-label="Sign Out">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                        <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                    </svg>
                </a>
            </div>
        </div>
    </aside>
    <div id="wgSidebarBackdrop" class="wg-sidebar-backdrop"></div>

    <!-- Area Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Bar -->
        <header class="wg-topbar no-print">
            <div class="wg-topbar-left">
                <button type="button" id="wgSidebarToggle" class="wg-topbar-menu-btn lg:hidden" aria-label="Buka Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
                    </svg>
                </button>
                <a href="<?= eAttr($homepageUrl); ?>" class="wg-topbar-title">
                    Will Garage
                </a>
            </div>

            <div class="wg-topbar-actions">
                <span id="wgWorkshopStatus"
                    class="wg-status-pill <?= $isWorkshopOpen ? 'is-open' : 'is-closed'; ?>">
                    <?= $isWorkshopOpen ? 'Bengkel Buka 08:00 - 18:00' : 'Bengkel Tutup'; ?>
                </span>

                <script>
                    (function () {
                        function updateWorkshopStatus() {
                            const badge = document.getElementById('wgWorkshopStatus');
                            if (!badge) return;

                            const nowWib = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
                            const hour = nowWib.getHours();
                            const isOpen = hour >= 8 && hour < 18;

                            badge.classList.toggle('is-open', isOpen);
                            badge.classList.toggle('is-closed', !isOpen);
                            badge.textContent = isOpen
                                ? 'Bengkel Buka | 08:00 - 18:00'
                                : 'Bengkel Tutup';
                        }

                        updateWorkshopStatus();
                        setInterval(updateWorkshopStatus, 30000);
                    })();
                </script>

                <button type="button" class="wg-notif-btn" aria-label="Notifikasi" title="Notifikasi">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6"/>
                    </svg>
                </button>

                <a href="<?= eAttr($logoutUrl); ?>" class="wg-signout-btn">
                    Sign Out
                </a>
            </div>
        </header>

        <!-- Main Transaksi Body -->
        <main class="flex-1 px-7 py-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-[20px] font-bold text-[#F97316] tracking-tight">
                    Riwayat Transaksi Penjualan
                </h2>

                <a href="#"
                   onclick="window.print(); return false;"
                   class="no-print inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#1E293B] hover:bg-[#0F172A] text-white text-[12px] font-semibold transition shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Unduh Rekap Transaksi</span>
                </a>
            </div>

            <?php if (session('success')): ?>
                <div class="no-print mb-4 p-3.5 rounded-lg bg-green-100 border border-green-400 text-green-800 text-[13px] font-semibold">
                    <?= eAttr(session('success')); ?>
                </div>
            <?php endif; ?>

            <?php if (session('error')): ?>
                <div class="no-print mb-4 p-3.5 rounded-lg bg-red-100 border border-red-400 text-red-800 text-[13px] font-semibold">
                    <?= eAttr(session('error')); ?>
                </div>
            <?php endif; ?>

            <!-- Card Tabel Transaksi -->
            <div class="bg-white rounded-lg border border-gray-300 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[11px] font-bold uppercase tracking-wider text-[#111827]">
                                <th class="py-3.5 px-5">NO.INVOICE</th>
                                <th class="py-3.5 px-5">TANGGAL &amp; WAKTU</th>
                                <th class="py-3.5 px-5">NAMA PELANGGAN</th>
                                <th class="py-3.5 px-5">METODE BAYAR</th>
                                <th class="py-3.5 px-5">NOMINAL SUBTOTAL</th>
                                <th class="py-3.5 px-5">STATUS</th>
                                <th class="py-3.5 px-5 text-right pr-8">AKSI</th>
                            </tr>
                            <tr>
                                <td colspan="7" class="p-0">
                                    <div class="w-full h-[1.5px] bg-gray-400/80 -rotate-[0.6deg] origin-left"></div>
                                </td>
                            </tr>
                        </thead>
                        <tbody class="text-[12px] text-[#111827]">
                            <?php foreach ($rows as $row): ?>
                                <?php
                                    $invoice = $row->invoice_number ?? '-';
                                    $waktu = $row->time_label ?? (isset($row->created_at) ? \Carbon\Carbon::parse($row->created_at)->format('d - H.i') : '-');
                                    $pelanggan = strtoupper($row->customer_name ?? ($row->appointment->vehicle->owner_name ?? ($row->appointment->customer_name ?? 'PELANGGAN')));
                                    $metode = strtoupper($row->payment_method ?? '-');
                                    $nominal = $row->subtotal_label ?? number_format((float) ($row->total_amount ?? ($row->grand_total ?? 0)), 0, ',', '.');
                                    $rawStatus = strtoupper($row->payment_status ?? 'SUKSES');
                                    $status = $rawStatus === 'LUNAS' ? 'SUKSES' : $rawStatus;
                                ?>
                                <tr class="hover:bg-gray-50/70 transition">
                                    <td class="py-4 px-5 font-medium whitespace-nowrap"><?= eAttr($invoice); ?></td>
                                    <td class="py-4 px-5 whitespace-nowrap"><?= eAttr($waktu); ?></td>
                                    <td class="py-4 px-5 font-medium whitespace-nowrap"><?= eAttr($pelanggan); ?></td>
                                    <td class="py-4 px-5 whitespace-nowrap"><?= eAttr($metode); ?></td>
                                    <td class="py-4 px-5 whitespace-nowrap"><?= eAttr($nominal); ?></td>
                                    <td class="py-4 px-5 font-semibold whitespace-nowrap"><?= eAttr($status); ?></td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <a href="<?= eAttr($transaksiIndexUrl); ?>?invoice=<?= urlencode($invoice); ?>"
                                           class="inline-flex items-center justify-center gap-1.5 px-5 py-1.5 rounded-md bg-[#F97316] hover:bg-[#EA580C] text-white text-[12px] font-semibold transition shadow-xs">
                                            <span>+</span>
                                            <span>Restock</span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>