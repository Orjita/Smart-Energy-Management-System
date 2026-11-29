<?php

include "db.php";

$sql = "SELECT payments.id, payments.bill_id,
        customers.customer_name, payments.amount,
        payments.payment_date, payments.payment_method
        FROM payments
        INNER JOIN bills
        ON payments.bill_id = bills.id
        INNER JOIN customers
        ON bills.customer_id = customers.id
        ORDER BY payments.id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voltora - Payment History</title>
</head>
<body>

<h1>Voltora - Payment History</h1>

<a href="payment.php">Add New Payment</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Payment ID</th>
        <th>Bill ID</th>
        <th>Customer Name</th>
        <th>Amount</th>
        <th>Payment Date</th>
        <th>Payment Method</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {
    ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['bill_id']; ?></td>
        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
        <td>৳<?php echo $row['amount']; ?></td>
        <td><?php echo $row['payment_date']; ?></td>
        <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
    </tr>

    <?php
        }

    } else {
        echo "<tr><td colspan='6'>No Payment Records Found</td></tr>";
    }
    ?>

</table>

</body>
</html>