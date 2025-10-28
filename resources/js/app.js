import './bootstrap';
import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', function () {
    let chartLabels = JSON.parse(document.getElementById('chartLabels').textContent);
    let chartCounts = JSON.parse(document.getElementById('chartCounts').textContent);

    let participationChartLabels = JSON.parse(document.getElementById('participationChartLabels').textContent);
    let maleData = JSON.parse(document.getElementById('maleData').textContent);
    let femaleData = JSON.parse(document.getElementById('femaleData').textContent);

    let doughnutLabels = JSON.parse(document.getElementById('doughnutLabels').textContent);
    let doughnutCounts = JSON.parse(document.getElementById('doughnutCounts').textContent);

    let demandChartCounts = JSON.parse(document.getElementById('demandChartCounts').textContent);

    // Bar chart for Events per Sport
    const ctx1 = document.getElementById('myChart').getContext('2d');
    const myChart = new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: '# of Events',
                data: chartCounts,
                backgroundColor: [
                    'rgba(70, 130, 180, 0.6)', 
                    'rgba(34, 139, 34, 0.6)', 
                    'rgba(255, 99, 132, 0.6)', 
                    'rgba(255, 165, 0, 0.6)', 
                    'rgba(75, 192, 192, 0.6)', 
                    'rgba(153, 102, 255, 0.6)', 
                    'rgba(0, 123, 255, 0.6)', 
                    'rgba(0, 255, 0, 0.6)', 
                    'rgba(255, 99, 71, 0.6)', 
                    'rgba(102, 205, 170, 0.6)', 
                    'rgba(60, 179, 113, 0.6)', 
                    'rgba(144, 238, 144, 0.6)'
                ],
                borderColor: [
                    'rgba(70, 130, 180, 1)', 
                    'rgba(34, 139, 34, 1)', 
                    'rgba(255, 99, 132, 1)', 
                    'rgba(255, 165, 0, 1)', 
                    'rgba(75, 192, 192, 1)', 
                    'rgba(153, 102, 255, 1)', 
                    'rgba(0, 123, 255, 1)', 
                    'rgba(0, 255, 0, 1)', 
                    'rgba(255, 99, 71, 1)', 
                    'rgba(102, 205, 170, 1)', 
                    'rgba(60, 179, 113, 1)', 
                    'rgba(144, 238, 144, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    const monthFilter = document.getElementById('monthFilter');
    const yearFilter = document.getElementById('yearFilter');

    monthFilter.addEventListener('change', updateChartData);
    yearFilter.addEventListener('change', updateChartData);

    function updateChartData() {
        const selectedMonth = monthFilter.value;
        const selectedYear = yearFilter.value;

        fetchChartData(selectedMonth, selectedYear);
    }

    async function fetchChartData(month, year) {
        try {
            const response = await fetch(`/dashboard/chart-data?month=${month}&year=${year}`);
            if (response.ok) {
                const data = await response.json();
                updateChart(data.labels, data.counts);
            } else {
                console.error('Failed to fetch chart data.');
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }

    function updateChart(labels, counts) {
        myChart.data.labels = labels;
        myChart.data.datasets[0].data = counts;
        myChart.update();
    }

    // Bar chart for Participation Data (Male and Female)
    const ctx2 = document.getElementById('participationChart').getContext('2d');
    const participationChart = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: participationChartLabels,
            datasets: [{
                label: 'Male',
                data: maleData,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            },
            {
                label: 'Female',
                data: femaleData,
                backgroundColor: 'rgba(255, 99, 132, 0.6)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    stacked: true  
                },
                y: {
                    beginAtZero: true,
                    stacked: true  
                }
            }
        }
    });
    

    // Doughnut chart for Age Group Data
    const ctx3 = document.getElementById('doughnutChart').getContext('2d');
    const doughnutChart = new Chart(ctx3, {
        type: 'doughnut',
        data: {
            labels: doughnutLabels,
            datasets: [{
                data: doughnutCounts,
                backgroundColor: [
                    'rgba(75, 192, 192, 0.6)', 
                    'rgba(153, 102, 255, 0.6)', 
                    'rgba(255, 159, 64, 0.6)', 
                    'rgba(255, 99, 132, 0.6)', 
                    'rgba(255, 205, 86, 0.6)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)', 
                    'rgba(153, 102, 255, 1)', 
                    'rgba(255, 159, 64, 1)', 
                    'rgba(255, 99, 132, 1)', 
                    'rgba(255, 205, 86, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true
        }
    });

    // Line chart for Supply vs Demand Data
    const ctx4 = document.getElementById('supplyVsDemandChart').getContext('2d');
    const supplyVsDemandChart = new Chart(ctx4, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Supply (Events)',
                data: chartCounts,
                fill: false,
                borderColor: 'rgba(75, 192, 192, 1)',
                tension: 0.1
            },
            {
                label: 'Demand (Enthusiasts)',
                data: demandChartCounts,
                fill: false,
                borderColor: 'rgba(153, 102, 255, 1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
