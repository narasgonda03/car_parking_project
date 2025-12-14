<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['users'])) {
    header("Location: user_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .header {
            background-color: #34495e;
            color: white;
            padding: 15px 20px;
            text-align: center;
            font-size: 20px;
        }
        .dashboard {
            display: flex;
            height: calc(100vh - 100px); /* Header 50px + Footer 50px */
        }
        .sidebar {
            width: 220px;
            background-color: #2c3e50;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
        }
        .sidebar button {
            background-color: transparent;
            border: none;
            color: white;
            text-align: left;
            padding: 15px 20px;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
        }
        .sidebar button:hover {
            background-color: #34495e;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            width: 100%;
        }
        .logout-button {
            background-color: #c0392b;
        }
        .logout-button:hover {
            background-color: #e74c3c;
        }
        .content {
            flex: 1;
            background-color: #f4f4f4;
        }
        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        .footer {
            background-color: #34495e;
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 14px;
        }
    </style>
    <script>
        function loadPage(page) {
            const iframe = document.getElementById("contentFrame");
            if (page === 'dashboard') {
                iframe.src = "user_welcome.php";
            } else if (page === 'viewcars') {
                iframe.src = "user_viewcars.php";
            }
        }
        window.onload = () => loadPage('dashboard');
    </script>
</head>
<body>

    <div class="header">
        Car Parking System - Welcome, <?php echo htmlspecialchars($_SESSION['users']); ?>
    </div>

    <div class="dashboard">
        <div class="sidebar">
            <button onclick="loadPage('dashboard')">Dashboard</button>
            <button onclick="loadPage('viewcars')">View Cars</button>
            <button class="logout-button">
                <a href="index.php" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
            </button>
        </div>
        <div class="content">
            <iframe id="contentFrame" name="contentFrame"></iframe>
        </div>
    </div>

    <div class="footer">
        &copy; <?php echo date("Y"); ?> Car Parking Management System. All rights reserved.
    </div>

</body>
</html>
