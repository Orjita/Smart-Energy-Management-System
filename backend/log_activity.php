<?php

function logActivity($conn, $user_id, $action, $details = "")
{
    $sql = "INSERT INTO activity_logs (user_id, action, details)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("iss", $user_id, $action, $details);
        $stmt->execute();
        $stmt->close();
    }
}

?>