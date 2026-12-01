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
include "log_activity.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = $_POST["customer_id"] ?? 0;
    $units = $_POST["units"] ?? 0;

    // Validate input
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
    $units = (float)$units;

    // Get customer name
    $customerQuery = "SELECT customer_name
                      FROM customers
                      WHERE id = ?";

    $customerStmt = mysqli_prepare($conn, $customerQuery);

    mysqli_stmt_bind_param(
        $customerStmt,
        "i",
        $customer_id
    );

    mysqli_stmt_execute($customerStmt);

    $customerResult = mysqli_stmt_get_result($customerStmt);

    $customer = mysqli_fetch_assoc($customerResult);

    mysqli_stmt_close($customerStmt);

    if (!$customer) {

        echo json_encode([
            "status" => "error",
            "message" => "Customer not found!"
        ]);

        exit();
    }

    $customer_name = $customer["customer_name"];

    // Calculate electricity bill
    $rate = 8;
    $total_amount = $units * $rate;
    $bill_date = date("Y-m-d");

    // Insert bill into database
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

        // Get new Bill ID
        $bill_id = mysqli_insert_id($conn);

        // Get logged-in user ID
        $user_id = $_SESSION["user_id"];

        // Prepare activity details
        $details = "Customer: " . $customer_name .
                   ", Bill ID: " . $bill_id .
                   ", Units: " . $units .
                   ", Rate: " . $rate .
                   ", Total Amount: " . $total_amount;

        // Save activity log
        logActivity(
            $conn,
            $user_id,
            "Bill Calculation",
            $details
        );

        echo json_encode([
            "status" => "success",
            "message" => "Bill calculated successfully!",
            "customer_name" => $customer_name,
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