
// SIDEBAR
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("show");
}

// DARK MODE
function toggleTheme() {
    document.body.classList.toggle("dark");

    const icon = document.getElementById("themeIcon");

    icon.classList.toggle("fa-moon");
    icon.classList.toggle("fa-sun");
}

// SEARCH USERS
document.getElementById("search").addEventListener("input", function() {

    let value = this.value.toLowerCase();

    let rows = document.querySelectorAll("#usersTable tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();

        row.style.display = text.includes(value) ? "" : "none";
    });

});

// CHART
const ctx = document.getElementById("revenueChart");

const chartData = {
    week: {
        labels: ["Lun", "Mar", "Mer", "Jeu", "Ven", "Sam", "Dim"],
        data: [1200, 1900, 1500, 2800, 2200, 3500, 3000]
    },
    month: {
        labels: ["Sem 1", "Sem 2", "Sem 3", "Sem 4"],
        data: [12000, 18000, 14000, 23000]
    },
    year: {
        labels: ["Jan", "Fév", "Mar", "Avr", "Mai", "Juin",
                 "Juil", "Août", "Sep", "Oct", "Nov", "Déc"],
        data: [15000, 18000, 22000, 17000, 25000, 28000,
               23000, 30000, 27000, 35000, 32000, 40000]
    }
};

let revenueChart = new Chart(ctx, {
    type: "line",

    data: {
        labels: chartData.month.labels,
        datasets: [{
            label: "Revenus (DH)",
            data: chartData.month.data,
            borderColor: "#635bff",
            backgroundColor: "rgba(99,91,255,0.12)",
            fill: true,
            tension: 0.4,
            borderWidth: 3,
            pointRadius: 4
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false
            }
        },

        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: "rgba(150,150,150,0.12)"
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

// UPDATE CHART
function updateChart() {

    const period = document.getElementById("period").value;

    revenueChart.data.labels = chartData[period].labels;
    revenueChart.data.datasets[0].data = chartData[period].data;

    revenueChart.update();
}