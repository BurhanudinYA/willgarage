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
        'label' => 'About Us',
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= eAttr(asset('css/riwayat-servis.css')); ?>">
</head>
<body class="wg-riwayat-body">
<div class="wg-shell">
    <aside id="wgSidebar" class="wg-sidebar no-print" aria-label="Navigasi Utama">
        <div class="wg-sidebar-nav" data-lenis-prevent>
            <div class="wg-sidebar-top">
                <a href="<?= eAttr($homepageUrl); ?>" class="wg-sidebar-brand">
                    <img src="<?= eAttr(asset('images/logo-wg-light.png')); ?>" alt="WillGarage Logo" class="wg-sidebar-logo">
                </a>
                <button type="button" id="wgSidebarClose" class="wg-sidebar-close d-lg-none" aria-label="Tutup Menu">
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

    <div class="wg-main-col">
        <header class="wg-topbar no-print">
            <div class="wg-topbar-left">
                <button type="button" id="wgSidebarToggle" class="wg-topbar-menu-btn d-lg-none" aria-label="Buka Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
                    </svg>
                </button>
                <a href="<?= eAttr($homepageUrl); ?>" class="wg-topbar-title">
                    Will Garage
                </a>
            </div>

            <div class="wg-topbar-actions">
                <span id="wgWorkshopStatus" class="wg-status-pill <?= $isWorkshopOpen ? 'is-open' : 'is-closed'; ?>">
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

        <main class="wg-riwayat-main">
            <h2 class="wg-riwayat-title">Riwayat Service</h2>

            <div class="no-print d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <form id="filterForm"
                      method="GET"
                      action="<?= eAttr($riwayatUrl); ?>"
                      class="d-flex flex-wrap align-items-center gap-2">
                    <input type="text"
                           name="search"
                           value="<?= eAttr($filters['search'] ?? ''); ?>"
                           placeholder="Cari Plat / SPK"
                           class="wg-search-input">

                    <div class="position-relative d-inline-flex align-items-center">
                        <button type="button" id="filterToggleBtn" class="wg-filter-btn">
                            <span>Filter</span>
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4z"/>
                            </svg>
                        </button>

                        <div id="filterPopover" class="wg-filter-popover d-none">
                            <label for="statusSelect" class="form-label small fw-bold text-secondary mb-1">
                                Status Pembayaran
                            </label>
                            <select id="statusSelect" name="status" class="form-select form-select-sm mb-3">
                                <?php foreach ($statusOptions as $opt): ?>
                                    <option value="<?= eAttr($opt); ?>" <?= (($filters['status'] ?? 'SEMUA') === $opt) ? 'selected' : ''; ?>>
                                        <?= eAttr($opt); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <button type="submit" class="wg-btn-apply">Terapkan</button>
                                <a href="<?= eAttr($riwayatUrl); ?>" class="small text-secondary text-decoration-none">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>

                <button type="button"
                        onclick="alert('Arahkan ke halaman / form Tambah Kendaraan')"
                        class="wg-btn-add-vehicle">
                    <span>Tambah Kendaraan</span>
                    <span class="fs-5 lh-1 fw-normal">+</span>
                </button>
            </div>

            <?php if (session('success')): ?>
                <div class="no-print alert alert-success fw-semibold small" role="alert">
                    <?= eAttr(session('success')); ?>
                </div>
            <?php endif; ?>

            <?php if (session('error')): ?>
                <div class="no-print alert alert-danger fw-semibold small" role="alert">
                    <?= eAttr(session('error')); ?>
                </div>
            <?php endif; ?>

            <div class="wg-table-card">
                <div class="table-responsive">
                    <table class="table wg-riwayat-table">
                        <thead>
                            <tr>
                                <th>No. SPK/Tanggal</th>
                                <th>Plat</th>
                                <th>Mobil</th>
                                <th>Mekanik</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                                <th>Nota / Struk</th>
                            </tr>
                        </thead>
                        <tbody>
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
                                    <tr>
                                        <td><?= eAttr($spkDisplay); ?></td>
                                        <td><?= eAttr($plat); ?></td>
                                        <td><?= eAttr($mobil); ?></td>
                                        <td><?= eAttr($mekanik); ?></td>
                                        <td>Rp <?= eAttr($nominal); ?></td>
                                        <td><?= eAttr($status); ?></td>
                                        <td>
                                            <button type="button"
                                                    onclick='openInvoiceModal(<?= json_encode([
                                                        "spk" => $spkDisplay,
                                                        "plat" => $plat,
                                                        "mobil" => $mobil,
                                                        "mekanik" => $mekanik,
                                                        "total" => "Rp " . $nominal,
                                                        "status" => $status,
                                                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'
                                                    class="wg-btn-preview">
                                                Preview Invoice
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="py-5 text-center text-secondary">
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

<!-- Modal Preview Invoice (Bootstrap 5) -->
<div class="modal fade no-print" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border">
            <div class="modal-header">
                <h3 class="modal-title fs-6 fw-bold" id="invoiceModalLabel" style="color: var(--wg-orange);">Preview Invoice</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-secondary">No. SPK/Tanggal</span>
                    <strong id="invSpk">-</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-secondary">Plat</span>
                    <strong id="invPlat">-</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-secondary">Mobil</span>
                    <strong id="invMobil">-</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-secondary">Mekanik</span>
                    <strong id="invMekanik">-</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-secondary">Total Bayar</span>
                    <strong id="invTotal">-</strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-secondary">Status</span>
                    <strong id="invStatus">-</strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="window.print()" class="wg-btn-apply">Cetak</button>
                <button type="button" class="wg-btn-preview" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const filterToggleBtn = document.getElementById('filterToggleBtn');
    const filterPopover = document.getElementById('filterPopover');
    const sidebarEl = document.getElementById('wgSidebar');
    const backdropEl = document.getElementById('wgSidebarBackdrop');
    const toggleSidebarBtn = document.getElementById('wgSidebarToggle');
    const closeSidebarBtn = document.getElementById('wgSidebarClose');

    if (filterToggleBtn && filterPopover) {
        filterToggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            filterPopover.classList.toggle('d-none');
        });

        document.addEventListener('click', function (e) {
            if (!filterPopover.contains(e.target) && e.target !== filterToggleBtn) {
                filterPopover.classList.add('d-none');
            }
        });
    }

    function setSidebarState(open) {
        if (!sidebarEl || !backdropEl) return;
        sidebarEl.classList.toggle('is-open', open);
        backdropEl.classList.toggle('is-open', open);
    }

    toggleSidebarBtn?.addEventListener('click', () => setSidebarState(true));
    closeSidebarBtn?.addEventListener('click', () => setSidebarState(false));
    backdropEl?.addEventListener('click', () => setSidebarState(false));

    function openInvoiceModal(data) {
        document.getElementById('invSpk').textContent = data.spk || '-';
        document.getElementById('invPlat').textContent = data.plat || '-';
        document.getElementById('invMobil').textContent = data.mobil || '-';
        document.getElementById('invMekanik').textContent = data.mekanik || '-';
        document.getElementById('invTotal').textContent = data.total || '-';
        document.getElementById('invStatus').textContent = data.status || '-';

        const modalEl = document.getElementById('invoiceModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }
</script>
</body>
</html>