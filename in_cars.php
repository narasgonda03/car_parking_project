<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include 'db.php';

if (isset($_GET['delete_id'])) {
    $reg = $_GET['delete_id'];

    $fetch = $conn->prepare("SELECT * FROM parked_cars WHERE registration_number = ?");
    $fetch->bind_param("s", $reg);
    $fetch->execute();
    $result = $fetch->get_result();

    if ($result->num_rows > 0) {
        $car = $result->fetch_assoc();

        // Check if car already exists in out_parked_cars
        $check = $conn->prepare("SELECT * FROM out_parked_cars WHERE registration_number = ?");
        $check->bind_param("s", $car['registration_number']);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows == 0) {
            $insert = $conn->prepare("INSERT INTO out_parked_cars (registration_number, company, category, owner_name, contact, charges)
                                      VALUES (?, ?, ?, ?, ?, ?)");
            $insert->bind_param(
                "sssssi",
                $car['registration_number'],
                $car['company'],
                $car['category'],
                $car['owner_name'],
                $car['contact'],
                $car['charges']
            );
            $insert->execute();
        }

        $delete = $conn->prepare("DELETE FROM parked_cars WHERE registration_number = ?");
        $delete->bind_param("s", $reg);
        $delete->execute();
    }
}

$cars = mysqli_query($conn, "SELECT * FROM parked_cars");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Currently Parked Cars</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="css/in_cars.css">
</head>

<body>

    <h2 style="text-align: center;">Currently Parked Cars</h2>

    <?php if (mysqli_num_rows($cars) > 0): ?>
        <table class="styled-table" id="carsTable">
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
                            <a class="btn btn-print" href="print_receipt.php?id=<?= $car['id']; ?>" target="_blank">🖨 Print</a>
                            <a class="btn btn-remove" href="in_cars.php?delete_id=<?= urlencode($car['registration_number']); ?>" onclick="return confirm('Out this car?')">🗑 Out Car</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center;">No cars currently parked.</p>
    <?php endif; ?>

    <!-- jQuery & DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#carsTable').DataTable({
                "pageLength": 5
            });
        });
    </script>

</body>

</html>