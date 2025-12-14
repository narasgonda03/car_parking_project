<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo "No car selected.";
    exit();
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM parked_cars WHERE id = $id");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "Car not found.";
    exit();
}

$in_time = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Parking Receipt</title>
    <link rel="stylesheet" href="css/print_receipt.css">

    <script>
        function printPage() {
            window.print();
        }
    </script>
</head>

<body>

    <div class="receipt-container">
        <h2>Car Parking Receipt</h2>
        <table>
            <tr>
                <td class="label">Car Registration Number</td>
                <td><?= htmlspecialchars($row['registration_number']); ?></td>
                <td class="label">Car Company</td>
                <td><?= htmlspecialchars($row['company']); ?></td>
            </tr>
            <tr>
                <td class="label">Car Category</td>
                <td><?= htmlspecialchars($row['category']); ?></td>
                <td class="label">Charges</td>
                <td>₹<?= htmlspecialchars($row['charges']); ?></td>
            </tr>
            <tr>
                <td class="label">Owner Name</td>
                <td><?= htmlspecialchars($row['owner_name']); ?></td>
                <td class="label">Owner Contact</td>
                <td><?= htmlspecialchars($row['contact']); ?></td>
            </tr>
            <tr>
                <td class="label">Printed At</td>
                <td><?= $in_time; ?></td>
                <td class="label">Status</td>
                <td>Currently Parked</td>
            </tr>
        </table>

        <div class="print-icon">
            <p>Click below to print</p>
            <img src="https://cdn-icons-png.flaticon.com/512/60/60525.png" alt="Print" onclick="printPage()" title="Print Receipt">
        </div>
    </div>

</body>

</html>