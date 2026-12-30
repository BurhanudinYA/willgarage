@extends('layouts.app')

@section('title', 'Katalog & Stok Sparepart - WillGarage')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/spareparts.css') }}">
@endpush

@section('content')
    @php
        $canManageStock = in_array($activeRole, ['admin', 'service_advisor'], true);
    @endphp

    <div id="sparepartsPageConfig"
        data-can-manage-stock="{{ $canManageStock ? '1' : '0' }}"
        data-csrf-token="{{ csrf_token() }}"
        data-api-url="{{ url('/api/spareparts') }}"
        data-restock-url-template="{{ route('spareparts.restock', '__ID__') }}"
        data-destroy-url-template="{{ route('spareparts.destroy', '__ID__') }}"
        hidden></div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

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
        <div class="px-4 pt-3 pb-3 border-bottom">
            <div class="position-relative" style="max-width: 340px;">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="16" height="16"
                     fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24"
                     class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"
                     style="pointer-events: none;">
                    <circle cx="11" cy="11" r="8"/>
                    <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                </svg>
                <input type="text"
                       id="sparepartSearchInput"
                       class="form-control ps-5 rounded-3"
                       placeholder="Cari kode atau nama sparepart..."
                       autocomplete="off">
            </div>
        </div>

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
                <tbody id="sparepartTableBody">
                    @forelse ($spareparts as $item)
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
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button"
                                                class="wg-sp-restock-btn js-restock-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#restockSparepartModal"
                                                data-url="{{ route('spareparts.restock', $item->sparepart_id) }}"
                                                data-code="{{ $item->part_code }}"
                                                data-name="{{ $item->part_name }}"
                                                data-stock="{{ $item->stock }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                            </svg>
                                            <span>Restock</span>
                                        </button>

                                        <form action="{{ route('spareparts.destroy', $item->sparepart_id) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="wg-sp-delete-btn" title="Hapus Sparepart">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $canManageStock ? 6 : 5 }}" class="text-center text-muted py-4">
                                Belum ada data sparepart.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($canManageStock)
        {{-- Modal Tambah Item Sparepart --}}
        <div class="modal fade wg-sp-modal" id="addSparepartModal" tabindex="-1" aria-labelledby="addSparepartModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addSparepartModalLabel">Tambah Item Sparepart</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form method="POST" action="{{ route('spareparts.store') }}">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="part_category" class="form-label fw-semibold">Kategori</label>
                                <select class="form-select" id="part_category" required>
                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                    @foreach (\App\Models\Sparepart::CATEGORIES as $code => $label)
                                        <option value="{{ $code }}">{{ $label }} (SP-{{ $code }}-)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="part_code" class="form-label fw-semibold">Kode Sparepart</label>
                                <input type="text" class="form-control" id="part_code" name="part_code" value="{{ old('part_code') }}" placeholder="Contoh: SP-OIL-003" required>
                            </div>
                            <div class="mb-3">
                                <label for="part_name" class="form-label fw-semibold">Nama Sparepart</label>
                                <input type="text" class="form-control" id="part_name" name="part_name" value="{{ old('part_name') }}" placeholder="Contoh: Oli Motul 7100 Syn 1L" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="purchase_price" class="form-label fw-semibold">Harga Beli (Rp)</label>
                                    <input type="text" inputmode="numeric" class="form-control js-rupiah-input" id="purchase_price" name="purchase_price" value="{{ old('purchase_price') ? number_format((float) old('purchase_price'), 0, ',', '.') : '' }}" placeholder="200.000" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="selling_price" class="form-label fw-semibold">Harga Jual (Rp)</label>
                                    <input type="text" inputmode="numeric" class="form-control js-rupiah-input" id="selling_price" name="selling_price" value="{{ old('selling_price') ? number_format((float) old('selling_price'), 0, ',', '.') : '' }}" placeholder="250.000" required>
                                </div>
                            </div>
                            <div class="mb-1">
                                <label for="stock" class="form-label fw-semibold">Stok Awal</label>
                                <input type="number" class="form-control js-stock-input" id="stock" name="stock" value="{{ old('stock', 0) }}" min="0" step="1" required>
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

        <div class="modal fade wg-sp-modal" id="restockSparepartModal" tabindex="-1" aria-labelledby="restockSparepartModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="restockSparepartModalLabel">Restock Sparepart</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form id="restockForm" method="POST" action="">
                        @csrf
                        <div class="modal-body">
                            <div class="p-3 rounded-3 bg-light mb-3">
                                <div class="small text-muted" id="restockPartCode">-</div>
                                <div class="fw-bold" id="restockPartName">-</div>
                                <div class="small mt-1">Stok saat ini: <strong id="restockCurrentStock">0</strong> unit</div>
                            </div>
                            <div class="mb-3">
                                <label for="restock_quantity" class="form-label fw-semibold">Jumlah Tambah Stok</label>
                                <input type="number" class="form-control" id="restock_quantity" name="quantity" min="1" placeholder="Masukkan jumlah stok masuk" required>
                            </div>
                            <div class="mb-1">
                                <label for="restock_description" class="form-label fw-semibold">Keterangan (Opsional)</label>
                                <input type="text" class="form-control" id="restock_description" name="description" placeholder="Contoh: Restock dari supplier utama">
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
    <script src="{{ asset('js/spareparts.js') }}"></script>
@endpush
