<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Voltora - User Dashboard</title>

    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<header>

    <div class="logo">⚡ VOLTORA</div>

    <nav>
        <a href="../index.php">Home</a>
        <a href="logout.php">Logout</a>
    </nav>

</header>

<section id="dashboard">

    <h1>Welcome to Voltora!</h1>

    <h2>
        Hello,
        <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
    </h2>

    <p>You have successfully logged in.</p>

    <h2>Voltora Dashboard</h2>

    <p>Manage your electricity services from one place.</p>

    <div class="features-container">

        <div class="feature-card">
            <h3>Customer Registration</h3>
            <p>Add a new customer.</p>
            <a href="customer.php">Open</a>
        </div>

        <div class="feature-card">
            <h3>Bill Calculator</h3>
            <p>Calculate electricity bills.</p>
            <a href="bill.php">Open</a>
        </div>

        <div class="feature-card">
            <h3>Bill History</h3>
            <p>View previous bills.</p>
            <a href="history.php">Open</a>
        </div>

    </div>

    <br>

    <a href="logout.php">Logout</a>

</section>

</body>
</html>