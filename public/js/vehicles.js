vehicles.js
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('vehicleSearchInput');
    const filterBtn = document.getElementById('vehicleFilterBtn');
    const filterLabel = document.getElementById('vehicleFilterLabel');
    const typeSelect = document.getElementById('vehicleTypeSelect');
    const tbody = document.getElementById('vehiclesTableBody');
    if (!tbody) return;

    const dataRows = Array.from(tbody.querySelectorAll('tr[data-type]'));
    const filterCycle = ['all', 'mobil', 'motor'];
    const filterText = {
        all: 'Filter',
        mobil: 'Filter: Mobil',
        motor: 'Filter: Motor'
    };
    let currentFilterIndex = 0;

    function applyFilter() {
        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const activeType = filterCycle[currentFilterIndex];
        let visibleCount = 0;

        dataRows.forEach((row) => {
            const rowText = row.textContent.toLowerCase();
            const rowType = row.getAttribute('data-type') || '';
            const matchText = !keyword || rowText.includes(keyword);
            const matchType = activeType === 'all' || rowType === activeType;
            const show = matchText && matchType;
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        const existingEmpty = tbody.querySelector('tr.js-empty-filter');
        if (existingEmpty) existingEmpty.remove();

        if (dataRows.length > 0 && visibleCount === 0) {
            const emptyTr = document.createElement('tr');
            emptyTr.className = 'js-empty-filter';
            emptyTr.innerHTML = '<td colspan="7" class="wg-empty-row">Data kendaraan tidak ditemukan.</td>';
            tbody.appendChild(emptyTr);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', function () {
            if (this.form) this.form.submit();
        });
    }

    if (filterBtn && filterLabel) {
        filterBtn.addEventListener('click', function () {
            currentFilterIndex = (currentFilterIndex + 1) % filterCycle.length;
            const nextType = filterCycle[currentFilterIndex];
            filterLabel.textContent = filterText[nextType];
            if (typeSelect) {
                typeSelect.value = nextType === 'all' ? '' : (nextType === 'mobil' ? 'Mobil' : 'Motor');
            }
            applyFilter();
        });
    }
});