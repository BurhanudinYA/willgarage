@extends('layouts.app')

@section('title', 'Kasir - WillGarage')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kasir.css') }}">
@endpush

@section('content')
    @php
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

        $defaultCart = $defaultCart ?? [];
        $nextInvoice = $nextInvoice ?? ('TRX-' . date('Ymd') . '-001');

        $checkoutAction = Route::has('transaksi.store')
            ? route('transaksi.store')
            : (Route::has('transactions.store') ? route('transactions.store') : '#');
    @endphp

    <div class="wg-main-content">
        <h2 class="wg-page-title mb-3 no-print">
            Point Of Sales (POS) Kasir
        </h2>

        @if (session('success'))
            <div class="alert alert-success wg-alert no-print" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger wg-alert no-print" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (!empty($errors) && $errors->any())
            <div class="alert alert-danger wg-alert no-print" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4 align-items-start">
            <!-- Kolom Kiri: Search, Filter & Katalog Item -->
            <div class="col-12 col-xl-8 no-print">
                <!-- Search & Filter Bar -->
                <div class="wg-card mb-3 p-2">
                    <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                        <div class="flex-grow-1 wg-search-box">
                            <input type="text"
                                   id="search-item"
                                   oninput="filterCatalog()"
                                   placeholder="Cari layanan atau sparepart"
                                   class="wg-search-input">
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <button type="button"
                                    id="btn-filter-all"
                                    onclick="setCategory('all')"
                                    class="btn wg-filter-btn is-active">
                                Semua item
                            </button>
                            <button type="button"
                                    id="btn-filter-paket"
                                    onclick="setCategory('paket_servis')"
                                    class="btn wg-filter-btn">
                                Paket servis
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Grid Kartu Layanan & Sparepart -->
                <div id="catalog-grid" class="row g-3">
                    @foreach ($catalogItems as $item)
                        <div class="col-12 col-md-6 catalog-card-col"
                             data-name="{{ strtolower($item['name'] . ' ' . $item['desc']) }}"
                             data-category="{{ $item['category'] }}">
                            <div class="wg-card wg-catalog-card h-100 d-flex flex-column justify-content-between">
                                <div class="d-flex align-items-start justify-content-between gap-2">
                                    <div>
                                        <div class="wg-item-title">{{ $item['name'] }}</div>
                                        <div class="wg-item-desc">{{ $item['desc'] }}</div>
                                    </div>
                                    <span class="wg-item-badge flex-shrink-0">{{ $item['type'] }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between pt-4">
                                    <span class="wg-item-price">
                                        Rp {{ number_format((float) $item['price'], 0, ',', '.') }}
                                    </span>
                                    <button type="button"
                                            onclick='addToCart(@json($item))'
                                            title="Tambah ke keranjang"
                                            class="btn wg-add-btn">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Kolom Kanan: Keranjang Belanja & Pembayaran -->
            <div class="col-12 col-xl-4">
                <div id="wgStrukPrintArea">
                    <form action="{{ $checkoutAction }}"
                          method="POST"
                          id="pos-checkout-form"
                          class="wg-card">
                        @csrf
                        <input type="hidden" name="invoice_number" value="{{ $nextInvoice }}">
                        <input type="hidden" name="appointment_id" id="form-appointment-id" value="{{ $customers[0]['id'] ?? 1 }}">
                        <input type="hidden" name="total_amount" id="form-total-amount" value="0">
                        <input type="hidden" name="tax" id="form-tax" value="0">
                        <input type="hidden" name="payment_method" id="form-payment-method" value="Cash">
                        <input type="hidden" name="paid_amount" id="form-paid-amount" value="0">

                        <!-- Header Keranjang -->
                        <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom">
                            <div>
                                <h3 class="wg-cart-title mb-0">Keranjang Belanja</h3>
                                <div class="wg-cart-invoice">{{ $nextInvoice }}</div>
                            </div>
                            <button type="button"
                                    onclick="resetCart()"
                                    class="btn btn-link p-0 text-decoration-none wg-reset-btn no-print">
                                Reset
                            </button>
                        </div>

                        <!-- Pilih Pelanggan / Mobil -->
                        <div class="mb-3">
                            <label for="customer-select" class="wg-select-label mb-1">
                                PILIH PELANGGAN / MOBIL
                            </label>
                            <select id="customer-select"
                                    onchange="document.getElementById('form-appointment-id').value = this.value;"
                                    class="form-select wg-customer-select">
                                @foreach ($customers as $cust)
                                    <option value="{{ (int) $cust['id'] }}">
                                        {{ $cust['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Daftar Item Keranjang -->
                        <div id="cart-items-list" class="d-flex flex-column gap-2 py-2 mb-3 border-bottom wg-cart-list"></div>

                        <!-- Ringkasan Harga -->
                        <div class="d-flex flex-column gap-1 mb-3 wg-summary-box">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted fw-medium">Subtotal</span>
                                <span id="summary-subtotal" class="fw-bold">Rp 0</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted fw-medium">Pajak PPN (11%)</span>
                                <span id="summary-tax" class="fw-semibold text-secondary">Rp 0</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-2 mt-1 border-top wg-grand-total-row">
                                <span class="fw-bold">Total Bayar</span>
                                <span id="summary-grand-total" class="fw-bold text-wg-orange">Rp 0</span>
                            </div>
                        </div>

                        <!-- Metode Pembayaran -->
                        <div class="row g-2 mb-3 no-print">
                            <div class="col-4">
                                <button type="button"
                                        id="pay-btn-Cash"
                                        onclick="selectPayment('Cash')"
                                        class="btn w-100 pay-method-btn is-active">
                                    Cash
                                </button>
                            </div>
                            <div class="col-4">
                                <button type="button"
                                        id="pay-btn-QRIS"
                                        onclick="selectPayment('QRIS')"
                                        class="btn w-100 pay-method-btn">
                                    QRIS
                                </button>
                            </div>
                            <div class="col-4">
                                <button type="button"
                                        id="pay-btn-Transfer"
                                        onclick="selectPayment('Transfer')"
                                        class="btn w-100 pay-method-btn">
                                    Transfer
                                </button>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit"
                                class="btn btn-wg-orange w-100 py-2 wg-submit-btn no-print">
                            Bayar &amp; Cetak Struk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const TAX_RATE = 0.11;
        let activeCategory = 'all';
        let cart = @json($defaultCart);

        function formatRupiah(num) {
            return 'Rp ' + Math.round(Number(num) || 0).toLocaleString('id-ID');
        }

        function setCategory(category) {
            activeCategory = category;
            const btnAll = document.getElementById('btn-filter-all');
            const btnPaket = document.getElementById('btn-filter-paket');

            btnAll.classList.toggle('is-active', category === 'all');
            btnPaket.classList.toggle('is-active', category !== 'all');

            filterCatalog();
        }

        function filterCatalog() {
            const keyword = (document.getElementById('search-item').value || '').toLowerCase().trim();
            document.querySelectorAll('.catalog-card-col').forEach(col => {
                const name = col.getAttribute('data-name') || '';
                const category = col.getAttribute('data-category') || '';
                const matchCategory = (activeCategory === 'all') || (category === activeCategory);
                const matchKeyword = !keyword || name.includes(keyword);
                col.style.display = (matchCategory && matchKeyword) ? '' : 'none';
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
                btn.classList.remove('is-active');
            });
            const activeBtn = document.getElementById('pay-btn-' + method);
            if (activeBtn) {
                activeBtn.classList.add('is-active');
            }
        }

        function renderCart() {
            const listEl = document.getElementById('cart-items-list');
            listEl.innerHTML = '';

            let subtotal = 0;

            if (!cart.length) {
                listEl.innerHTML = '<div class="wg-empty-cart py-2">Keranjang masih kosong. Klik tombol + pada item.</div>';
            } else {
                cart.forEach((item, idx) => {
                    const lineTotal = (Number(item.price) || 0) * (Number(item.qty) || 1);
                    subtotal += lineTotal;

                    const row = document.createElement('div');
                    row.className = 'd-flex align-items-start justify-content-between gap-2';
                    row.innerHTML = `
                        <div class="text-truncate">
                            <div class="wg-cart-item-name text-truncate">${item.name}</div>
                            <div class="d-flex align-items-center gap-1 wg-cart-item-meta mt-1">
                                <button type="button" onclick="changeQty(${idx}, -1)" class="btn btn-sm wg-qty-btn no-print">-</button>
                                <span>${item.qty}x ${formatRupiah(item.price).replace('Rp ', 'Rp')}</span>
                                <button type="button" onclick="changeQty(${idx}, 1)" class="btn btn-sm wg-qty-btn no-print">+</button>
                            </div>
                        </div>
                        <div class="wg-cart-item-total text-nowrap">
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

        document.getElementById('pos-checkout-form').addEventListener('submit', function () {
            renderCart();
            setTimeout(() => {
                window.print();
            }, 150);
        });

        renderCart();
    </script>
@endpush
