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
                       class="flex items-center justify-center w-full py-2 mb-2 rounded-lg bg-[#F97316] hover:bg-[#EA580C] text-white font-semibold transition shadow-sm">
                        <span>Kasir</span>
                    </a>
                    <a href="<?= htmlspecialchars(route('transaksi.index'), ENT_QUOTES, 'UTF-8'); ?>"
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

        <!-- Main POS Body -->
        <main class="flex-1 px-7 py-6">
            <h2 class="text-[20px] font-bold text-[#F97316] tracking-tight mb-4">
                Point Of Sales (POS) Kasir
            </h2>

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

            <?php if (!empty($errors) && $errors->any()): ?>
                <div class="no-print mb-4 p-3.5 rounded-lg bg-red-100 border border-red-400 text-red-800 text-[13px]">
                    <ul class="list-disc pl-5 space-y-1">
                        <?php foreach ($errors->all() as $err): ?>
                            <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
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
                                 data-name="<?= htmlspecialchars(strtolower($item['name'] . ' ' . $item['desc']), ENT_QUOTES, 'UTF-8'); ?>"
                                 data-category="<?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8'); ?>">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="text-[13px] font-semibold text-[#111827]">
                                            <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                        <div class="text-[10px] text-gray-500 mt-0.5">
                                            <?= htmlspecialchars($item['desc'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded bg-orange-100 text-[#EA580C] text-[10px] font-semibold shrink-0">
                                        <?= htmlspecialchars($item['type'], ENT_QUOTES, 'UTF-8'); ?>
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
                    <form action="<?= htmlspecialchars(route('transaksi.store'), ENT_QUOTES, 'UTF-8'); ?>"
                          method="POST"
                          id="pos-checkout-form"
                          class="bg-white border border-gray-300 rounded-lg p-4 space-y-3.5">
                        <input type="hidden" name="_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="invoice_number" value="<?= htmlspecialchars($nextInvoice, ENT_QUOTES, 'UTF-8'); ?>">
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
                                        <?= htmlspecialchars($cust['label'], ENT_QUOTES, 'UTF-8'); ?>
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