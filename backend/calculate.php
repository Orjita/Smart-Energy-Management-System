<?php

include "db.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = $_POST["customer_id"];
    $units = $_POST["units"];

    if ($customer_id <= 0 || $units <= 0) {

        echo json_encode([
            "status" => "error",
            "message" => "Please enter valid information!"
        ]);

        exit();
    }

    $rate = 8;
    $total_amount = $units * $rate;
    $bill_date = date("Y-m-d");

    $sql = "INSERT INTO bills
            (customer_id, units, rate, total_amount, bill_date)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iddds",
        $customer_id,
        $units,
        $rate,
        $total_amount,
        $bill_date
    );

    if (mysqli_stmt_execute($stmt)) {

        echo json_encode([
            "status" => "success",
            "message" => "Bill calculated successfully!",
            "units" => $units,
            "rate" => $rate,
            "total_amount" => $total_amount
        ]);

    } else {

        echo json_encode([
            "status" => "error",
            "message" => "Bill calculation failed!"
        ]);

    }

    mysqli_stmt_close($stmt);

} else {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid Request!"
    ]);

}

?>