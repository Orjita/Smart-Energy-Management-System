<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $bill_id = $_POST["bill_id"];
    $amount = $_POST["amount"];
    $payment_method = $_POST["payment_method"];

    $payment_date = date("Y-m-d");

    $sql = "INSERT INTO payments
            (bill_id, amount, payment_date, payment_method)
            VALUES
            ('$bill_id', '$amount', '$payment_date', '$payment_method')";

    if (mysqli_query($conn, $sql)) {

        echo "<h2>Payment Saved Successfully!</h2>";

        echo "Bill ID: " . $bill_id . "<br>";
        echo "Payment Amount: ৳" . $amount . "<br>";
        echo "Payment Method: " . $payment_method . "<br>";
        echo "Payment Date: " . $payment_date;

        echo "<br><br>";
        echo "<a href='payment.php'>Add Another Payment</a>";

    } else {

        echo "Error: " . mysqli_error($conn);

    }
}

?>