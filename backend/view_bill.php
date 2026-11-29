<?php

include "db.php";

$bill = null;

if (isset($_GET["id"])) {

    $bill_id = $_GET["id"];

    $sql = "SELECT bills.*, customers.customer_name,
            customers.email, customers.phone, customers.address
            FROM bills
            INNER JOIN customers
            ON bills.customer_id = customers.id
            WHERE bills.id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $bill_id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $bill = mysqli_fetch_assoc($result);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voltora - View Bill</title>
</head>
<body>

<h1>Electricity Bill Details</h1>

<?php if ($bill) { ?>

    <p><b>Bill ID:</b> <?php echo $bill["id"]; ?></p>

    <p><b>Customer Name:</b>
        <?php echo htmlspecialchars($bill["customer_name"]); ?>
    </p>

    <p><b>Email:</b>
        <?php echo htmlspecialchars($bill["email"]); ?>
    </p>

    <p><b>Phone:</b>
        <?php echo htmlspecialchars($bill["phone"]); ?>
    </p>

    <p><b>Address:</b>
        <?php echo htmlspecialchars($bill["address"]); ?>
    </p>

    <p><b>Units:</b> <?php echo $bill["units"]; ?></p>

    <p><b>Rate:</b> ৳<?php echo $bill["rate"]; ?></p>

    <p><b>Total Amount:</b> ৳<?php echo $bill["total_amount"]; ?></p>

    <p><b>Bill Date:</b> <?php echo $bill["bill_date"]; ?></p>

    <form action="send_email.php" method="POST">
        <input type="hidden" name="bill_id"
               value="<?php echo $bill["id"]; ?>">

        <button type="submit">Send Email Notification</button>
    </form>

<?php } else { ?>

    <p>Bill Not Found!</p>

<?php } ?>

<br>

<a href="history.php">Back to Bill History</a>

</body>
</html>