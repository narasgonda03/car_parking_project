<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
include 'header.php';
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <style>

    </style>
    <script>
        function toggleSubmenu() {
            const submenu = document.getElementById("carSubmenu");
            submenu.style.display = submenu.style.display === "flex" ? "none" : "flex";
        }
    </script>

    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <button><a href="admin_dashboard.php" target="contentFrame">Dashboard</a></button>
            <button><a href="add_slot.php" target="contentFrame">Add Parking Slot</a></button>

            <button onclick="toggleSubmenu()">Manage Cars ▾</button>
            <div class="submenu" id="carSubmenu">
                <button><a href="in_cars.php" target="contentFrame">In Cars</a></button>
                <button><a href="out-cars.php" target="contentFrame">Out Cars</a></button>
            </div>

            <button><a href="report_view.php" target="contentFrame">Report View</a></button>

            <button class="logout-button">
                <a href="index.php" onclick="retur confirm('Are you sure you want to logout?')">Logout</a>
            </button>
        </div>

        <!-- Main Content -->
        <div class="content">
            <iframe name="contentFrame" src="admin_dashboard.php"></iframe>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>

</html>