<?php
include "../backend/db.php";

// Delete Payment
if (isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);

    $delete = mysqli_prepare($conn, "DELETE FROM payments WHERE id = ?");
    mysqli_stmt_bind_param($delete, "i", $id);
    mysqli_stmt_execute($delete);

    header("Location: payments.php?deleted=1");
    exit();
}

// Search Payment
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT p.id, p.bill_id, p.amount,
        p.payment_date, p.payment_method,
        c.customer_name
        FROM payments p
        LEFT JOIN bills b ON p.bill_id = b.id
        LEFT JOIN customers c ON b.customer_id = c.id";

if ($search != "") {
    $sql .= " WHERE CAST(p.id AS CHAR) LIKE ?
              OR CAST(p.bill_id AS CHAR) LIKE ?
              OR c.customer_name LIKE ?
              OR p.payment_date LIKE ?
              OR p.payment_method LIKE ?";
}

$sql .= " ORDER BY p.id DESC";

$stmt = mysqli_prepare($conn, $sql);

if ($search != "") {
    $value = "%" . $search . "%";
    mysqli_stmt_bind_param(
        $stmt, "sssss",
        $value, $value, $value, $value, $value
    );
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Management - PowerCalc</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 30px;
        }

        h2 {
            color: #263746;
        }

        input {
            padding: 12px;
            width: 300px;
        }

        button, a {
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            border-radius: 5px;
        }

        .search {
            background: #2196F3;
            color: white;
        }

        .back {
            background: #34495e;
            color: white;
        }

        .delete {
            background: #e74c3c;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 25px;
        }

        th, td {
            padding: 14px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #263746;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }
    </style>
</head>

<body>

<a class="back" href="dashboard.php">Back to Dashboard</a>

<h2>Payment Management</h2>

<form method="GET">
    <input type="text" name="search"
    placeholder="Search Payment ID, Customer or Date"
    value="<?php echo htmlspecialchars($search); ?>">

    <button class="search" type="submit">Search</button>

    <a class="back" href="payments.php">Show All</a>
</form>

<?php if (isset($_GET['deleted'])) { ?>
    <p>Payment deleted successfully!</p>
<?php } ?>

<table>
    <tr>
        <th>Payment ID</th>
        <th>Bill ID</th>
        <th>Customer</th>
        <th>Amount</th>
        <th>Payment Date</th>
        <th>Payment Method</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?php echo $row['id']; ?></td>

        <td><?php echo $row['bill_id']; ?></td>

        <td>
            <?php echo htmlspecialchars($row['customer_name'] ?? 'Unknown'); ?>
        </td>

        <td>
            ৳ <?php echo number_format($row['amount'], 2); ?>
        </td>

        <td><?php echo $row['payment_date']; ?></td>

        <td>
            <?php echo htmlspecialchars($row['payment_method']); ?>
        </td>

        <td>
            <form method="POST"
            onsubmit="return confirm('Delete this payment?');">

                <input type="hidden" name="delete_id"
                value="<?php echo $row['id']; ?>">

                <button class="delete" type="submit">
                    Delete
                </button>
            </form>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>