<?php

session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {

    echo json_encode([
        "status" => "error",
        "message" => "Please login first!"
    ]);

    exit();
}

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = $_POST["customer_id"] ?? 0;
    $units = $_POST["units"] ?? 0;

    if (!is_numeric($customer_id) ||
        !is_numeric($units) ||
        $customer_id <= 0 ||
        $units <= 0) {

        echo json_encode([
            "status" => "error",
            "message" => "Please enter valid information!"
        ]);

        exit();
    }

    $customer_id = (int)$customer_id;

    $rate = 8;
    $total_amount = $units * $rate;
    $bill_date = date("Y-m-d");

    $sql = "INSERT INTO bills
            (customer_id, units, rate, total_amount, bill_date)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {

        echo json_encode([
            "status" => "error",
            "message" => "Bill calculation failed!"
        ]);

        exit();
    }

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