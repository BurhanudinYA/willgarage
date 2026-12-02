<?php
$safeRoute = static function (string $name, string $fallback = '#'): string {
    return \Illuminate\Support\Facades\Route::has($name) ? route($name) : $fallback;
};

$riwayatUrl   = $safeRoute('riwayat-servis.index', url('/riwayat-servis'));
$kasirUrl     = $safeRoute('kasir.index', '#');
$transaksiUrl = $safeRoute('transaksi.index', '#');

$rows = collect($rows ?? []);
if ($rows->isEmpty() && empty(($filters['search'] ?? '')) && (($filters['status'] ?? 'SEMUA') === 'SEMUA')) {
    $rows = collect([
        (object) [
            'no_spk'      => 'SPK-2026-1012',
            'time_label'  => '',
            'plat'        => 'B  7   A',
            'mobil'       => 'Rolls-Royce Phantom',
            'mekanik'     => 'Bilal Ibrahim',
            'total_label' => '90.000.000',
            'status'      => 'Lunas (Transfer)',
        ],
        (object) [
            'no_spk'      => 'SPK-2026-1013',
            'time_label'  => '',
            'plat'        => 'B  48  CVK',
            'mobil'       => 'BMW M3 Touring',
            'mekanik'     => 'Rusdi Gunadi',
            'total_label' => '5.400.000',
            'status'      => 'Lunas (Transfer)',
        ],
        (object) [
            'no_spk'      => 'SPK-2026-1014',
            'time_label'  => '',
            'plat'        => 'B  51  AJA',
            'mobil'       => 'Subaru BRZ',
            'mekanik'     => 'Rahman',
            'total_label' => '7.350.000',
            'status'      => 'Lunas (Transfer)',
        ],
        (object) [
            'no_spk'      => 'SPK-2026-1015',
            'time_label'  => '',
            'plat'        => 'B 7777 GD',
            'mobil'       => 'Lamborghini Murcielago',
            'mekanik'     => 'Ridwansyah',
            'total_label' => '105.790.000',
            'status'      => 'Lunas (Transfer)',
        ],
    ]);
}
$filters = $filters ?? ['search' => '', 'status' => 'SEMUA'];
$statusOptions = ['SEMUA', 'LUNAS (TRANSFER)', 'LUNAS (TUNAI)', 'MENUNGGU PEMBAYARAN'];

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

$homepageUrl = \Illuminate\Support\Facades\Route::has('homepage.index')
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
        'url' => \Illuminate\Support\Facades\Route::has('vehicles.index') ? route('vehicles.index') : '#data-kendaraan',
        'active' => $routeIs(['vehicles.*']),
        'roles' => ['admin', 'service_advisor', 'customer'],
    ],
    [
        'label' => 'Jadwal Service',
        'url' => \Illuminate\Support\Facades\Route::has('appointments.index') ? route('appointments.index') : '#jadwal-service',
        'active' => $routeIs(['appointments.*']),
        'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
    ],
    [
        'label' => 'Riwayat Service',
        'url' => $riwayatUrl,
        'active' => $routeIs(['service-histories.*', 'riwayat-servis.*']) || $currentRouteName === '',
        'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
    ],
    [
        'label' => 'Layanan Service',
        'url' => \Illuminate\Support\Facades\Route::has('services.index') ? route('services.index') : '#layanan-service',
        'active' => $routeIs(['service.*']),
        'roles' => ['admin', 'service_advisor', 'customer'],
    ],
    [
        'label' => 'Spareparts',
        'url' => \Illuminate\Support\Facades\Route::has('spareparts.index') ? route('spareparts.index') : '#spareparts',
        'active' => $routeIs(['spareparts.*']),
        'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
    ],
];

$financeMenus = [
    [
        'label' => 'Kasir',
        'url' => $kasirUrl,
        'active' => $routeIs(['cashier.*', 'kasir.*']),
        'roles' => ['admin', 'service_advisor'],
    ],
    [
        'label' => 'Transaksi',
        'url' => $transaksiUrl,
        'active' => $routeIs(['transactions.*', 'transaksi.*']),
        'roles' => ['admin', 'service_advisor'],
    ],
];

$systemMenus = [
    [
        'label' => 'User & Staff',
        'url' => \Illuminate\Support\Facades\Route::has('users.index') ? route('users.index') : '#user-staff',
        'active' => $routeIs(['users.*']),
        'roles' => ['admin'],
    ],
    [
        'label' => 'Abous Us',
        'url' => \Illuminate\Support\Facades\Route::has('about') ? route('about') : '#about-us',
        'active' => $routeIs(['about']),
        'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
    ],
];

$visibleFinanceMenus = array_filter($financeMenus, fn ($item) => in_array($activeRole, $item['roles'], true));

$profileUrl = \Illuminate\Support\Facades\Route::has('profile.index')
    ? route('profile.index')
    : (\Illuminate\Support\Facades\Route::has('profile.edit') ? route('profile.edit') : '#profile');

$logoutUrl = \Illuminate\Support\Facades\Route::has('login') ? route('login') : '#';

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
    <title>Riwayat Service - Will Garage</title>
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
            font-size: 1.75rem;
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
        <!-- Top Header Bar -->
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

        <!-- Main Riwayat Service Body -->
        <main class="flex-1 px-8 py-7 min-w-0 bg-white">
            <h2 class="text-[26px] font-bold text-[#F97316] tracking-tight mb-6">
                Riwayat Service
            </h2>

            <!-- Toolbar Cari Plat / SPK, Filter, dan Tambah Kendaraan + -->
            <div class="no-print flex flex-wrap items-center justify-between gap-4 mb-6">
                <form id="filterForm"
                      method="GET"
                      action="<?= eAttr($riwayatUrl); ?>"
                      class="flex flex-wrap items-center gap-3">
                    <input type="text"
                           name="search"
                           value="<?= eAttr($filters['search'] ?? ''); ?>"
                           placeholder="Cari Plat / SPK"
                           class="w-72 h-10 px-5 rounded-full bg-white border border-gray-800 text-center text-[13px] text-[#111827] placeholder:text-[#111827] focus:outline-none focus:border-[#F97316]">

                    <div class="relative inline-flex items-center">
                        <button type="button"
                                id="filterToggleBtn"
                                class="h-10 px-5 rounded-full bg-white border border-gray-800 text-[13px] italic font-bold text-[#111827] inline-flex items-center gap-2 hover:bg-gray-50 transition">
                            <span>Filter</span>
                            <svg class="w-4 h-4 text-[#111827]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4z"/>
                            </svg>
                        </button>

                        <div id="filterPopover"
                             class="hidden absolute top-12 left-0 z-20 w-56 rounded-xl bg-white border border-gray-300 shadow-lg p-3.5">
                            <label for="statusSelect" class="block text-[11px] font-bold text-gray-700 mb-1.5">
                                Status Pembayaran
                            </label>
                            <select id="statusSelect"
                                    name="status"
                                    class="w-full h-9 px-2.5 rounded-lg border border-gray-300 text-[12px] text-[#111827] mb-3 focus:outline-none focus:border-[#F97316]">
                                <?php foreach ($statusOptions as $opt): ?>
                                    <option value="<?= eAttr($opt); ?>" <?= (($filters['status'] ?? 'SEMUA') === $opt) ? 'selected' : ''; ?>>
                                        <?= eAttr($opt); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="flex items-center justify-between gap-2">
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-lg bg-[#F97316] hover:bg-[#EA580C] text-white text-[12px] font-semibold transition">
                                    Terapkan
                                </button>
                                <a href="<?= eAttr($riwayatUrl); ?>"
                                   class="text-[12px] text-gray-600 hover:text-gray-900">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

                <button type="button"
                        onclick="alert('Arahkan ke halaman / form Tambah Kendaraan')"
                        class="h-11 px-6 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white text-[14px] font-medium inline-flex items-center gap-4 shadow-xs transition">
                    <span>Tambah Kendaraan</span>
                    <span class="text-[20px] leading-none font-normal">+</span>
                </button>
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

            <!-- Tabel Riwayat Service -->
            <div class="bg-white rounded-2xl border border-gray-600 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[12px] font-medium text-[#111827] border-b border-gray-500">
                                <th class="py-3 px-4">No. SPK/Tanggal</th>
                                <th class="py-3 px-4">Plat</th>
                                <th class="py-3 px-4">Mobil</th>
                                <th class="py-3 px-4">Mekanik</th>
                                <th class="py-3 px-4">Total Bayar</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Nota / Struk</th>
                            </tr>
                        </thead>
                        <tbody class="text-[12px] text-[#111827] divide-y divide-gray-400">
                            <?php if ($rows->isNotEmpty()): ?>
                                <?php foreach ($rows as $row): ?>
                                    <?php
                                        $spk = $row->no_spk ?? '-';
                                        $waktu = trim((string) ($row->time_label ?? (isset($row->created_at) ? \Carbon\Carbon::parse($row->created_at)->format('d - H.i') : '')));
                                        $spkDisplay = $waktu !== '' ? ($spk . ' / ' . $waktu) : $spk;
                                        $plat = $row->plat ?? '-';
                                        $mobil = $row->mobil ?? '-';
                                        $mekanik = $row->mekanik ?? '-';
                                        $nominal = $row->total_label ?? number_format((float) ($row->total_amount ?? 0), 0, ',', '.');
                                        $status = $row->status ?? 'Lunas (Transfer)';
                                    ?>
                                    <tr class="hover:bg-gray-50/70 transition">
                                        <td class="py-2.5 px-4 whitespace-nowrap"><?= eAttr($spkDisplay); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap"><?= eAttr($plat); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap"><?= eAttr($mobil); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap"><?= eAttr($mekanik); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap">Rp <?= eAttr($nominal); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap"><?= eAttr($status); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap">
                                            <button type="button"
                                                    onclick='openInvoiceModal(<?= json_encode([
                                                        "spk" => $spkDisplay,
                                                        "plat" => $plat,
                                                        "mobil" => $mobil,
                                                        "mekanik" => $mekanik,
                                                        "total" => "Rp " . $nominal,
                                                        "status" => $status,
                                                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'
                                                    class="px-5 py-1 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white text-[11px] font-medium transition">
                                                Preview Invoice
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="py-8 px-4 text-center text-gray-500">
                                        Data riwayat service tidak ditemukan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal Preview Invoice -->
<div id="invoiceModal"
     onclick="if(event.target===this) closeInvoiceModal()"
     class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-md rounded-xl bg-white border border-gray-300 shadow-lg p-5">
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-200">
            <h3 class="text-[16px] font-bold text-[#F97316]">Preview Invoice</h3>
            <button type="button"
                    onclick="closeInvoiceModal()"
                    class="text-gray-500 hover:text-gray-800 text-[18px] leading-none">&times;</button>
        </div>
        <div class="space-y-2 text-[13px]">
            <div class="flex justify-between py-1 border-b border-gray-100">
                <span class="text-gray-500">No. SPK/Tanggal</span>
                <strong id="invSpk">-</strong>
            </div>
            <div class="flex justify-between py-1 border-b border-gray-100">
                <span class="text-gray-500">Plat</span>
                <strong id="invPlat">-</strong>
            </div>
            <div class="flex justify-between py-1 border-b border-gray-100">
                <span class="text-gray-500">Mobil</span>
                <strong id="invMobil">-</strong>
            </div>
            <div class="flex justify-between py-1 border-b border-gray-100">
                <span class="text-gray-500">Mekanik</span>
                <strong id="invMekanik">-</strong>
            </div>
            <div class="flex justify-between py-1 border-b border-gray-100">
                <span class="text-gray-500">Total Bayar</span>
                <strong id="invTotal">-</strong>
            </div>
            <div class="flex justify-between py-1">
                <span class="text-gray-500">Status</span>
                <strong id="invStatus">-</strong>
            </div>
        </div>
        <div class="mt-4 flex justify-end gap-2">
            <button type="button"
                    onclick="window.print()"
                    class="px-4 py-1.5 rounded-lg bg-[#F97316] hover:bg-[#EA580C] text-white text-[12px] font-semibold transition">
                Cetak
            </button>
            <button type="button"
                    onclick="closeInvoiceModal()"
                    class="px-4 py-1.5 rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white text-[12px] font-semibold transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    const filterToggleBtn = document.getElementById('filterToggleBtn');
    const filterPopover = document.getElementById('filterPopover');

    filterToggleBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        filterPopover.classList.toggle('hidden');
    });

    document.addEventListener('click', function (e) {
        if (!filterPopover.contains(e.target) && e.target !== filterToggleBtn) {
            filterPopover.classList.add('hidden');
        }
    });

    function openInvoiceModal(data) {
        document.getElementById('invSpk').textContent = data.spk || '-';
        document.getElementById('invPlat').textContent = data.plat || '-';
        document.getElementById('invMobil').textContent = data.mobil || '-';
        document.getElementById('invMekanik').textContent = data.mekanik || '-';
        document.getElementById('invTotal').textContent = data.total || '-';
        document.getElementById('invStatus').textContent = data.status || '-';

        const modal = document.getElementById('invoiceModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeInvoiceModal() {
        const modal = document.getElementById('invoiceModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
</body>
</html>