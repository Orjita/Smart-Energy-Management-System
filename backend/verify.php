<?php

require_once 'db.php';

$message = "";

if (isset($_GET['token'])) {

    $token = $_GET['token'];

    $stmt = $conn->prepare(
        "SELECT id FROM users
         WHERE verification_token = ?
         AND token_expires > NOW()
         AND is_verified = 0"
    );

    $stmt->bind_param("s", $token);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();
        $userId = $user['id'];

        $update = $conn->prepare(
            "UPDATE users
             SET is_verified = 1,
                 verification_token = NULL,
                 token_expires = NULL
             WHERE id = ?"
        );

        $update->bind_param("i", $userId);

        if ($update->execute()) {
            $message = "Email Verified Successfully! You can now login.";
        } else {
            $message = "Verification failed. Please try again.";
        }

        $update->close();

    } else {
        $message = "Invalid or expired verification link.";
    }

    $stmt->close();

} else {
    $message = "Verification token is missing.";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Email Verification - Voltora</title>
</head>
<body>

    <h2>Voltora Email Verification</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <a href="login.php">Go to Login</a>

</body>
</html>