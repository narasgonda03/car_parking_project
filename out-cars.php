<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include 'db.php';

// Fetch exited cars
$cars = mysqli_query($conn, "SELECT * FROM out_parked_cars ORDER BY exit_time DESC");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Exited Cars</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="css/out_cars.css">
    <style>
        .btn-print {
            background-color: #28a745;
            color: white;
        }

        .btn-print:hover {
            background-color: #218838;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
            display: inline-block;
        }
    </style>
</head>

<body>

    <h2>Cars That Have Left</h2>

    <?php if (mysqli_num_rows($cars) > 0): ?>
        <table id="exitedCarsTable">
            <thead>
                <tr>
                    <th>Car Reg. No</th>
                    <th>Company</th>
                    <th>Category</th>
                    <th>Owner</th>
                    <th>Contact</th>
                    <th>Charges</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($car = mysqli_fetch_assoc($cars)): ?>
                    <tr>
                        <td><?= htmlspecialchars($car['registration_number']); ?></td>
                        <td><?= htmlspecialchars($car['company']); ?></td>
                        <td><?= htmlspecialchars($car['category']); ?></td>
                        <td><?= htmlspecialchars($car['owner_name']); ?></td>
                        <td><?= htmlspecialchars($car['contact']); ?></td>
                        <td>₹<?= htmlspecialchars($car['charges']); ?></td>
                        <td>
                            <a class="btn btn-print" href="oprint_receipt.php?id=<?= $car['id']; ?>" target="_blank">🖨 Print</a>
                        </td>

                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No exited cars found.</p>
    <?php endif; ?>

    <!-- jQuery + DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#exitedCarsTable').DataTable({
                "pageLength": 5 // Show 5 rows per page by default
            });
        });
    </script>

</body>

</html>