<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include 'db.php';

if (!isset($_GET['id'])) {
    echo "Invalid request.";
    exit();
}

$id = $_GET['id'];

// SQL query to fetch car details along with entry and exit time
// SQL query to fetch car details along with entry and exit time from different tables
$sql = "SELECT 
            o.registration_number,
            o.company,
            o.category,
            o.owner_name,
            o.contact,
            o.exit_time,
            p.entry_time,
            o.charges 
        FROM out_parked_cars o
        left JOIN parked_cars p ON o.registration_number = p.registration_number
        WHERE o.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "No record found.";
    exit();
}

$car = $result->fetch_assoc();

// Format the exit and entry times
$exit_time = !empty($car['exit_time']) ? date("d-m-Y h:i A", strtotime($car['exit_time'])) : 'No exit time available';
$entry_time = !empty($car['entry_time']) ? date("d-m-Y h:i A", strtotime($car['entry_time'])) : 'No entry time available';

?>

<!DOCTYPE html>
<html>

<head>
    <title>Print Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            line-height: 1.6;
        }

        .receipt-box {
            border: 2px dashed #333;
            padding: 20px;
            max-width: 600px;
            margin: auto;
        }

        h2 {
            text-align: center;
        }

        .details {
            margin-top: 20px;
        }

        .details td {
            padding: 5px 10px;
        }

        .print-btn {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }

        button {
            padding: 10px 20px;
            font-weight: bold;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="receipt-box">
        <h2>Car Parking Receipt</h2>
        <table class="details">
            <tr>
                <td><strong>Car Reg. No:</strong></td>
                <td><?= htmlspecialchars($car['registration_number']); ?></td>
            </tr>
            <tr>
                <td><strong>Company:</strong></td>
                <td><?= htmlspecialchars($car['company']); ?></td>
            </tr>
            <tr>
                <td><strong>Category:</strong></td>
                <td><?= htmlspecialchars($car['category']); ?></td>
            </tr>
            <tr>
                <td><strong>Owner:</strong></td>
                <td><?= htmlspecialchars($car['owner_name']); ?></td>
            </tr>
            <tr>
                <td><strong>Contact:</strong></td>
                <td><?= htmlspecialchars($car['contact']); ?></td>
            </tr>
            <tr>
                <td><strong>Out Time:</strong></td>
                <td><?= $exit_time; ?></td>
            </tr>
            <tr>
                <td><strong>Total Charges:</strong></td>
                <td>₹<?= htmlspecialchars($car['charges']); ?></td>
            </tr>
        </table>

        <div class="print-btn">
            <button onclick="window.print()">🖨 Print Receipt</button>
        </div>
    </div>

</body>

</html>