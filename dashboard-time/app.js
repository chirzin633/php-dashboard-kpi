Chart.register(ChartDataLabels);

fetch('data_ontime.php')
    .then(res => res.json())
    .then(data => {
        const labels = data.map(d => d.karyawan);
        const ontime = data.map(d => d.jumlah_ontime);
        const late = data.map(d => d.jumlah_late);
        const persenOnTime = data.map(d => d.persentase_ontime);
        const persenLate = data.map(d => d.persentase_late);
        const barChart = document.getElementById('barChart');
        const config = {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Ontime',
                    data: ontime,
                    backgroundColor: '#4caf50'
                },
                {
                    label: 'Late',
                    data: late,
                    backgroundColor: '#f44336'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Task Ontime vs Late per Karyawan'
                    },
                    datalabels: {
                        display: true,
                        color: "white",
                        font: {
                            weight: "bold",
                            size: 12
                        },
                        anchor: "center",
                        align: "center",
                        formatter: function (value, context) {
                            const idx = context.dataIndex;
                            const persen = context.datasetIndex === 0
                                ? persenOnTime[idx] + '%'
                                : persenLate[idx] + '%';
                            return value + ' Task' + '\n(' + persen + ')';
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const idx = context.dataIndex;
                                const persen = context.datasetIndex === 0
                                    ? persenOnTime[idx]
                                    : persenLate[idx]
                                return `${context.dataset.label}: ${context.raw + ' Task'} (${persen}%)`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        title: {
                            display: true,
                            text: 'Jumlah Task'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Nama Karyawan'
                        }
                    }
                }
            }
        }

        new Chart(barChart, config);
    });
