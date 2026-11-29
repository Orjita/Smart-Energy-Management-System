<?php

include "db.php";

$customer_sql = "SELECT COUNT(*) AS total_customers FROM customers";
$customer_result = mysqli_query($conn, $customer_sql);
$customer_data = mysqli_fetch_assoc($customer_result);

$bill_sql = "SELECT COUNT(*) AS total_bills FROM bills";
$bill_result = mysqli_query($conn, $bill_sql);
$bill_data = mysqli_fetch_assoc($bill_result);

$units_sql = "SELECT SUM(units) AS total_units FROM bills";
$units_result = mysqli_query($conn, $units_sql);
$units_data = mysqli_fetch_assoc($units_result);

$revenue_sql = "SELECT SUM(total_amount) AS total_revenue FROM bills";
$revenue_result = mysqli_query($conn, $revenue_sql);
$revenue_data = mysqli_fetch_assoc($revenue_result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voltora - Usage Analytics</title>
</head>
<body>

<h1>Voltora - Usage Analytics</h1>

<h2>Total Customers</h2>
<p><?php echo $customer_data["total_customers"]; ?></p>

<h2>Total Bills</h2>
<p><?php echo $bill_data["total_bills"]; ?></p>

<h2>Total Electricity Units</h2>
<p><?php echo $units_data["total_units"] ?? 0; ?> Units</p>

<h2>Total Revenue</h2>
<p>৳<?php echo $revenue_data["total_revenue"] ?? 0; ?></p>

<br>

<a href="../index.php">Back to Home</a>

</body>
</html>