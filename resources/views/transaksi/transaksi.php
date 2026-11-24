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
                        <li><a href="#" class="block py-1 hover:text-[#F97316] transition">Riwayat Service</a></li>
                        <li><a href="#" class="block py-1 hover:text-[#F97316] transition">Layanan Service</a></li>
                        <li><a href="#" class="block py-1 hover:text-[#F97316] transition">Sparepart</a></li>
                    </ul>
                </div>

                <div class="px-4 py-4 border-b border-slate-600/60">
                    <div class="mb-2 text-[11px] font-semibold text-[#F97316]">Keuangan &amp; Operasional</div>
                    <a href="<?= htmlspecialchars(route('kasir.index'), ENT_QUOTES, 'UTF-8'); ?>"
                       class="block text-center text-slate-100 hover:text-[#F97316] transition py-1 mb-2">
                        Kasir
                    </a>
                    <a href="<?= htmlspecialchars(route('transaksi.index'), ENT_QUOTES, 'UTF-8'); ?>"
                       class="flex items-center justify-center w-full py-2 rounded-lg bg-[#F97316] hover:bg-[#EA580C] text-white font-semibold transition shadow-sm">
                        <span>Transaksi</span>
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
            <h1 class="text-[24px] font-bold text-[#F97316] tracking-tight">Will Garage</h1>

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
                    <?= htmlspecialchars(session('success'), ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <?php if (session('error')): ?>
                <div class="no-print mb-4 p-3.5 rounded-lg bg-red-100 border border-red-400 text-red-800 text-[13px] font-semibold">
                    <?= htmlspecialchars(session('error'), ENT_QUOTES, 'UTF-8'); ?>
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
                                    <td class="py-4 px-5 font-medium whitespace-nowrap"><?= htmlspecialchars($invoice, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="py-4 px-5 whitespace-nowrap"><?= htmlspecialchars($waktu, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="py-4 px-5 font-medium whitespace-nowrap"><?= htmlspecialchars($pelanggan, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="py-4 px-5 whitespace-nowrap"><?= htmlspecialchars($metode, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="py-4 px-5 whitespace-nowrap"><?= htmlspecialchars($nominal, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="py-4 px-5 font-semibold whitespace-nowrap"><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <a href="<?= htmlspecialchars(route('transaksi.index'), ENT_QUOTES, 'UTF-8'); ?>?invoice=<?= urlencode($invoice); ?>"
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