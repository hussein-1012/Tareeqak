import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', () => {
    const isDark = () => document.documentElement.classList.contains('dark');
    const textColor = () => (isDark() ? '#94a3b8' : '#475569');
    const gridColor = () => (isDark() ? 'rgba(255, 255, 255, 0.06)' : 'rgba(15, 23, 42, 0.08)');

    const canvases = document.querySelectorAll('canvas[data-chart]');
    canvases.forEach((canvas) => {
        const type = canvas.dataset.chart || 'bar';
        const labels = JSON.parse(canvas.dataset.labels || '[]');
        const values = JSON.parse(canvas.dataset.values || '[]');
        const label = canvas.dataset.label || 'Count';

        const palette = [
            '#7c3aed',
            '#3b82f6',
            '#c026d3',
            '#10b981',
            '#f59e0b',
            '#ec4899',
        ];

        const ctx = canvas.getContext('2d');
        const dataset =
            type === 'doughnut'
                ? {
                      label,
                      data: values,
                      backgroundColor: palette,
                      borderWidth: 0,
                  }
                : type === 'line'
                  ? {
                        label,
                        data: values,
                        borderColor: '#7c3aed',
                        backgroundColor: 'rgba(124, 58, 237, 0.18)',
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#3b82f6',
                    }
                  : {
                        label,
                        data: values,
                        backgroundColor: 'rgba(124, 58, 237, 0.75)',
                        borderRadius: 8,
                    };

        new Chart(ctx, {
            type,
            data: { labels, datasets: [dataset] },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: type === 'doughnut',
                        labels: { color: textColor() },
                    },
                },
                scales:
                    type === 'doughnut'
                        ? {}
                        : {
                              x: {
                                  ticks: { color: textColor() },
                                  grid: { color: gridColor() },
                              },
                              y: {
                                  beginAtZero: true,
                                  ticks: { color: textColor(), precision: 0 },
                                  grid: { color: gridColor() },
                              },
                          },
            },
        });
    });
});
