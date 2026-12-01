function createBillChart(labels, amounts) {
    var ctx = document.getElementById("billChart");

    if (!ctx) return;

    new Chart(ctx, {
        type: "bar",
        data: {
            labels: labels,
            datasets: [{
                label: "Monthly Bill Amount (৳)",
                data: amounts,
                backgroundColor: "#7655e8",
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

function createStatusChart(paid, pending) {
    var ctx = document.getElementById("statusChart");

    if (!ctx) return;

    new Chart(ctx, {
        type: "doughnut",
        data: {
            labels: ["Paid", "Pending"],
            datasets: [{
                data: [paid, pending],
                backgroundColor: ["#22c55e", "#f59e0b"]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}