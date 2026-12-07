document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggle = document.getElementById('menuToggle');
    const closeMenu = () => { sidebar?.classList.remove('open'); backdrop?.classList.remove('show'); };
    toggle?.addEventListener('click', () => { sidebar?.classList.toggle('open'); backdrop?.classList.toggle('show'); });
    backdrop?.addEventListener('click', closeMenu);

    document.querySelectorAll('[data-chart]').forEach((canvas) => {
        if (!window.Chart) return;
        const labels = (canvas.dataset.labels || 'Jan,Feb,Mar,Apr,Mei,Jun,Jul').split(',');
        const values = (canvas.dataset.values || '12,18,15,24,20,29,25').split(',').map(Number);
        new Chart(canvas, {
            type: 'line',
            data: { labels, datasets: [{
                data: values, borderColor: '#064F3C', backgroundColor: 'rgba(160,203,188,.22)',
                fill: true, tension: .38, borderWidth: 2, pointRadius: 2,
                pointBackgroundColor: '#A3F06C', pointBorderColor: '#fff', pointBorderWidth: 1
            }]},
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#064F3C', padding: 10, displayColors: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#9AA59E', font: { size: 9 } }, border: { display: false } },
                    y: { grid: { color: '#F0F3F0', drawBorder: false }, ticks: { color: '#9AA59E', font: { size: 9 } }, border: { display: false } }
                }
            }
        });
    });
});
