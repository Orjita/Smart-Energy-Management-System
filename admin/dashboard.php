<?php
session_start();
include '../backend/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$adminName = $_SESSION['admin_name'] ?? "Admin";

$totalCustomers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM customers")
)['total'];

$totalBills = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM bills")
)['total'];

$totalAmount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(total_amount) AS total FROM bills")
)['total'] ?? 0;

// Monthly bill data
$months = [];
$amounts = [];

for ($i = 5; $i >= 0; $i--) {
    $month = date("Y-m", strtotime("-$i months"));
    $months[] = date("M", strtotime($month . "-01"));

    $query = mysqli_query($conn,
        "SELECT SUM(total_amount) AS amount
         FROM bills
         WHERE DATE_FORMAT(bill_date, '%Y-%m') = '$month'"
    );

    $row = mysqli_fetch_assoc($query);
    $amounts[] = (float)($row['amount'] ?? 0);
}

// Paid and pending calculation
$paid = 0;
$pending = 0;

$statusQuery = mysqli_query($conn,
    "SELECT b.id, b.total_amount,
    COALESCE(SUM(p.amount), 0) AS paid_amount
    FROM bills b
    LEFT JOIN payments p ON b.id = p.bill_id
    GROUP BY b.id"
);

while ($row = mysqli_fetch_assoc($statusQuery)) {
    if ($row['paid_amount'] >= $row['total_amount']) {
        $paid++;
    } else {
        $pending++;
    }
}

// Recent bills
$recentBills = mysqli_query($conn,
    "SELECT b.id, c.customer_name, b.units,
    b.total_amount, b.bill_date
    FROM bills b
    LEFT JOIN customers c ON b.customer_id = c.id
    ORDER BY b.id DESC LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PowerCalc Admin Dashboard</title>

<link rel="stylesheet" href="admin_style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="sidebar">

    <div class="logo">Power<span>Calc</span></div>

    <div class="menu">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="customers.php">Customers</a>
        <a href="bills.php">Bill History</a>
        <a href="logout.php">Logout</a>
    </div>

</div>

<div class="main">

    <div class="topbar">
        <h2>Admin Dashboard</h2>

        <div class="admin-name">
            Welcome, <?php echo htmlspecialchars($adminName); ?>
        </div>
    </div>

    <div class="welcome">
        <h2>Welcome to PowerCalc!</h2>
        <p>Manage your electricity bills and customers easily.</p>
    </div>

    <div class="stats">

        <div class="stat-card">
            <p>Total Customers</p>
            <h2><?php echo $totalCustomers; ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Bills</p>
            <h2><?php echo $totalBills; ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Bill Amount</p>
            <h2>৳<?php echo number_format((float)$totalAmount, 2); ?></h2>
        </div>

    </div>

    <div class="charts">

        <div class="panel">
            <h3>Monthly Bill Amount</h3>
            <div class="chart-box">
                <canvas id="billChart"></canvas>
            </div>
        </div>

        <div class="panel">
            <h3>Bill Status</h3>
            <div class="chart-box">
                <canvas id="statusChart"></canvas>
            </div>
            <p>Paid: <?php echo $paid; ?> |
               Pending: <?php echo $pending; ?></p>
        </div>

    </div>

    <div class="panel">

        <h3>Quick Actions</h3>

        <div class="quick-actions">
            <a href="../backend/register.php" class="action-btn">
                Customer Registration
            </a>

            <a href="customers.php" class="action-btn">
                View Customers
            </a>

            <a href="bills.php" class="action-btn">
                Bill History
            </a>
        </div>

    </div>

    <br>

    <div class="panel">

        <h3>Recent Electricity Bills</h3>

        <table>
            <tr>
                <th>Bill ID</th>
                <th>Customer</th>
                <th>Units</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>

            <?php if (mysqli_num_rows($recentBills) > 0) { ?>

                <?php while ($bill = mysqli_fetch_assoc($recentBills)) { ?>

                <tr>
                    <td><?php echo $bill['id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($bill['customer_name'] ?? 'Unknown'); ?>
                    </td>

                    <td><?php echo $bill['units']; ?></td>

                    <td>
                        ৳<?php echo number_format($bill['total_amount'], 2); ?>
                    </td>

                    <td><?php echo $bill['bill_date']; ?></td>
                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5">No Bills Found</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <div class="footer">
        PowerCalc Admin Panel | 2026
    </div>

</div>

<script src="admin_script.js"></script>

<script>
createBillChart(
    <?php echo json_encode($months); ?>,
    <?php echo json_encode($amounts); ?>
);

createStatusChart(
    <?php echo $paid; ?>,
    <?php echo $pending; ?>
);
</script>

</body>
</html>