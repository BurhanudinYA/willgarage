document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('wgRevenueChart');
    if (!canvas || typeof Chart === 'undefined') return;

    let rawBars = [];
    try {
        rawBars = JSON.parse(canvas.dataset.chartBars || '[]');
    } catch (e) {
        console.error('Gagal parse data grafik:', e);
        return;
    }

    const labels = rawBars.map(item => item.day);
    const amounts = rawBars.map(item => item.amount);
    const values = rawBars.map(item => {
        if (typeof item.value === 'number') return item.value;
        const numeric = String(item.amount || '0').replace(/[^0-9]/g, '');
        return parseInt(numeric, 10) || 0;
    });

    const ctx = canvas.getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 190);
    gradient.addColorStop(0, 'rgba(249, 115, 22, 0.28)');
    gradient.addColorStop(1, 'rgba(249, 115, 22, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan',
                data: values,
                borderColor: '#F97316',
                backgroundColor: gradient,
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#FFFFFF',
                pointBorderColor: '#F97316',
                pointBorderWidth: 2.5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0B1B32',
                    titleColor: '#FFFFFF',
                    bodyColor: '#FFFFFF',
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function (context) {
                            return amounts[context.dataIndex] || ('Rp ' + context.parsed.y.toLocaleString('id-ID'));
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: {
                        color: '#4B5563',
                        font: { size: 12, weight: '500' }
                    }
                },
                y: {
                    beginAtZero: true,
                    suggestedMax: Math.max(...values) > 0 ? undefined : 1000000,
                    border: { display: false, dash: [4, 4] },
                    grid: {
                        color: '#F1F5F9'
                    },
                    ticks: {
                        color: '#9CA3AF',
                        font: { size: 11 },
                        maxTicksLimit: 5,
                        callback: function (val) {
                            if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + 'jt';
                            if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + 'rb';
                            return 'Rp ' + val;
                        }
                    }
                }
            }
        }
    });
});
