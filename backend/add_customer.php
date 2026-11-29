<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name = $_POST["customer_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];

    $sql = "INSERT INTO customers
            (customer_name, email, phone, address)
            VALUES
            ('$customer_name', '$email', '$phone', '$address')";

    if (mysqli_query($conn, $sql)) {

        echo "Customer Added Successfully!";

    } else {

        echo "Error: " . mysqli_error($conn);

    }
}

?>