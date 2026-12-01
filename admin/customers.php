<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../backend/db.php';

$message = "";

// CSRF protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Add or Update Customer
if (isset($_POST['save'])) {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("Invalid request!");
    }

    $name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Enter a valid name and email.";

    } elseif (isset($_POST['customer_id']) && $_POST['customer_id'] != "") {

        $id = (int) $_POST['customer_id'];

        $stmt = $conn->prepare(
            "UPDATE customers
             SET customer_name=?, email=?, phone=?, address=?
             WHERE id=?"
        );

        $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);

        if ($stmt->execute()) {
            header("Location: customers.php?updated=1");
            exit();
        } else {
            $message = "Update failed. Check the email.";
        }

        $stmt->close();

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO customers
             (customer_name, email, phone, address)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $name, $email, $phone, $address);

        if ($stmt->execute()) {
            header("Location: customers.php?added=1");
            exit();
        } else {
            $message = "Customer could not be added. Check the email.";
        }

        $stmt->close();
    }
}

// Delete Customer
if (isset($_POST['delete'])) {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("Invalid request!");
    }

    $id = (int) $_POST['customer_id'];

    $stmt = $conn->prepare(
        "DELETE FROM customers WHERE id=?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: customers.php?deleted=1");
        exit();
    } else {
        $message = "Delete failed. This customer may have existing bills.";
    }

    $stmt->close();
}

// Edit Customer Data
$editCustomer = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM customers WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $editCustomer = $result->fetch_assoc();

    $stmt->close();
}

// Search Customers
$search = trim($_GET['search'] ?? '');

if ($search != "") {

    $keyword = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT * FROM customers
         WHERE customer_name LIKE ?
         OR email LIKE ?
         OR phone LIKE ?
         ORDER BY id DESC"
    );

    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
    $stmt->execute();

    $customers = $stmt->get_result();

} else {

    $customers = $conn->query(
        "SELECT * FROM customers ORDER BY id DESC"
    );
}

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Customer Management - PowerCalc</title>

<style>

* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
}

.header {
    background: #1e3a5f;
    color: white;
    padding: 20px;
}

.container {
    padding: 25px;
}

.box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
}

input {
    width: 100%;
    padding: 11px;
    margin: 7px 0 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button, .back {
    padding: 10px 17px;
    border: none;
    border-radius: 5px;
    color: white;
    background: #1e3a5f;
    cursor: pointer;
    text-decoration: none;
}

.search {
    background: #2563a5;
}

.edit {
    background: #16a34a;
}

.delete {
    background: #dc2626;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

th {
    background: #eaf0f7;
}

.table-area {
    overflow-x: auto;
}

.message {
    color: #15803d;
    font-weight: bold;
}

.error {
    color: red;
}

@media(max-width: 600px) {
    .container {
        padding: 12px;
    }
}

</style>
</head>

<body>

<div class="header">
    <h2>PowerCalc - Customer Management</h2>
</div>

<div class="container">

    <p>
        <a href="dashboard.php" class="back">
            Back to Dashboard
        </a>
    </p>

    <?php if (isset($_GET['added'])) { ?>
        <p class="message">Customer added successfully!</p>
    <?php } ?>

    <?php if (isset($_GET['updated'])) { ?>
        <p class="message">Customer updated successfully!</p>
    <?php } ?>

    <?php if (isset($_GET['deleted'])) { ?>
        <p class="message">Customer deleted successfully!</p>
    <?php } ?>

    <?php if ($message != "") { ?>
        <p class="error"><?php echo clean($message); ?></p>
    <?php } ?>

    <div class="box">

        <h2>
            <?php echo $editCustomer ? "Edit Customer" : "Add New Customer"; ?>
        </h2>

        <form method="POST">

            <input type="hidden" name="csrf_token"
            value="<?php echo clean($_SESSION['csrf_token']); ?>">

            <?php if ($editCustomer) { ?>
                <input type="hidden" name="customer_id"
                value="<?php echo clean($editCustomer['id']); ?>">
            <?php } ?>

            <label>Customer Name</label>

            <input type="text" name="customer_name"
            value="<?php echo clean($editCustomer['customer_name'] ?? ''); ?>"
            placeholder="Enter Customer Name" required>

            <label>Email</label>

            <input type="email" name="email"
            value="<?php echo clean($editCustomer['email'] ?? ''); ?>"
            placeholder="Enter Email" required>

            <label>Phone</label>

            <input type="text" name="phone"
            value="<?php echo clean($editCustomer['phone'] ?? ''); ?>"
            placeholder="Enter Phone">

            <label>Address</label>

            <input type="text" name="address"
            value="<?php echo clean($editCustomer['address'] ?? ''); ?>"
            placeholder="Enter Address">

            <button type="submit" name="save">
                <?php echo $editCustomer ? "Update Customer" : "Add Customer"; ?>
            </button>

            <?php if ($editCustomer) { ?>
                <a href="customers.php" class="back">Cancel</a>
            <?php } ?>

        </form>

    </div>

    <div class="box">

        <h2>All Customers</h2>

        <form method="GET">

            <input type="text" name="search"
            value="<?php echo clean($search); ?>"
            placeholder="Search by name, email or phone">

            <button type="submit" class="search">Search</button>

            <a href="customers.php" class="back">Show All</a>

        </form>

        <br>

        <div class="table-area">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>

                <?php if ($customers && $customers->num_rows > 0) { ?>

                    <?php while ($row = $customers->fetch_assoc()) { ?>

                        <tr>

                            <td><?php echo clean($row['id']); ?></td>

                            <td><?php echo clean($row['customer_name']); ?></td>

                            <td><?php echo clean($row['email']); ?></td>

                            <td><?php echo clean($row['phone']); ?></td>

                            <td><?php echo clean($row['address']); ?></td>

                            <td>

                                <a class="edit"
                                href="customers.php?edit=<?php echo (int)$row['id']; ?>">
                                    Edit
                                </a>

                                <form method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Delete this customer?');">

                                    <input type="hidden" name="csrf_token"
                                    value="<?php echo clean($_SESSION['csrf_token']); ?>">

                                    <input type="hidden" name="customer_id"
                                    value="<?php echo (int)$row['id']; ?>">

                                    <button type="submit" name="delete"
                                    class="delete">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="6">No customers found.</td>
                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>