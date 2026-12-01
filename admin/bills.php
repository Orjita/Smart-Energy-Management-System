<?php
session_start();
include '../backend/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Search
$search = "";

$sql = "SELECT 
            b.id,
            b.units,
            b.rate,
            b.total_amount,
            b.bill_date,
            c.customer_name
        FROM bills b
        LEFT JOIN customers c ON b.customer_id = c.id";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql .= " WHERE c.customer_name LIKE '%$search%'
              OR b.id LIKE '%$search%'";
}

$sql .= " ORDER BY b.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Bills - PowerCalc</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f5fb;
            padding: 25px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 1100px;
            margin: auto;
        }

        h2 {
            color: #292943;
        }

        input {
            padding: 10px;
            width: 250px;
        }

        button, .btn {
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
            margin: 2px;
        }

        .search-btn {
            background: #7655e8;
        }

        .view-btn {
            background: #3498db;
        }

        .pdf-btn {
            background: #e74c3c;
        }

        .print-btn {
            background: #27ae60;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #292943;
            color: white;
        }

        tr:hover {
            background: #f5f5f5;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>All Electricity Bills</h2>

    <form method="GET">
        <input type="text" name="search"
               placeholder="Search by customer or bill ID"
               value="<?php echo htmlspecialchars($search); ?>">

        <button type="submit" class="search-btn">Search</button>

        <a href="bills.php" class="btn search-btn">Show All</a>
    </form>

    <table>
        <tr>
            <th>Bill ID</th>
            <th>Customer Name</th>
            <th>Units</th>
            <th>Rate</th>
            <th>Total Amount</th>
            <th>Bill Date</th>
            <th>Actions</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($bill = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo $bill['id']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($bill['customer_name'] ?? 'Unknown'); ?>
                    </td>

                    <td><?php echo $bill['units']; ?></td>

                    <td>
                        ৳<?php echo number_format((float)$bill['rate'], 2); ?>
                    </td>

                    <td>
                        ৳<?php echo number_format((float)$bill['total_amount'], 2); ?>
                    </td>

                    <td><?php echo htmlspecialchars($bill['bill_date']); ?></td>

                    <td>
                        <a class="btn view-btn"
                           href="view_bill.php?id=<?php echo $bill['id']; ?>">
                           View
                        </a>

                        <a class="btn pdf-btn"
                           href="download_bill.php?id=<?php echo $bill['id']; ?>">
                           PDF
                        </a>

                        <a class="btn print-btn"
                           href="print_bill.php?id=<?php echo $bill['id']; ?>"
                           target="_blank">
                           Print
                        </a>
                    </td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="7">No Bills Found</td>
            </tr>

        <?php } ?>

    </table>

    <br>

    <a href="dashboard.php" class="btn search-btn">
        Back to Dashboard
    </a>

</div>

</body>
</html>