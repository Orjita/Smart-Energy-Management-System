<?php

session_start();

require_once 'db.php';
require_once 'mailer.php';

$message = "";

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

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "This email is already registered.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $name,
                $email,
                $hashedPassword
            );

            if ($stmt->execute()) {

                $subject = "Welcome to PowerCalc";

                $body = "
                    <h2>Welcome to PowerCalc!</h2>
                    <p>Hello " . htmlspecialchars($name) . ",</p>
                    <p>Your account has been created successfully.</p>
                    <p>Thank you for registering with PowerCalc.</p>
                ";

                if (sendEmail($email, $subject, $body, $name)) {

                    $message = "Registration Successful! Confirmation Email Sent.";

                } else {

                    $message = "Registration Successful, but Email could not be sent. Please contact the administrator.";

                }

            } else {

                $message = "Registration Failed. Please try again.";

            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PowerCalc Registration</title>
</head>
<body>

    <h2>Create Your Account</h2>

    <p>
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