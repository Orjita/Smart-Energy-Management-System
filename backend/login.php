<?php

session_start();

include "db.php";
include "log_activity.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];

            // Save login activity
            logActivity(
                $conn,
                $user["id"],
                "User Login",
                $user["name"] . " logged in successfully"
            );

            header("Location: dashboard.php");
            exit();

        } else {

            $message = "Incorrect Password!";

        }

    } else {

        $message = "Email not found!";

    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voltora - Login</title>
</head>
<body>

<h1>⚡ VOLTORA</h1>

<h2>Login to Your Account</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Email Address</label><br>
    <input type="email" name="email"
           placeholder="Enter your email" required>

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password"
           placeholder="Enter your password" required>

    <br><br>

    <button type="submit">Login</button>

</form>

<p>Don't have an account?
<a href="register.php">Register</a></p>

</body>
</html>