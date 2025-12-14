<?php
session_start();
if (!isset($_SESSION['register_number'])) {
    echo "Unauthorized access";
    exit();
}

$conn = new mysqli("localhost", "root", "", "car_parking");
if ($conn->connect_error) {
    die("DB Error");
}

$username = $_SESSION['register_number'];

$stmt = $conn->prepare("SELECT registration_number, company, category, entry_time FROM parked_cars WHERE registration_number = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Parked Cars</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7f9;
            padding: 30px;
            margin: 0;
        }

        h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 25px;
        }

        .car-table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
        }

        .car-table th, .car-table td {
            padding: 14px 18px;
            text-align: center;
        }

        .car-table th {
            background-color: #3498db;
            color: #ffffff;
            font-size: 16px;
            text-transform: uppercase;
        }

        .car-table tr:nth-child(even) {
            background-color: #ecf0f1;
        }

        .car-table tr:hover {
            background-color: #d0e6f7;
            transition: 0.2s ease-in-out;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .btn {
            padding: 6px 12px;
            font-size: 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.2s ease-in-out;
            text-decoration: none;
            color: #fff;
        }

        .btn-view {
            background-color: #2ecc71;
        }

        .btn-view:hover {
            background-color: #27ae60;
        }

        .btn-print {
            background-color: #e67e22;
        }

        .btn-print:hover {
            background-color: #d35400;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Your Parked Car Details</h2>
        <table class="car-table">
            <tr>
                <th>Registration Number</th>
                <th>Company</th>
                <th>Category</th>
                <th>Entry Time</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['registration_number']) ?></td>
                    <td><?= htmlspecialchars($row['company']) ?></td>
                    <td><?= htmlspecialchars($row['category']) ?></td>
                    <td><?= htmlspecialchars($row['entry_time']) ?></td>
                    <td>
                        <a href="view_car.php?reg=<?= urlencode($row['registration_number']) ?>" class="btn btn-view">View</a>
                        
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
