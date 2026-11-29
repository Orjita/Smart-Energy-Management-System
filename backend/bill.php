<?php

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
</head>
<body>

<h1>Voltora - Electricity Bill Calculator</h1>

<form id="billForm">

    <label>Select Customer</label><br>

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

    <label>Electricity Units</label><br>

    <input type="number" name="units" placeholder="Enter units" min="0.01" step="0.01" required>

    <br><br>

    <button type="submit">Calculate Bill</button>

</form>

<div id="output"></div>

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

<br>

<a href="../index.php">Back to Home</a>

</body>
</html>