
<?php
// Name: Muhammad Rehan
// Registration Number: S3F23UBSCS023
// Roll Number: 023
// Project Name: ReSource
// Course: Web Programming (CASE-2163)
// Assignment 1 - Question 3

// Set local timezone
date_default_timezone_set("Asia/Karachi");

// Scrap material rates per kilogram
$newspaper = 40;
$cardboard = 30;
$plastic_bottles = 80;
$iron = 100;
$aluminium = 350;
$copper = 1800;

// Calculate total scrap value
$subtotal = $newspaper + $cardboard + $plastic_bottles
          + $iron + $aluminium + $copper;

// Roll-number-based handling charge
$roll_number = "023";
$last_two_digits = (int) substr($roll_number, -2);
$handling_rate = 25;
$handling_charge = $last_two_digits * $handling_rate;

// Calculate grand total
$grand_total = $subtotal + $handling_charge;

// Generate current date
$current_date = date("d F Y");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReSource | Scrap Quotation</title>
</head>

<body>

    <header>
        <h1>ReSource</h1>
        <h2>Recovering Resources. Creating Value.</h2>
    </header>

    <nav>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="index.html#scrap-rates">Scrap Rates</a></li>
            <li><a href="services.html">Materials &amp; Services</a></li>
            <li><a href="gallery.html">Gallery</a></li>
            <li><a href="project_form.html">Book Pickup</a></li>
            <li><a href="quote.php">Get Quotation</a></li>
        </ul>
    </nav>

    <hr>

    <main>

        <h2>Scrap Collection Quotation</h2>

        <p>
            This quotation provides the estimated acquisition
            cost of recyclable household materials, including
            the collection handling charge.
        </p>

        <p>
            <strong>Quotation Date:</strong>
            <?php echo $current_date; ?>
        </p>

        <p>
            <strong>Roll Number:</strong>
            <?php echo $roll_number; ?>
        </p>

        <p>
            This sample quotation assumes one kilogram
            of each recyclable material.
        </p>

        <table>

            <caption>ReSource Scrap Collection Estimate</caption>

            <thead>
                <tr>
                    <th scope="col">Material</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Amount (Rs.)</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>Newspaper</td>
                    <td>1 kg</td>
                    <td><?php echo $newspaper; ?></td>
                </tr>

                <tr>
                    <td>Cardboard</td>
                    <td>1 kg</td>
                    <td><?php echo $cardboard; ?></td>
                </tr>

                <tr>
                    <td>Plastic Bottles</td>
                    <td>1 kg</td>
                    <td><?php echo $plastic_bottles; ?></td>
                </tr>

                <tr>
                    <td>Iron</td>
                    <td>1 kg</td>
                    <td><?php echo $iron; ?></td>
                </tr>

                <tr>
                    <td>Aluminium</td>
                    <td>1 kg</td>
                    <td><?php echo $aluminium; ?></td>
                </tr>

                <tr>
                    <td>Copper</td>
                    <td>1 kg</td>
                    <td><?php echo $copper; ?></td>
                </tr>

            </tbody>

            <tfoot>

                <tr>
                    <th colspan="2">Subtotal</th>
                    <td><?php echo $subtotal; ?></td>
                </tr>

                <tr>
                    <th colspan="2">
                        Handling Charge
                        (<?php echo $last_two_digits; ?>
                        &times;
                        <?php echo $handling_rate; ?>)
                    </th>
                    <td><?php echo $handling_charge; ?></td>
                </tr>

                <tr>
                    <th colspan="2">Grand Total</th>
                    <td><?php echo $grand_total; ?></td>
                </tr>

            </tfoot>

        </table>

        <p>
            <strong>Note:</strong>
            This is an illustrative quotation. Actual scrap
            prices may vary according to market rates,
            material condition and collected weight.
        </p>

        <p>
            <a href="project_form.html">Book a Scrap Pickup</a>
        </p>

    </main>

    <hr>

    <footer>
        <p>Waste &rarr; Resources &rarr; Value</p>
        <p>&copy; 2026 ReSource. All rights reserved.</p>
    </footer>

</body>

</html>
