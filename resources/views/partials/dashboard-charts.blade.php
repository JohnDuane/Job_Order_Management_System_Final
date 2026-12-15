<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const activity = @js($activity);
        const statuses = @js($jobStatusData);
        const period = document.getElementById('activityPeriod');
        const series = @js(auth()->user()->isMechanic()) ? [
            ['completed', 'Completed', '#16a34a'],
            ['pending', 'Pending approval', '#ca8a04'],
            ['revision', 'Rejected / Needs revision', '#dc2626'],
        ] : [['total', 'Job orders', '#111827']];

        const selected = activity[period.value];
        const chart = new Chart(document.getElementById('jobActivityChart'), {
            type: 'line',
            data: {
                labels: selected.labels,
                datasets: series.map(([key, label, color]) => ({
                    label,
                    data: selected[key],
                    borderColor: color,
                    backgroundColor: color,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    cubicInterpolationMode: 'monotone',
                })),
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: {
                        display: series.length > 1,
                        position: 'bottom',
                        labels: { usePointStyle: true, font: { size: 11 } },
                    },
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { precision: 0 }, suggestedMax: 1 },
                },
            },
        });

        period.addEventListener('change', () => {
            const values = activity[period.value];
            chart.data.labels = values.labels;
            series.forEach(([key], index) => {
                chart.data.datasets[index].data = values[key];
            });
            chart.update();
        });

        const colors = {
            pending_approval: '#fbbf24',
            approved: '#6366f1',
            assigned: '#8b5cf6',
            in_progress: '#3b82f6',
            completed: '#22c55e',
            needs_revision: '#f97316',
            rejected: '#ef4444',
        };
        const keys = Object.keys(statuses);
        new Chart(document.getElementById('jobStatusChart'), {
            type: 'doughnut',
            data: {
                labels: keys.map(key => key[0].toUpperCase() + key.slice(1).replaceAll('_', ' ')),
                datasets: [{
                    data: Object.values(statuses),
                    backgroundColor: keys.map(key => colors[key]),
                    borderWidth: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: @js(!auth()->user()->isAdmin()),
                        position: 'bottom',
                        labels: { usePointStyle: true, font: { size: 11 } },
                    },
                },
            },
        });
    });
</script>
