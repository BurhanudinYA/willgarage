@extends('layouts.app')

@section('title', 'Katalog & Stok Sparepart - WillGarage')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/spareparts.css') }}">
@endpush

@section('content')
    @php
        $canManageStock = in_array($activeRole, ['admin', 'service_advisor'], true);
    @endphp

    <div id="uiPreviewToast" class="alert alert-info alert-dismissible fade show d-none mb-3" role="alert">
        <span id="uiPreviewToastText">Simulasi UI berhasil.</span>
        <button type="button" class="btn-close" aria-label="Tutup" onclick="this.parentElement.classList.add('d-none')"></button>
    </div>

    <div class="wg-sp-header">
        <h1 class="wg-sp-title">Katalog &amp; Stok Sparepart</h1>

        @if ($canManageStock)
            <button type="button"
                    class="wg-sp-add-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#addSparepartModal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                <span>Tambah Item Sparepart</span>
            </button>
        @endif
    </div>

    <div class="wg-sp-card">
        <div class="table-responsive">
            <table class="wg-sp-table">
                <thead>
                    <tr>
                        <th>Kode Sparepart</th>
                        <th>Nama Sparepart</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Sisa Stok</th>
                        @if ($canManageStock)
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($spareparts as $item)
                        <tr>
                            <td>{{ $item->part_code }}</td>
                            <td>{{ $item->part_name }}</td>
                            <td>{{ $item->category_label }}</td>
                            <td>Rp {{ number_format((float) $item->selling_price, 0, ',', '.') }}</td>
                            <td>
                                @if ($item->is_low_stock)
                                    <span class="wg-sp-stock-low" title="Stok menipis, segera restock">
                                        <span>{{ $item->stock }}</span>
                                        <span class="wg-sp-stock-alert-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                                <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                                            </svg>
                                        </span>
                                    </span>
                                @else
                                    <span>{{ $item->stock }}</span>
                                @endif
                            </td>
                            @if ($canManageStock)
                                <td>
                                    <button type="button"
                                            class="wg-sp-restock-btn js-restock-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#restockSparepartModal"
                                            data-code="{{ $item->part_code }}"
                                            data-name="{{ $item->part_name }}"
                                            data-stock="{{ $item->stock }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                        </svg>
                                        <span>Restock</span>
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($canManageStock)
        {{-- Modal Tambah Item Sparepart (Preview UI) --}}
        <div class="modal fade wg-sp-modal" id="addSparepartModal" tabindex="-1" aria-labelledby="addSparepartModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addSparepartModalLabel">Tambah Item Sparepart</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form id="addSparepartPreviewForm">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="part_code" class="form-label fw-semibold">Kode Sparepart</label>
                                <input type="text" class="form-control" id="part_code" placeholder="Contoh: OIL-MTL-1L" required>
                            </div>
                            <div class="mb-3">
                                <label for="part_name" class="form-label fw-semibold">Nama Sparepart</label>
                                <input type="text" class="form-control" id="part_name" placeholder="Contoh: Oli Motul 7100 Syn 1L" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="purchase_price" class="form-label fw-semibold">Harga Beli (Rp)</label>
                                    <input type="number" class="form-control" id="purchase_price" placeholder="200000" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="selling_price" class="form-label fw-semibold">Harga Jual (Rp)</label>
                                    <input type="number" class="form-control" id="selling_price" placeholder="250000" required>
                                </div>
                            </div>
                            <div class="mb-1">
                                <label for="stock" class="form-label fw-semibold">Stok Awal</label>
                                <input type="number" class="form-control" id="stock" value="0" min="0" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="wg-sp-submit-btn">Simpan Sparepart</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal Restock Sparepart (Preview UI) --}}
        <div class="modal fade wg-sp-modal" id="restockSparepartModal" tabindex="-1" aria-labelledby="restockSparepartModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="restockSparepartModalLabel">Restock Sparepart</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form id="restockPreviewForm">
                        <div class="modal-body">
                            <div class="p-3 rounded-3 bg-light mb-3">
                                <div class="small text-muted" id="restockPartCode">-</div>
                                <div class="fw-bold" id="restockPartName">-</div>
                                <div class="small mt-1">Stok saat ini: <strong id="restockCurrentStock">0</strong> unit</div>
                            </div>
                            <div class="mb-3">
                                <label for="restock_quantity" class="form-label fw-semibold">Jumlah Tambah Stok</label>
                                <input type="number" class="form-control" id="restock_quantity" min="1" placeholder="Masukkan jumlah stok masuk" required>
                            </div>
                            <div class="mb-1">
                                <label for="restock_description" class="form-label fw-semibold">Keterangan (Opsional)</label>
                                <input type="text" class="form-control" id="restock_description" placeholder="Contoh: Restock dari supplier utama">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="wg-sp-submit-btn">Tambah Stok</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toast = document.getElementById('uiPreviewToast');
            const toastText = document.getElementById('uiPreviewToastText');

            function showPreviewToast(message) {
                if (!toast || !toastText) return;
                toastText.textContent = message;
                toast.classList.remove('d-none');
            }

            document.querySelectorAll('.js-restock-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('restockPartCode').textContent = this.dataset.code || '-';
                    document.getElementById('restockPartName').textContent = this.dataset.name || '-';
                    document.getElementById('restockCurrentStock').textContent = this.dataset.stock || '0';
                });
            });

            const addForm = document.getElementById('addSparepartPreviewForm');
            if (addForm) {
                addForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const modalEl = document.getElementById('addSparepartModal');
                    bootstrap.Modal.getInstance(modalEl)?.hide();
                    showPreviewToast('Preview UI: Form Tambah Sparepart berhasil disimulasikan.');
                    addForm.reset();
                });
            }

            const restockForm = document.getElementById('restockPreviewForm');
            if (restockForm) {
                restockForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const modalEl = document.getElementById('restockSparepartModal');
                    bootstrap.Modal.getInstance(modalEl)?.hide();
                    showPreviewToast('Preview UI: Form Restock Sparepart berhasil disimulasikan.');
                    restockForm.reset();
                });
            }
        });
    </script>
@endpush
