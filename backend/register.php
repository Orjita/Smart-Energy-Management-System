<?php

// Temporary error debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();

$message = "";

try {

    require_once __DIR__ . '/db.php';
    require_once __DIR__ . '/mailer.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name == "" || $email == "" || $password == "") {

            $message = "Please fill all fields.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $message = "Invalid email address.";

        } elseif (strlen($password) < 6) {

            $message = "Password must be at least 6 characters.";

        } else {

            $check = $conn->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {

                $message = "This email is already registered.";

            } else {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $otp = (string) random_int(100000, 999999);

                $expires = date(
                    'Y-m-d H:i:s',
                    strtotime('+5 minutes')
                );

                $stmt = $conn->prepare(
                    "INSERT INTO users
                    (name, email, password, otp_code, otp_expires)
                    VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "sssss",
                    $name,
                    $email,
                    $hashedPassword,
                    $otp,
                    $expires
                );

                if ($stmt->execute()) {

                    $subject = "Voltora Email Verification Code";

                    $body = "
                        <h2>Welcome to Voltora!</h2>

                        <p>Hello " . htmlspecialchars($name) . ",</p>

                        <p>Your email verification code is:</p>

                        <h1 style='color:#D97783;
                        letter-spacing:8px;'>
                        " . $otp . "
                        </h1>

                        <p>This code will expire in 5 minutes.</p>

                        <p>Please do not share this code with anyone.</p>

                        <p>Thank you,<br>Voltora Team</p>
                    ";

                    if (sendEmail($email, $subject, $body, $name)) {

                        $_SESSION['verify_email'] = $email;

                        header("Location: verify_otp.php");
                        exit();

                    } else {

                        $message = "Registration saved, but OTP email could not be sent.";

                    }

                } else {

                    $message = "Registration Failed. Please try again.";

                }

                $stmt->close();
            }

            $check->close();
        }
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    $message = "Error: " . $e->getMessage()
        . " | File: " . basename($e->getFile())
        . " | Line: " . $e->getLine();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Voltora Registration</title>

</head>

<body>

    <h2>Create Your Voltora Account</h2>

    <p style="color: red;">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST" action="register.php">

        <label>Full Name</label><br>

        <input type="text" name="name" required>

        <br><br>

        <label>Email Address</label><br>

        <input type="email" name="email" required>

        <br><br>

        <label>Password</label><br>

        <input type="password" name="password" required>

        <br><br>

        <button type="submit">Register</button>

    </form>

</body>
</html>