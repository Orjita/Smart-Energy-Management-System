<?php

session_start();

require_once 'db.php';

$message = "";

if (!isset($_SESSION['verify_email'])) {

    header("Location: register.php");
    exit();

}

$email = $_SESSION['verify_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $otp = trim($_POST['otp'] ?? '');

    if (!preg_match('/^[0-9]{6}$/', $otp)) {

        $message = "Please enter a valid 6-digit OTP.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id FROM users
             WHERE email = ?
             AND otp_code = ?
             AND otp_expires > NOW()
             AND is_verified = 0"
        );

        $stmt->bind_param("ss", $email, $otp);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();
            $userId = $user['id'];

            $update = $conn->prepare(
                "UPDATE users
                 SET is_verified = 1,
                     otp_code = NULL,
                     otp_expires = NULL,
                     verification_token = NULL,
                     token_expires = NULL
                 WHERE id = ?"
            );

            $update->bind_param("i", $userId);

            if ($update->execute()) {

                unset($_SESSION['verify_email']);

                $message = "Email Verified Successfully! You can now login.";

            } else {

                $message = "Verification failed. Please try again.";

            }

            $update->close();

        } else {

            $message = "Invalid or expired OTP. Please try again.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>OTP Verification - Voltora</title>
</head>

<body>

    <h2>Verify Your Email</h2>

    <p>Enter the 6-digit verification code sent to your Gmail.</p>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" action="verify_otp.php">

        <label>Verification Code</label><br>

        <input
            type="text"
            name="otp"
            maxlength="6"
            pattern="[0-9]{6}"
            inputmode="numeric"
            placeholder="Enter 6-digit OTP"
            required
        >

        <br><br>

        <button type="submit">Verify Email</button>

    </form>

    <p>
        <a href="login.php">Go to Login</a>
    </p>

</body>
</html>