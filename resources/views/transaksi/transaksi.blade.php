@extends('layouts.app')

@section('title', 'Transaksi - WillGarage')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/transaksi.css') }}">
@endpush

@section('content')
    @php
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
    @endphp

    <div class="wg-main-content">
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
                        @foreach ($rows as $row)
                            @php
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

                                $modalPayload = [
                                    'invoice'   => $invoice,
                                    'waktu'     => $waktu,
                                    'pelanggan' => $pelanggan,
                                    'metode'    => $metode,
                                    'spk'       => $spkDisplay,
                                    'plat'      => $plat,
                                    'mobil'     => $mobil,
                                    'mekanik'   => $mekanik,
                                    'total'     => 'Rp ' . $nominal,
                                    'status'    => $status,
                                ];
                            @endphp
                            <tr class="wg-table-row">
                                <td class="py-3 px-4 fw-medium text-nowrap">{{ $invoice }}</td>
                                <td class="py-3 px-4 text-nowrap">{{ $waktu }}</td>
                                <td class="py-3 px-4 fw-medium text-nowrap">{{ $pelanggan }}</td>
                                <td class="py-3 px-4 text-nowrap">{{ $metode }}</td>
                                <td class="py-3 px-4 text-nowrap">Rp {{ $nominal }}</td>
                                <td class="py-3 px-4 fw-semibold text-nowrap">{{ $status }}</td>
                                <td class="py-3 px-4 text-end text-nowrap">
                                    <button type="button"
                                            onclick='openInvoiceModal(@json($modalPayload))'
                                            class="btn wg-preview-btn">
                                        Preview Invoice
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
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
@endsection

@push('scripts')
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
@endpush
