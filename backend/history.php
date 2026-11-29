<?php

include "db.php";

$sql = "SELECT bills.id, customers.customer_name,
        bills.units, bills.rate, bills.total_amount,
        bills.bill_date
        FROM bills
        INNER JOIN customers
        ON bills.customer_id = customers.id
        ORDER BY bills.id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voltora - Bill History</title>
</head>
<body>

<h1>Voltora - Electricity Bill History</h1>

<a href="bill.php">Calculate New Bill</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>Bill ID</th>
        <th>Customer Name</th>
        <th>Units</th>
        <th>Rate</th>
        <th>Total Amount</th>
        <th>Bill Date</th>
        <th>Action</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {
    ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
        <td><?php echo $row['units']; ?></td>
        <td>৳<?php echo $row['rate']; ?></td>
        <td>৳<?php echo $row['total_amount']; ?></td>
        <td><?php echo $row['bill_date']; ?></td>

        <td>
            <a href="view_bill.php?id=<?php echo $row['id']; ?>">View</a>
        </td>
    </tr>

    <?php
        }

    } else {
        echo "<tr><td colspan='7'>No Bill Records Found</td></tr>";
    }
    ?>

</table>

</body>
</html>