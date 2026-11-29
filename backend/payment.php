<?php

include "db.php";

$sql = "SELECT bills.id, customers.customer_name,
        bills.total_amount
        FROM bills
        INNER JOIN customers
        ON bills.customer_id = customers.id";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voltora - Payment</title>
</head>
<body>

<h1>Voltora - Payment Management</h1>

<p>Record customer electricity bill payments.</p>

<form action="add_payment.php" method="POST">

    <label>Select Bill:</label>

    <select name="bill_id" required>

        <option value="">Select Bill</option>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <option value="<?php echo $row['id']; ?>">
            Bill #<?php echo $row['id']; ?> -
            <?php echo htmlspecialchars($row['customer_name']); ?> -
            ৳<?php echo $row['total_amount']; ?>
        </option>

        <?php
        }
        ?>

    </select>

    <br><br>

    <label>Payment Amount:</label>

    <input type="number" name="amount" min="1"
           placeholder="Enter payment amount" required>

    <br><br>

    <label>Payment Method:</label>

    <select name="payment_method" required>
        <option value="">Select Method</option>
        <option value="Cash">Cash</option>
        <option value="Bkash">Bkash</option>
        <option value="Bank">Bank</option>
    </select>

    <br><br>

    <button type="submit">Save Payment</button>

</form>

</body>
</html>