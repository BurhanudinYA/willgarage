@extends('layouts.app')

@section('title', 'Riwayat Service - WillGarage')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/riwayat-servis.css') }}">
@endpush

@section('content')
    @php
        $riwayatUrl = \Illuminate\Support\Facades\Route::has('riwayat-servis.index')
            ? route('riwayat-servis.index')
            : url('/riwayat-servis');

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
    @endphp

    <div class="wg-riwayat-main">
        <h2 class="wg-riwayat-title">Riwayat Service</h2>

        <div class="no-print d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <form id="filterForm"
                  method="GET"
                  action="{{ $riwayatUrl }}"
                  class="d-flex flex-wrap align-items-center gap-2">
                <input type="text"
                       name="search"
                       value="{{ $filters['search'] ?? '' }}"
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
                            @foreach ($statusOptions as $opt)
                                <option value="{{ $opt }}" {{ (($filters['status'] ?? 'SEMUA') === $opt) ? 'selected' : '' }}>
                                    {{ $opt }}
                                </option>
                            @endforeach
                        </select>
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <button type="submit" class="wg-btn-apply">Terapkan</button>
                            <a href="{{ $riwayatUrl }}" class="small text-secondary text-decoration-none">Reset</a>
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

        @if (session('success'))
            <div class="no-print alert alert-success fw-semibold small" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="no-print alert alert-danger fw-semibold small" role="alert">
                {{ session('error') }}
            </div>
        @endif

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
                        @if ($rows->isNotEmpty())
                            @foreach ($rows as $row)
                                @php
                                    $spk = $row->no_spk ?? '-';
                                    $waktu = trim((string) ($row->time_label ?? (isset($row->created_at) ? \Carbon\Carbon::parse($row->created_at)->format('d - H.i') : '')));
                                    $spkDisplay = $waktu !== '' ? ($spk . ' / ' . $waktu) : $spk;
                                    $plat = $row->plat ?? '-';
                                    $mobil = $row->mobil ?? '-';
                                    $mekanik = $row->mekanik ?? '-';
                                    $nominal = $row->total_label ?? number_format((float) ($row->total_amount ?? 0), 0, ',', '.');
                                    $status = $row->status ?? 'Lunas (Transfer)';

                                    $payload = [
                                        'spk'      => $spkDisplay,
                                        'plat'     => $plat,
                                        'mobil'    => $mobil,
                                        'mekanik'  => $mekanik,
                                        'total'    => 'Rp ' . $nominal,
                                        'status'   => $status,
                                    ];
                                @endphp
                                <tr>
                                    <td>{{ $spkDisplay }}</td>
                                    <td>{{ $plat }}</td>
                                    <td>{{ $mobil }}</td>
                                    <td>{{ $mekanik }}</td>
                                    <td>Rp {{ $nominal }}</td>
                                    <td>{{ $status }}</td>
                                    <td>
                                        <button type="button"
                                                onclick='openInvoiceModal(@json($payload))'
                                                class="wg-btn-preview">
                                            Preview Invoice
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="py-5 text-center text-secondary">
                                    Data riwayat service tidak ditemukan.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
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
@endsection

@push('scripts')
    <script>
        const filterToggleBtn = document.getElementById('filterToggleBtn');
        const filterPopover = document.getElementById('filterPopover');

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

        function openInvoiceModal(data) {
            document.getElementById('invSpk').textContent = data.spk || '-';
            document.getElementById('invPlat').textContent = data.plat || '-';
            document.getElementById('invMobil').textContent = data.mobil || '-';
            document.getElementById('invMekanik').textContent = data.mekanik || '-';
            document.getElementById('invTotal').textContent = data.total || '-';
            document.getElementById('invStatus').textContent = data.status || '-';

            const modalEl = document.getElementById('invoiceModal');
            if (modalEl && window.bootstrap) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }
        }
    </script>
@endpush