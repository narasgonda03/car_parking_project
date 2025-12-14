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
    <title>Car Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            padding: 30px;
        }
        .card {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #2c3e50;
        }
        table {
            width: 100%;
            margin-top: 20px;
        }
        td {
            padding: 8px 12px;
        }
        .label {
            font-weight: bold;
            color: #333;
            width: 40%;
        }
        .btn-print {
            display: block;
            width: 100%;
            margin-top: 30px;
            text-align: center;
            padding: 10px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .btn-print:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Car Details</h2>
        <table>
            <tr><td class="label">Registration Number</td><td><?= htmlspecialchars($row['registration_number']) ?></td></tr>
            <tr><td class="label">Owner Name</td><td><?= htmlspecialchars($row['owner_name']) ?></td></tr>
            <tr><td class="label">Company</td><td><?= htmlspecialchars($row['company']) ?></td></tr>
            <tr><td class="label">Category</td><td><?= htmlspecialchars($row['category']) ?></td></tr>
            <tr><td class="label">Entry Time</td><td><?= htmlspecialchars($row['entry_time']) ?></td></tr>
        </table>

        <a class="btn-print" href="print_car.php?reg=<?= urlencode($row['registration_number']) ?>" target="_blank">Print Details</a>
    </div>
</body>
</html>
