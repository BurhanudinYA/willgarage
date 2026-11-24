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
    <aside class="no-print w-60 shrink-0 bg-[#0B111E] text-white flex flex-col justify-between select-none border-r border-slate-700/60">
        <div>
            <!-- Logo WG -->
            <div class="py-5 px-4 flex justify-center border-b border-slate-600/60">
                <svg class="h-14 w-auto text-[#F97316]" viewBox="0 0 120 70" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="WG">
                    <path d="M12 12L24 56L36 26L48 56L60 12" stroke="currentColor" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M98 20C91 13 78 13 70 21C62 29 62 43 70 51C78 59 92 58 99 49V36H83" stroke="currentColor" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <!-- Navigasi Menu -->
            <nav class="text-[14px]">
                <div class="px-4 py-4 border-b border-slate-600/60">
                    <div class="mb-2.5 text-[11px] font-semibold text-[#F97316]">Main Menu</div>
                    <ul class="space-y-2 text-slate-100 text-center">
                        <li><a href="#" class="block py-1 hover:text-[#F97316] transition">Homepage</a></li>
                        <li><a href="#" class="block py-1 hover:text-[#F97316] transition">Data Kendaraan</a></li>
                        <li><a href="#" class="block py-1 hover:text-[#F97316] transition">Jadwal Service</a></li>
                        <li>
                            <a href="<?= htmlspecialchars($riwayatUrl, ENT_QUOTES, 'UTF-8'); ?>"
                               class="flex items-center justify-center w-full py-2 rounded-lg bg-[#F97316] hover:bg-[#EA580C] text-white font-semibold transition shadow-sm">
                                <span>Riwayat Service</span>
                            </a>
                        </li>
                        <li><a href="#" class="block py-1 hover:text-[#F97316] transition">Layanan Service</a></li>
                        <li><a href="#" class="block py-1 hover:text-[#F97316] transition">Sparepart</a></li>
                    </ul>
                </div>

                <div class="px-4 py-4 border-b border-slate-600/60">
                    <div class="mb-2 text-[11px] font-semibold text-[#F97316]">Keuangan &amp; Operasional</div>
                    <a href="<?= htmlspecialchars($kasirUrl, ENT_QUOTES, 'UTF-8'); ?>"
                       class="block text-center text-slate-100 hover:text-[#F97316] transition py-1 mb-2">
                        Kasir
                    </a>
                    <a href="<?= htmlspecialchars($transaksiUrl, ENT_QUOTES, 'UTF-8'); ?>"
                       class="block text-center text-slate-100 hover:text-[#F97316] transition py-1">
                        Transaksi
                    </a>
                </div>

                <div class="px-4 py-4">
                    <div class="mb-2.5 text-[11px] font-semibold text-[#F97316]">Sistem</div>
                    <ul class="space-y-2 text-slate-100 text-center">
                        <li><a href="#" class="block py-1 hover:text-[#F97316] transition">User &amp; Staff</a></li>
                        <li><a href="#" class="block py-1 hover:text-[#F97316] transition">About Us</a></li>
                    </ul>
                </div>
            </nav>
        </div>

        <!-- Profil Bawah Sidebar -->
        <div class="px-4 py-3.5 border-t border-slate-600/60 flex items-center justify-between">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-full border border-white/80 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="leading-tight truncate">
                    <div class="text-[12px] font-semibold text-white truncate">M. Wildan</div>
                    <div class="text-[10px] font-medium text-[#F97316]">Owner</div>
                </div>
            </div>
            <a href="#" title="Keluar" class="text-[#F97316] hover:text-[#FB923C] transition p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </a>
        </div>
    </aside>

    <!-- Area Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header Bar -->
        <header class="no-print h-[96px] bg-white border-b border-gray-300 px-8 flex items-center justify-between">
            <h1 class="text-[28px] font-bold text-[#F97316] tracking-tight">Will Garage</h1>

            <div class="flex items-center gap-2.5">
                <span class="px-4 py-1.5 rounded-lg bg-[#F97316] text-white text-[12px] font-medium shadow-xs">
                    Bengkel Buka (08.00 - 18.00)
                </span>

                <button type="button"
                        aria-label="Notifikasi"
                        class="p-2 rounded-lg bg-[#F97316] hover:bg-[#EA580C] text-white transition shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </button>

                <a href="#"
                   class="inline-flex items-center justify-center px-5 py-1.5 rounded-lg bg-[#F97316] hover:bg-[#EA580C] text-white text-[12px] font-semibold transition shadow-xs">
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
                      action="<?= htmlspecialchars($riwayatUrl, ENT_QUOTES, 'UTF-8'); ?>"
                      class="flex flex-wrap items-center gap-3">
                    <input type="text"
                           name="search"
                           value="<?= htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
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
                                    <option value="<?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?>" <?= (($filters['status'] ?? 'SEMUA') === $opt) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="flex items-center justify-between gap-2">
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-lg bg-[#F97316] hover:bg-[#EA580C] text-white text-[12px] font-semibold transition">
                                    Terapkan
                                </button>
                                <a href="<?= htmlspecialchars($riwayatUrl, ENT_QUOTES, 'UTF-8'); ?>"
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
                    <?= htmlspecialchars(session('success'), ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <?php if (session('error')): ?>
                <div class="no-print mb-4 p-3.5 rounded-lg bg-red-100 border border-red-400 text-red-800 text-[13px] font-semibold">
                    <?= htmlspecialchars(session('error'), ENT_QUOTES, 'UTF-8'); ?>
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
                                        <td class="py-2.5 px-4 whitespace-nowrap"><?= htmlspecialchars($spkDisplay, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap"><?= htmlspecialchars($plat, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap"><?= htmlspecialchars($mobil, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap"><?= htmlspecialchars($mekanik, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap">Rp <?= htmlspecialchars($nominal, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="py-2.5 px-4 whitespace-nowrap"><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?></td>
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