<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$sql = "SELECT * FROM customers ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Voltora - Bill Calculator</title>

    <link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<header>

    <div class="logo">⚡ VOLTORA</div>

    <nav>
        <a href="../index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="history.php">Bill History</a>
        <a href="logout.php">Logout</a>
    </nav>

</header>

<section class="customer-form">

    <h1>Electricity Bill Calculator</h1>

    <p>Calculate your electricity bill easily.</p>

    <form id="billForm">

        <label>Select Customer</label>

        <select name="customer_id" required>

            <option value="">Select Customer</option>

            <?php
            while ($row = mysqli_fetch_assoc($result)) {
            ?>

                <option value="<?php echo $row['id']; ?>">
                    <?php echo htmlspecialchars($row['customer_name']); ?>
                </option>

            <?php
            }
            ?>

        </select>

        <br><br>

        <label>Electricity Units</label>

        <input type="number"
               name="units"
               placeholder="Enter electricity units"
               min="0.01"
               step="0.01"
               required>

        <br><br>

        <button type="submit">Calculate Bill</button>

    </form>

    <div id="output"></div>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</section>

<script>

document.getElementById("billForm").addEventListener("submit", function(event) {

    event.preventDefault();

    var formData = new FormData(this);

    fetch("calculate.php", {

        method: "POST",
        body: formData

    })

    .then(response => response.json())

    .then(data => {

        if (data.status == "success") {

            document.getElementById("output").innerHTML =

                "<h3>" + data.message + "</h3>" +
                "<p>Units: " + data.units + "</p>" +
                "<p>Rate: ৳" + data.rate + "</p>" +
                "<h3>Total Bill: ৳" + data.total_amount + "</h3>";

            document.getElementById("billForm").reset();

        } else {

            document.getElementById("output").innerHTML =
                "<p>" + data.message + "</p>";

        }

    })

    .catch(error => {

        document.getElementById("output").innerHTML =
            "<p>Something went wrong!</p>";

    });

});

</script>

</body>
</html>