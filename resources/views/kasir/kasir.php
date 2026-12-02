<?php
$catalogItems = $catalogItems ?? [
    [
        'id' => 1,
        'name' => 'Paket ganti oli platinum',
        'type' => 'Service',
        'category' => 'paket_servis',
        'desc' => 'Oli Synthetic 4L + Filter + Checkup',
        'price' => 450000,
    ],
    [
        'id' => 2,
        'name' => 'Kampas Rem Depan Avanza',
        'type' => 'Service',
        'category' => 'sparepart',
        'desc' => 'Carbon Clean + Scan Diagnostik',
        'price' => 550000,
    ],
    [
        'id' => 3,
        'name' => 'Servis Berkala & Tune Up',
        'type' => 'Service',
        'category' => 'paket_servis',
        'desc' => 'Pembersihan Throttle Body + Busi + Cek Rem',
        'price' => 350000,
    ],
    [
        'id' => 4,
        'name' => 'Oli Mesin MPX 1 0.8L',
        'type' => 'Sparepart',
        'category' => 'sparepart',
        'desc' => 'Oli pelumas mesin motor 4-tak',
        'price' => 55000,
    ],
];

$customers = $customers ?? [
    [
        'id' => 1,
        'label' => 'B 1234 SKD - Burhan (Avanza)',
    ],
    [
        'id' => 2,
        'label' => 'D 4321 KLM - Budi Santoso (Vario 125)',
    ],
    [
        'id' => 3,
        'label' => 'D 8890 ABC - Rina Wijaya (Avanza)',
    ],
];

$defaultCart = $defaultCart ?? [
    [
        'id' => 1,
        'name' => 'Paket Ganti Oli Platinum',
        'qty' => 1,
        'price' => 450000,
    ],
];

$nextInvoice = $nextInvoice ?? ('TRX-' . date('Ymd') . '-001');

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
        'active' => $routeIs(['transactions.*', 'transaksi.*']),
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

$checkoutAction = Route::has('transaksi.store')
    ? route('transaksi.store')
    : (Route::has('transactions.store') ? route('transactions.store') : '#');

$profileUrl = Route::has('profile.index')
    ? route('profile.index')
    : (Route::has('profile.edit') ? route('profile.edit') : '#profile');

$logoutUrl = Route::has('login') ? route('login') : '#';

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
    <title>Kasir - Will Garage</title>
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
        <!-- Top Bar Baru -->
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

        <!-- Main POS Body -->
        <main class="flex-1 px-7 py-6">
            <h2 class="text-[20px] font-bold text-[#F97316] tracking-tight mb-4">
                Point Of Sales (POS) Kasir
            </h2>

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

            <?php if (!empty($errors) && $errors->any()): ?>
                <div class="no-print mb-4 p-3.5 rounded-lg bg-red-100 border border-red-400 text-red-800 text-[13px]">
                    <ul class="list-disc pl-5 space-y-1">
                        <?php foreach ($errors->all() as $err): ?>
                            <li><?= eAttr($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
                <!-- Kolom Kiri: Search, Filter & Katalog Item -->
                <div class="xl:col-span-8 space-y-4">
                    <!-- Search & Filter Bar -->
                    <div class="no-print bg-white border border-gray-300 rounded-lg p-2.5 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <div class="flex-1 flex items-center bg-[#F97316] rounded-md px-3 py-1.5 text-white">
                            <input type="text"
                                   id="search-item"
                                   oninput="filterCatalog()"
                                   placeholder="Cari layanan atau sparepart"
                                   class="w-full bg-transparent text-white placeholder-white/95 text-[12px] font-medium focus:outline-none">
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button"
                                    id="btn-filter-all"
                                    onclick="setCategory('all')"
                                    class="px-3.5 py-1.5 rounded-md bg-[#F97316] text-white text-[12px] font-semibold shadow-xs transition">
                                Semua item
                            </button>
                            <button type="button"
                                    id="btn-filter-paket"
                                    onclick="setCategory('paket_servis')"
                                    class="px-3.5 py-1.5 rounded-md bg-orange-100 hover:bg-[#F97316] text-[#9A3412] hover:text-white text-[12px] font-semibold transition">
                                Paket servis
                            </button>
                        </div>
                    </div>

                    <!-- Grid Kartu Layanan & Sparepart -->
                    <div id="catalog-grid" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach ($catalogItems as $item): ?>
                            <div class="catalog-card bg-white border border-gray-300 rounded-lg p-4 flex flex-col justify-between min-h-[145px] hover:border-[#F97316] transition"
                                 data-name="<?= eAttr(strtolower($item['name'] . ' ' . $item['desc'])); ?>"
                                 data-category="<?= eAttr($item['category']); ?>">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="text-[13px] font-semibold text-[#111827]">
                                            <?= eAttr($item['name']); ?>
                                        </div>
                                        <div class="text-[10px] text-gray-500 mt-0.5">
                                            <?= eAttr($item['desc']); ?>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded bg-orange-100 text-[#EA580C] text-[10px] font-semibold shrink-0">
                                        <?= eAttr($item['type']); ?>
                                    </span>
                                </div>

                                <div class="flex items-center justify-between pt-6">
                                    <span class="text-[12px] font-bold text-[#111827]">
                                        Rp <?= number_format((float) $item['price'], 0, ',', '.'); ?>
                                    </span>
                                    <button type="button"
                                            onclick='addToCart(<?= json_encode($item); ?>)'
                                            title="Tambah ke keranjang"
                                            class="w-7 h-7 rounded-md bg-[#F97316] hover:bg-[#EA580C] text-white font-bold text-[15px] flex items-center justify-center transition shadow-xs">
                                        +
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Kolom Kanan: Keranjang Belanja & Pembayaran -->
                <div class="xl:col-span-4">
                    <form action="<?= eAttr($checkoutAction); ?>"
                          method="POST"
                          id="pos-checkout-form"
                          class="bg-white border border-gray-300 rounded-lg p-4 space-y-3.5">
                        <input type="hidden" name="_token" value="<?= eAttr(csrf_token()); ?>">
                        <input type="hidden" name="invoice_number" value="<?= eAttr($nextInvoice); ?>">
                        <input type="hidden" name="appointment_id" id="form-appointment-id" value="1">
                        <input type="hidden" name="total_amount" id="form-total-amount" value="0">
                        <input type="hidden" name="tax" id="form-tax" value="0">
                        <input type="hidden" name="payment_method" id="form-payment-method" value="Cash">
                        <input type="hidden" name="paid_amount" id="form-paid-amount" value="0">

                        <!-- Header Keranjang -->
                        <div class="flex items-center justify-between pb-2 border-b border-gray-200">
                            <h3 class="text-[13px] font-bold text-[#111827]">Keranjang Belanja</h3>
                            <button type="button"
                                    onclick="resetCart()"
                                    class="no-print text-[11px] font-semibold text-[#F97316] hover:text-[#EA580C] transition">
                                Reset
                            </button>
                        </div>

                        <!-- Pilih Pelanggan / Mobil -->
                        <div>
                            <label for="customer-select" class="block text-[9px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                                PILIH PELANGGAN / MOBIL
                            </label>
                            <select id="customer-select"
                                    onchange="document.getElementById('form-appointment-id').value = this.value;"
                                    class="w-full rounded-md bg-[#0B111E] text-white text-[11px] font-semibold px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#F97316]">
                                <?php foreach ($customers as $cust): ?>
                                    <option value="<?= (int) $cust['id']; ?>">
                                        <?= eAttr($cust['label']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Daftar Item Keranjang -->
                        <div id="cart-items-list" class="space-y-2.5 py-2 border-b border-gray-200 min-h-[52px]"></div>

                        <!-- Ringkasan Harga -->
                        <div class="space-y-1.5 text-[11px] pt-1">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600 font-medium">Subtotal</span>
                                <span id="summary-subtotal" class="font-bold text-[#111827]">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600 font-medium">Pajak PPN (11%)</span>
                                <span id="summary-tax" class="font-semibold text-gray-700">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between pt-1.5 border-t border-gray-200 text-[13px]">
                                <span class="font-bold text-[#111827]">Total Bayar</span>
                                <span id="summary-grand-total" class="font-extrabold text-[#F97316]">Rp 0</span>
                            </div>
                        </div>

                        <!-- Metode Pembayaran -->
                        <div class="no-print grid grid-cols-3 gap-2 pt-1">
                            <button type="button"
                                    id="pay-btn-Cash"
                                    onclick="selectPayment('Cash')"
                                    class="pay-method-btn py-1.5 rounded-md bg-[#0B111E] text-white text-[11px] font-semibold border border-[#0B111E] transition">
                                Cash
                            </button>
                            <button type="button"
                                    id="pay-btn-QRIS"
                                    onclick="selectPayment('QRIS')"
                                    class="pay-method-btn py-1.5 rounded-md bg-white text-[#111827] text-[11px] font-semibold border border-gray-300 hover:border-[#0B111E] transition">
                                QRIS
                            </button>
                            <button type="button"
                                    id="pay-btn-Kasbon"
                                    onclick="selectPayment('Kasbon')"
                                    class="pay-method-btn py-1.5 rounded-md bg-white text-[#111827] text-[11px] font-semibold border border-gray-300 hover:border-[#0B111E] transition">
                                Kasbon
                            </button>
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit"
                                onclick="prepareCheckoutAndPrint()"
                                class="no-print w-full py-2.5 rounded-md bg-[#F97316] hover:bg-[#EA580C] text-white text-[12px] font-bold transition shadow-xs">
                            Bayar &amp; Cetak Struk
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    const TAX_RATE = 0.11;
    let activeCategory = 'all';
    let cart = <?= json_encode($defaultCart); ?>;

    function formatRupiah(num) {
        return 'Rp ' + Math.round(Number(num) || 0).toLocaleString('id-ID');
    }

    function setCategory(category) {
        activeCategory = category;
        const btnAll = document.getElementById('btn-filter-all');
        const btnPaket = document.getElementById('btn-filter-paket');

        if (category === 'all') {
            btnAll.className = 'px-3.5 py-1.5 rounded-md bg-[#F97316] text-white text-[12px] font-semibold shadow-xs transition';
            btnPaket.className = 'px-3.5 py-1.5 rounded-md bg-orange-100 hover:bg-[#F97316] text-[#9A3412] hover:text-white text-[12px] font-semibold transition';
        } else {
            btnPaket.className = 'px-3.5 py-1.5 rounded-md bg-[#F97316] text-white text-[12px] font-semibold shadow-xs transition';
            btnAll.className = 'px-3.5 py-1.5 rounded-md bg-orange-100 hover:bg-[#F97316] text-[#9A3412] hover:text-white text-[12px] font-semibold transition';
        }

        filterCatalog();
    }

    function filterCatalog() {
        const keyword = (document.getElementById('search-item').value || '').toLowerCase().trim();
        document.querySelectorAll('.catalog-card').forEach(card => {
            const name = card.getAttribute('data-name') || '';
            const category = card.getAttribute('data-category') || '';
            const matchCategory = (activeCategory === 'all') || (category === activeCategory);
            const matchKeyword = !keyword || name.includes(keyword);
            card.style.display = (matchCategory && matchKeyword) ? '' : 'none';
        });
    }

    function addToCart(item) {
        const existing = cart.find(entry => Number(entry.id) === Number(item.id));
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({
                id: item.id,
                name: item.name,
                qty: 1,
                price: Number(item.price) || 0
            });
        }
        renderCart();
    }

    function changeQty(index, delta) {
        if (!cart[index]) return;
        cart[index].qty += delta;
        if (cart[index].qty <= 0) {
            cart.splice(index, 1);
        }
        renderCart();
    }

    function resetCart() {
        cart = [];
        renderCart();
    }

    function selectPayment(method) {
        document.getElementById('form-payment-method').value = method;
        document.querySelectorAll('.pay-method-btn').forEach(btn => {
            btn.className = 'pay-method-btn py-1.5 rounded-md bg-white text-[#111827] text-[11px] font-semibold border border-gray-300 hover:border-[#0B111E] transition';
        });
        const activeBtn = document.getElementById('pay-btn-' + method);
        if (activeBtn) {
            activeBtn.className = 'pay-method-btn py-1.5 rounded-md bg-[#0B111E] text-white text-[11px] font-semibold border border-[#0B111E] transition';
        }
    }

    function renderCart() {
        const listEl = document.getElementById('cart-items-list');
        listEl.innerHTML = '';

        let subtotal = 0;

        if (!cart.length) {
            listEl.innerHTML = '<div class="text-[11px] text-gray-400 py-2">Keranjang masih kosong. Klik tombol + pada item.</div>';
        } else {
            cart.forEach((item, idx) => {
                const lineTotal = (Number(item.price) || 0) * (Number(item.qty) || 1);
                subtotal += lineTotal;

                const row = document.createElement('div');
                row.className = 'flex items-start justify-between gap-2';
                row.innerHTML = `
                    <div class="min-w-0">
                        <div class="text-[11px] font-bold text-[#111827] truncate">${item.name}</div>
                        <div class="flex items-center gap-1.5 text-[10px] text-gray-500 mt-0.5">
                            <button type="button" onclick="changeQty(${idx}, -1)" class="w-4 h-4 rounded bg-gray-100 hover:bg-gray-200 text-[#111827] font-bold leading-none">-</button>
                            <span>${item.qty}x ${formatRupiah(item.price).replace('Rp ', 'Rp')}</span>
                            <button type="button" onclick="changeQty(${idx}, 1)" class="w-4 h-4 rounded bg-gray-100 hover:bg-gray-200 text-[#111827] font-bold leading-none">+</button>
                        </div>
                    </div>
                    <div class="text-[11px] font-bold text-[#111827] whitespace-nowrap">
                        ${formatRupiah(lineTotal)}
                    </div>
                `;
                listEl.appendChild(row);
            });
        }

        const tax = Math.round(subtotal * TAX_RATE);
        const grandTotal = subtotal + tax;

        document.getElementById('summary-subtotal').innerText = formatRupiah(subtotal);
        document.getElementById('summary-tax').innerText = formatRupiah(tax);
        document.getElementById('summary-grand-total').innerText = formatRupiah(grandTotal);

        document.getElementById('form-total-amount').value = subtotal;
        document.getElementById('form-tax').value = tax;
        document.getElementById('form-paid-amount').value = grandTotal;
    }

    function prepareCheckoutAndPrint() {
        renderCart();
        setTimeout(() => {
            window.print();
        }, 100);
    }

    renderCart();
</script>
</body>
</html>