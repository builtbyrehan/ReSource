
<?php
// Name: Muhammad Rehan
// Registration Number: S3F23UBSCS023
// Roll Number: 023
// Project: ReSource
// Assignment 1 - Question 2

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: project_form.html");
    exit;
}

$customer_name = $_POST["customer_name"] ?? "";
$email = $_POST["email"] ?? "";
$pickup_address = $_POST["pickup_address"] ?? "";
$primary_material = $_POST["primary_material"] ?? "";
$materials = $_POST["materials"] ?? [];
$pickup_time = $_POST["pickup_time"] ?? "";
$roll_number = $_POST["roll_number"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReSource | Pickup Request</title>
</head>

<body>

    <header>
        <h1>ReSource</h1>
        <h2>Recovering Resources. Creating Value.</h2>
    </header>

    <hr>

    <h2>Pickup Request Details</h2>

    <p>Your pickup request information has been received successfully.</p>

    <p>
        <strong>Customer Name:</strong>
        <?php echo htmlspecialchars($customer_name); ?>
    </p>

    <p>
        <strong>Email Address:</strong>
        <?php echo htmlspecialchars($email); ?>
    </p>

    <p>
        <strong>Pickup Address:</strong>
        <?php echo htmlspecialchars($pickup_address); ?>
    </p>

    <p>
        <strong>Primary Scrap Material:</strong>
        <?php echo htmlspecialchars($primary_material); ?>
    </p>

    <p>
        <strong>Selected Scrap Materials:</strong>
        <?php echo htmlspecialchars(implode(", ", $materials)); ?>
    </p>

    <p>
        <strong>Preferred Pickup Time:</strong>
        <?php echo htmlspecialchars($pickup_time); ?>
    </p>

    <p>
        <strong>Roll Number:</strong>
        <?php echo htmlspecialchars($roll_number); ?>
    </p>

    <p>
        <strong>Submission Method:</strong> POST
    </p>

    <p><a href="project_form.html">Back to Pickup Form</a></p>
    <p><a href="index.html">Return to Home Page</a></p>

    <hr>

    <footer>
        <p>Waste &rarr; Resources &rarr; Value</p>
        <p>&copy; 2026 ReSource. All rights reserved.</p>
    </footer>

</body>

</html>
