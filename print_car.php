<?php
if (!isset($_GET['reg'])) {
    echo "No registration number provided.";
    exit();
}

$reg = $_GET['reg'];

$conn = new mysqli("localhost", "root", "", "car_parking");
if ($conn->connect_error) {
    die("DB Error");
}

$stmt = $conn->prepare("SELECT * FROM parked_cars WHERE registration_number = ?");
$stmt->bind_param("s", $reg);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "No car found with registration number: " . htmlspecialchars($reg);
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Car Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px;
            font-size: 16px;
        }

        .label {
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none;
            }
        }

        .print-btn {
            margin-top: 30px;
            text-align: center;
        }

        button {
            padding: 10px 20px;
            font-size: 16px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1a242f;
        }
    </style>
</head>
<body>
    <h2>Car Parking Receipt</h2>
    <table>
        <tr><td class="label">Registration Number</td><td><?= htmlspecialchars($row['registration_number']) ?></td></tr>
        <tr><td class="label">Owner Name</td><td><?= htmlspecialchars($row['owner_name']) ?></td></tr>
        <tr><td class="label">Company</td><td><?= htmlspecialchars($row['company']) ?></td></tr>
        <tr><td class="label">Category</td><td><?= htmlspecialchars($row['category']) ?></td></tr>
        <tr><td class="label">Entry Time</td><td><?= htmlspecialchars($row['entry_time']) ?></td></tr>
    </table>

    <div class="print-btn no-print">
        <button onclick="window.print()">Print this page</button>
    </div>
</body>
</html>
