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

$activeRole = auth()->user()->role ?? ($activeRole ?? 'admin');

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

$homepageUrl = Route::has('homepage') ? route('homepage') : '#homepage';

$mainMenus = [
    [
        'label' => 'Homepage',
        'url' => $homepageUrl,
        'active' => $routeIs(['homepage', 'homepage.*']),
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
        'active' => $routeIs(['service.*', 'services.*']),
        'roles' => ['admin', 'service_advisor', 'customer'],
    ],
    [
        'label' => 'Spareparts',
        'url' => Route::has('spareparts.index') ? route('spareparts.index') : '#spareparts',
        'active' => $routeIs(['spareparts.*']),
        'roles' => ['admin', 'service_advisor', 'mechanic'],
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
        'url' => Route::has('transaksi.index')
            ? route('transaksi.index')
            : (Route::has('transactions.index') ? route('transactions.index') : '#transaksi'),
        'active' => $routeIs(['transaksi.*', 'transactions.*']) || $currentRouteName === '',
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
        'label' => 'About Us',
        'url' => Route::has('about') ? route('about') : '#about-us',
        'active' => $routeIs(['about']),
        'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
    ],
];

$visibleFinanceMenus = array_filter($financeMenus, fn ($item) => in_array($activeRole, $item['roles'], true));

$profileUrl = Route::has('profile.index')
    ? route('profile.index')
    : (Route::has('profile.edit') ? route('profile.edit') : '#profile');

$logoutUrl = Route::has('logout') ? route('logout') : '#';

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= eAttr(asset('css/transaksi.css')); ?>">
</head>
<body class="wg-body">
<div class="d-flex min-vh-100 wg-wrapper">
    <!-- Sidebar Kiri -->
    <aside id="wgSidebar" class="wg-sidebar no-print" aria-label="Navigasi Utama">
        <div class="wg-sidebar-nav" data-lenis-prevent>
            <div class="wg-sidebar-top">
                <a href="<?= eAttr($homepageUrl); ?>" class="wg-sidebar-brand">
                    <img src="<?= eAttr(asset('images/logo-wg-light.png')); ?>" alt="WillGarage Logo" class="wg-sidebar-logo">
                </a>
                <button type="button" id="wgSidebarClose" class="btn btn-link wg-sidebar-close d-lg-none" aria-label="Tutup Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                    </svg>
                </button>
            </div>

            <div class="wg-sidebar-group">
                <span class="wg-sidebar-heading">Main Menu</span>
                <ul class="list-unstyled mb-0 wg-sidebar-list">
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
                    <ul class="list-unstyled mb-0 wg-sidebar-list">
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
                <ul class="list-unstyled mb-0 wg-sidebar-list">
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

                <form method="POST" action="<?= eAttr($logoutUrl); ?>" class="m-0">
                    <?= csrf_field(); ?>
                    <button type="submit" class="btn btn-link wg-sidebar-logout-icon border-0 bg-transparent p-0" title="Sign Out" aria-label="Sign Out">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                            <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    <div id="wgSidebarBackdrop" class="wg-sidebar-backdrop"></div>

    <!-- Area Konten Utama -->
    <div class="flex-grow-1 d-flex flex-column min-w-0">
        <!-- Top Bar -->
        <header class="wg-topbar no-print">
            <div class="wg-topbar-left">
                <button type="button" id="wgSidebarToggle" class="btn btn-link wg-topbar-menu-btn d-lg-none" aria-label="Buka Menu">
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

                <button type="button" class="btn wg-notif-btn" aria-label="Notifikasi" title="Notifikasi">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6"/>
                    </svg>
                </button>

                <form method="POST" action="<?= eAttr($logoutUrl); ?>" class="m-0">
                    <?= csrf_field(); ?>
                    <button type="submit" class="btn wg-signout-btn border-0">
                        Sign Out
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Transaksi Body -->
        <main class="flex-grow-1 wg-main-content">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="wg-page-title mb-0">
                    Riwayat Transaksi Penjualan
                </h2>

                <a href="#"
                   onclick="window.print(); return false;"
                   class="btn btn-dark wg-download-btn no-print">
                    <svg class="wg-icon-sm" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Unduh Rekap Transaksi</span>
                </a>
            </div>

            <?php if (session('success')): ?>
                <div class="alert alert-success wg-alert no-print" role="alert">
                    <?= eAttr(session('success')); ?>
                </div>
            <?php endif; ?>

            <?php if (session('error')): ?>
                <div class="alert alert-danger wg-alert no-print" role="alert">
                    <?= eAttr(session('error')); ?>
                </div>
            <?php endif; ?>

            <!-- Card Tabel Transaksi -->
            <div class="card wg-table-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 wg-table">
                        <thead>
                            <tr class="wg-table-head-row">
                                <th class="py-3 px-4">NO.INVOICE</th>
                                <th class="py-3 px-4">TANGGAL &amp; WAKTU</th>
                                <th class="py-3 px-4">NAMA PELANGGAN</th>
                                <th class="py-3 px-4">METODE BAYAR</th>
                                <th class="py-3 px-4">NOMINAL SUBTOTAL</th>
                                <th class="py-3 px-4">STATUS</th>
                                <th class="py-3 px-4 text-end pe-4">AKSI</th>
                            </tr>
                            <tr class="wg-table-divider-row">
                                <td colspan="7" class="p-0">
                                    <div class="wg-table-divider"></div>
                                </td>
                            </tr>
                        </thead>
                        <tbody class="wg-table-body">
                            <?php foreach ($rows as $row): ?>
                                <?php
                                    $invoice   = $row->invoice_number ?? '-';
                                    $waktu     = $row->time_label ?? (isset($row->created_at) ? \Carbon\Carbon::parse($row->created_at)->format('d - H.i') : '-');
                                    $pelanggan = strtoupper($row->customer_name ?? ($row->appointment->vehicle->owner_name ?? ($row->appointment->customer_name ?? 'PELANGGAN')));
                                    $metode    = strtoupper($row->payment_method ?? '-');
                                    $nominal   = $row->subtotal_label ?? number_format((float) ($row->total_amount ?? ($row->grand_total ?? 0)), 0, ',', '.');
                                    $rawStatus = strtoupper($row->payment_status ?? 'SUKSES');
                                    $status    = $rawStatus === 'LUNAS' ? 'SUKSES' : $rawStatus;

                                    $spkDisplay = $row->spk_number ?? $invoice;
                                    $plat       = strtoupper($row->appointment->vehicle->license_plate ?? ($row->license_plate ?? '-'));
                                    $mobil      = strtoupper($row->appointment->vehicle->model ?? ($row->vehicle_name ?? $pelanggan));
                                    $mekanik    = strtoupper($row->mechanic_name ?? ($row->appointment->mechanic->name ?? $metode));
                                ?>
                                <tr class="wg-table-row">
                                    <td class="py-3 px-4 fw-medium text-nowrap"><?= eAttr($invoice); ?></td>
                                    <td class="py-3 px-4 text-nowrap"><?= eAttr($waktu); ?></td>
                                    <td class="py-3 px-4 fw-medium text-nowrap"><?= eAttr($pelanggan); ?></td>
                                    <td class="py-3 px-4 text-nowrap"><?= eAttr($metode); ?></td>
                                    <td class="py-3 px-4 text-nowrap">Rp <?= eAttr($nominal); ?></td>
                                    <td class="py-3 px-4 fw-semibold text-nowrap"><?= eAttr($status); ?></td>
                                    <td class="py-3 px-4 text-end text-nowrap">
                                        <button type="button"
                                                onclick='openInvoiceModal(<?= json_encode([
                                                    "invoice"   => $invoice,
                                                    "waktu"     => $waktu,
                                                    "pelanggan" => $pelanggan,
                                                    "metode"    => $metode,
                                                    "spk"       => $spkDisplay,
                                                    "plat"      => $plat,
                                                    "mobil"     => $mobil,
                                                    "mekanik"   => $mekanik,
                                                    "total"     => "Rp " . $nominal,
                                                    "status"    => $status,
                                                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'
                                                class="btn wg-preview-btn">
                                            Preview Invoice
                                        </button>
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

<!-- Modal Preview Invoice -->
<div id="wgInvoiceModal" class="wg-modal-backdrop d-none">
    <div id="wgInvoicePrintArea" class="wg-invoice-card">
        <div class="d-flex align-items-start justify-content-between border-bottom pb-3 mb-3 wg-invoice-header">
            <div>
                <h3 class="wg-invoice-brand mb-0">Will Garage</h3>
                <p class="wg-invoice-subtitle mb-0">Bukti Transaksi / Preview Invoice</p>
            </div>
            <div class="text-end">
                <div id="modalInvoice" class="wg-invoice-number">-</div>
                <div id="modalWaktu" class="wg-invoice-time">-</div>
            </div>
        </div>

        <div class="wg-invoice-details mb-4">
            <div class="d-flex justify-content-between">
                <span class="wg-invoice-label">Nama Pelanggan</span>
                <span id="modalPelanggan" class="wg-invoice-value">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="wg-invoice-label">Metode Pembayaran</span>
                <span id="modalMetode" class="wg-invoice-value">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="wg-invoice-label">No. SPK</span>
                <span id="modalSpk" class="wg-invoice-value">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="wg-invoice-label">No. Plat</span>
                <span id="modalPlat" class="wg-invoice-value">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="wg-invoice-label">Kendaraan</span>
                <span id="modalMobil" class="wg-invoice-value">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="wg-invoice-label">Mekanik</span>
                <span id="modalMekanik" class="wg-invoice-value">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="wg-invoice-label">Status</span>
                <span id="modalStatus" class="wg-invoice-value">-</span>
            </div>
        </div>

        <div class="wg-invoice-total-box mb-4 d-flex align-items-center justify-content-between">
            <span class="wg-invoice-total-label">Total</span>
            <span id="modalTotal" class="wg-invoice-total-value">Rp 0</span>
        </div>

        <div class="no-print-modal d-flex align-items-center justify-content-end gap-2">
            <button type="button"
                onclick="closeInvoiceModal()"
                class="btn btn-outline-secondary wg-modal-close-btn">
                Tutup
            </button>
            <button type="button"
                onclick="window.print()"
                class="btn btn-dark wg-modal-print-btn">
                Print Invoice
            </button>
        </div>
    </div>
</div>

<script>
    function openInvoiceModal(data) {
        const setText = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val || '-';
        };

        setText('modalInvoice', data.invoice);
        setText('modalWaktu', data.waktu);
        setText('modalPelanggan', data.pelanggan);
        setText('modalMetode', data.metode);
        setText('modalSpk', data.spk);
        setText('modalPlat', data.plat);
        setText('modalMobil', data.mobil);
        setText('modalMekanik', data.mekanik);
        setText('modalTotal', data.total);
        setText('modalStatus', data.status);

        const modal = document.getElementById('wgInvoiceModal');
        if (modal) {
            modal.classList.remove('d-none');
            modal.classList.add('d-flex');
        }
    }

    function closeInvoiceModal() {
        const modal = document.getElementById('wgInvoiceModal');
        if (modal) {
            modal.classList.add('d-none');
            modal.classList.remove('d-flex');
        }
    }
</script>
</body>
</html>
