<?php

include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Registration Successful!";
    } else {
        $message = "Email already exists or registration failed!";
    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voltora - Registration</title>
</head>
<body>

<h1>⚡ VOLTORA</h1>

<h2>Create Your Account</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Full Name</label><br>
    <input type="text" name="name" placeholder="Enter your name" required>

    <br><br>

    <label>Email Address</label><br>
    <input type="email" name="email" placeholder="Enter your email" required>

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" placeholder="Enter password" required>

    <br><br>

    <button type="submit">Register</button>

</form>

<p>Already have an account? <a href="login.php">Login</a></p>

</body>
</html>