<?php

include "db.php";

$message = "";
$bill = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $bill_id = $_POST["bill_id"];

    $sql = "SELECT bills.*, customers.customer_name,
            customers.email
            FROM bills
            INNER JOIN customers
            ON bills.customer_id = customers.id
            WHERE bills.id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $bill_id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $bill = mysqli_fetch_assoc($result);

    if ($bill) {
        $message = "Demo Email Notification Sent Successfully!";
    } else {
        $message = "Bill Not Found!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voltora - Email Notification</title>
</head>
<body>

<h1>Voltora Email Notification</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<?php if ($bill) { ?>

    <h3>Notification Details</h3>

    <p>Customer Name: <?php echo htmlspecialchars($bill["customer_name"]); ?></p>

    <p>Email Address: <?php echo htmlspecialchars($bill["email"]); ?></p>

    <p>Bill ID: <?php echo $bill["id"]; ?></p>

    <p>Bill Amount: ৳<?php echo $bill["total_amount"]; ?></p>

    <p>Bill Date: <?php echo $bill["bill_date"]; ?></p>

    <p>Thank you for using Voltora!</p>

<?php } ?>

<a href="history.php">Back to Bill History</a>

</body>
</html>