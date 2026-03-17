document.addEventListener('DOMContentLoaded', function() {
    // Fetch data from our PHP API
    fetch('actions/fetch_trends.php')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error("Data Error:", data.error);
                return;
            }

            const ctx = document.getElementById('burnoutChart').getContext('2d');
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Burnout Score (%)',
                        data: data.scores,
                        borderColor: '#4a90e2',
                        backgroundColor: 'rgba(74, 144, 226, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#4a90e2'
                    }]
                },
                options: {
                    responsive: true,
                    // --- NEW ANIMATION SETTINGS ---
                    animations: {
                        tension: {
                            duration: 2000,
                            easing: 'linear',
                            from: 1,
                            to: 0.4,
                            loop: true
                        }
                    },
                    animation: {
                        duration: 2500, // Time in ms for the initial draw
                        easing: 'easeInOutQuart' // Smooth start and stop
                    },
                    // ------------------------------
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            title: { display: true, text: 'Risk Level (%)' }
                        },
                        x: {
                            title: { display: true, text: 'Recent Days' }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });
});
