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
    <title>Print Electricity Bill</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f4f5fb;
        }

        .bill {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
        }

        h2, p {
            text-align: center;
        }

        .row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }

        .total {
            font-size: 20px;
            font-weight: bold;
        }

        .print-btn {
            display: block;
            margin: 25px auto;
            padding: 10px 25px;
            background: #27ae60;
            color: white;
            border: none;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .bill {
                border: none;
            }

            .print-btn {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="bill">

    <h2>PowerCalc</h2>
    <p>Electricity Bill</p>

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

    <button class="print-btn" onclick="window.print()">
        Print Bill
    </button>

</div>

</body>
</html>