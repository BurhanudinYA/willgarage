document.addEventListener('DOMContentLoaded', function () {
    const configEl = document.getElementById('sparepartsPageConfig');
    if (!configEl) return;

    const canManageStock = configEl.dataset.canManageStock === '1';
    const csrfToken = configEl.dataset.csrfToken || '';
    const apiUrl = configEl.dataset.apiUrl || '/api/spareparts';
    const restockUrlTemplate = configEl.dataset.restockUrlTemplate || '';
    const destroyUrlTemplate = configEl.dataset.destroyUrlTemplate || '';

    const tableBody = document.getElementById('sparepartTableBody');
    const searchInput = document.getElementById('sparepartSearchInput');
    const restockForm = document.getElementById('restockForm');

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.js-restock-btn');
        if (!btn) return;

        if (restockForm) {
            restockForm.action = btn.dataset.url || '';
        }
        const codeEl = document.getElementById('restockPartCode');
        const nameEl = document.getElementById('restockPartName');
        const stockEl = document.getElementById('restockCurrentStock');

        if (codeEl) codeEl.textContent = btn.dataset.code || '-';
        if (nameEl) nameEl.textContent = btn.dataset.name || '-';
        if (stockEl) stockEl.textContent = btn.dataset.stock || '0';
    });

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function formatRupiahDigits(value) {
        const digits = String(value || '').replace(/\D/g, '');
        if (!digits) return '';
        return Number(digits).toLocaleString('id-ID');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function renderRows(items) {
        if (!tableBody) return;
        const colspan = canManageStock ? 6 : 5;

        if (!items.length) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="${colspan}" class="text-center text-muted py-4">
                        Sparepart tidak ditemukan.
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = items.map(function (item) {
            const restockUrl = restockUrlTemplate.replace('__ID__', item.sparepart_id);
            const destroyUrl = destroyUrlTemplate.replace('__ID__', item.sparepart_id);

            const stockHtml = item.is_low_stock
                ? `<span class="wg-sp-stock-low" title="Stok menipis, segera restock">
                        <span>${item.stock}</span>
                        <span class="wg-sp-stock-alert-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
                            </svg>
                        </span>
                   </span>`
                : `<span>${item.stock}</span>`;

            const actionHtml = canManageStock
                ? `<td>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button"
                                    class="wg-sp-restock-btn js-restock-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#restockSparepartModal"
                                    data-url="${restockUrl}"
                                    data-code="${escapeHtml(item.part_code)}"
                                    data-name="${escapeHtml(item.part_name)}"
                                    data-stock="${item.stock}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                                <span>Restock</span>
                            </button>
                            <form action="${destroyUrl}"
                                  method="POST">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="wg-sp-delete-btn" title="Hapus Sparepart">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                   </td>`
                : '';

            return `
                <tr>
                    <td>${escapeHtml(item.part_code)}</td>
                    <td>${escapeHtml(item.part_name)}</td>
                    <td>${escapeHtml(item.category_label)}</td>
                    <td>${formatRupiah(item.selling_price)}</td>
                    <td>${stockHtml}</td>
                    ${actionHtml}
                </tr>
            `;
        }).join('');
    }

    let debounceTimer = null;

    function fetchSpareparts(keyword = '') {
        const url = keyword
            ? `${apiUrl}?search=${encodeURIComponent(keyword)}`
            : apiUrl;

        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(res => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(json => {
                const items = Array.isArray(json.data) ? json.data : [];
                renderRows(items);
            })
            .catch(err => {
                console.error('Gagal mengambil data API spareparts:', err);
            });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const keyword = this.value.trim();
            debounceTimer = setTimeout(() => fetchSpareparts(keyword), 250);
        });
    }

    const categorySelect = document.getElementById('part_category');
    const partCodeInput = document.getElementById('part_code');

    if (categorySelect && partCodeInput) {
        categorySelect.addEventListener('change', function () {
            const prefix = `SP-${this.value}-`;
            const currentVal = partCodeInput.value.trim().toUpperCase();
            const match = currentVal.match(/^(?:SP-[A-Z]+-)?(.*)$/);
            const suffix = match ? match[1] : '';

            partCodeInput.value = prefix + suffix;
            partCodeInput.focus();
        });
    }

    const rupiahInputs = document.querySelectorAll('.js-rupiah-input');
    rupiahInputs.forEach(function (input) {
        if (input.value) {
            input.value = formatRupiahDigits(input.value);
        }

        input.addEventListener('beforeinput', function (e) {
            if (e.data && /\D/.test(e.data)) {
                e.preventDefault();
            }
        });

        input.addEventListener('input', function () {
            this.value = formatRupiahDigits(this.value);
        });

        const form = input.closest('form');
        if (form && !form.dataset.rupiahBound) {
            form.dataset.rupiahBound = '1';
            form.addEventListener('submit', function () {
                form.querySelectorAll('.js-rupiah-input').forEach(function (el) {
                    el.value = String(el.value || '').replace(/\D/g, '');
                });
            });
        }
    });

    const stockInput = document.getElementById('stock');
    if (stockInput) {
        stockInput.addEventListener('focus', function () {
            if (this.value === '0') {
                this.select();
            }
        });

        stockInput.addEventListener('input', function () {
            if (this.value.length > 1 && /^0\d+/.test(this.value)) {
                this.value = String(Number(this.value));
            }
        });

        stockInput.addEventListener('blur', function () {
            if (this.value === '') {
                this.value = '0';
            }
        });
    }
});
