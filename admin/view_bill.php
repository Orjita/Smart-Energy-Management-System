<?php
session_start();
include '../backend/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Bill ID");
}

$bill_id = (int) $_GET['id'];

$stmt = $conn->prepare(
    "SELECT b.id, b.units, b.rate, b.total_amount, b.bill_date,
            c.customer_name, c.email, c.phone, c.address
     FROM bills b
     LEFT JOIN customers c ON b.customer_id = c.id
     WHERE b.id = ?"
);

$stmt->bind_param("i", $bill_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Bill Not Found");
}

$bill = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Electricity Bill</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f5fb;
    padding: 30px;
}

.bill-box {
    max-width: 650px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
}

h1 {
    text-align: center;
    color: #292943;
}

.subtitle {
    text-align: center;
    color: #777;
}

hr {
    border: 1px solid #eee;
    margin: 25px 0;
}

.row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #eee;
}

.row strong {
    text-align: right;
    overflow-wrap: anywhere;
}

.total {
    color: #7655e8;
    font-size: 20px;
    font-weight: bold;
}

.back-btn {
    display: block;
    width: fit-content;
    margin: 25px auto 0;
    padding: 11px 22px;
    background: #7655e8;
    color: white;
    text-decoration: none;
    border-radius: 7px;
}

@media(max-width: 500px) {
    body {
        padding: 10px;
    }

    .bill-box {
        padding: 18px;
    }
}
</style>
</head>

<body>

<div class="bill-box">

    <h1>PowerCalc</h1>
    <p class="subtitle">Electricity Bill Details</p>

    <hr>

    <div class="row">
        <span>Bill ID</span>
        <strong><?php echo $bill['id']; ?></strong>
    </div>

    <div class="row">
        <span>Customer Name</span>
        <strong><?php echo htmlspecialchars($bill['customer_name'] ?? 'Unknown'); ?></strong>
    </div>

    <div class="row">
        <span>Email</span>
        <strong><?php echo htmlspecialchars($bill['email'] ?? ''); ?></strong>
    </div>

    <div class="row">
        <span>Phone</span>
        <strong><?php echo htmlspecialchars($bill['phone'] ?? ''); ?></strong>
    </div>

    <div class="row">
        <span>Address</span>
        <strong><?php echo htmlspecialchars($bill['address'] ?? ''); ?></strong>
    </div>

    <hr>

    <div class="row">
        <span>Units Consumed</span>
        <strong><?php echo $bill['units']; ?> Units</strong>
    </div>

    <div class="row">
        <span>Rate per Unit</span>
        <strong>৳<?php echo number_format((float)$bill['rate'], 2); ?></strong>
    </div>

    <div class="row total">
        <span>Total Amount</span>
        <strong>৳<?php echo number_format((float)$bill['total_amount'], 2); ?></strong>
    </div>

    <div class="row">
        <span>Bill Date</span>
        <strong><?php echo htmlspecialchars($bill['bill_date']); ?></strong>
    </div>

    <a href="dashboard.php" class="back-btn">Back to Dashboard</a>

</div>

</body>
</html>