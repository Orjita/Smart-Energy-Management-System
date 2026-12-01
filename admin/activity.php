<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

include "../backend/db.php";

$sql = "SELECT activity_logs.*, users.name AS user_name,
        admins.name AS admin_name
        FROM activity_logs
        LEFT JOIN users ON activity_logs.user_id = users.id
        LEFT JOIN admins ON activity_logs.admin_id = admins.id
        ORDER BY activity_logs.id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Activity Log - Voltora Admin</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        h2 {
            color: #123b50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #123b50;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        a {
            text-decoration: none;
            color: blue;
        }
    </style>
</head>

<body>

<h2>Activity Log</h2>

<p>Monitor User Activities in Voltora System</p>

<a href="dashboard.php">Back to Dashboard</a>

<br><br>

<table>

    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Action</th>
        <th>Details</th>
        <th>Date & Time</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row["id"]; ?></td>

        <td>
            <?php
            echo htmlspecialchars(
                $row["user_name"] ?? $row["admin_name"] ?? "Unknown"
            );
            ?>
        </td>

        <td><?php echo htmlspecialchars($row["action"]); ?></td>

        <td><?php echo htmlspecialchars($row["details"] ?? ""); ?></td>

        <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
    </tr>

    <?php } ?>

</table>

</body>
</html>