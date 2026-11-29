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
</head>
<body>

<h1>⚡ VOLTORA</h1>

<h2>Welcome to Voltora!</h2>

<p>
    Hello,
    <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
</p>

<p>You have successfully logged in.</p>

<a href="../index.php">Go to Home Page</a>

<br><br>

<a href="logout.php">Logout</a>

</body>
</html>