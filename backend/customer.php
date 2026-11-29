<?php
$message = "";

if (isset($_GET["success"])) {
    $message = "Customer Added Successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - Voltora</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <div class="logo">⚡ VOLTORA</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="customer.php">Customers</a>
    </nav>
</header>

<section class="customer-form">
    <h1>Customer Registration</h1>
    <p>Add a new customer to Voltora</p>

    <?php
    if ($message != "") {
        echo "<p>$message</p>";
    }
    ?>

    <form action="add_customer.php" method="POST">

        <label>Customer Name</label>
        <input type="text" name="customer_name" placeholder="Enter customer name" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter email address" required>

        <label>Phone</label>
        <input type="text" name="phone" placeholder="Enter phone number" required>

        <label>Address</label>
        <textarea name="address" placeholder="Enter customer address" required></textarea>

        <button type="submit">Add Customer</button>

    </form>
</section>

</body>
</html>