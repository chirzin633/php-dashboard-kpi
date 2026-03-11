Chart.register(ChartDataLabels);

fetch('data_kpi.php')
    .then(res => res.json())
    .then(data => {
        const labels = data.map(d => d.karyawan);
        const skorKpi = data.map(d => parseFloat(d.skor_kpi));
        const totalBobotSales = data.map(d => parseFloat(d.total_bobot_sales));
        const totalBobotReport = data.map(d => parseFloat(d.total_bobot_report));
        const kpiChart = document.getElementById('kpiChart');
        const config = {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Skor KPI Akhir',
                        data: skorKpi,
                        backgroundColor: '#2196f3'
                    },
                    {
                        label: 'Total Bobot Sales',
                        data: totalBobotSales,
                        backgroundColor: '#4caf50'
                    },
                    {
                        label: 'Total Bobot Report',
                        data: totalBobotReport,
                        backgroundColor: '#ff9800'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Skor KPI Marketing per Karyawan',
                        font: {
                            size: 15,
                        }
                    },
                    datalabels: {
                        display: true,
                        color: 'white',
                        font: {
                            weight: 'bold',
                            size: 11
                        },
                        anchor: 'center',
                        align: 'center',
                        formatter: function (value) {
                            return Math.round(value) + '%';
                        },
                        padding: 3,
                        backgroundColor: 'rgba(0, 0, 0, 0.6)',
                        borderRadius: 4
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Skor KPI (%)',
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Nama Karyawan'
                        },
                    }
                }
            }
        }

        new Chart(kpiChart, config);
    });