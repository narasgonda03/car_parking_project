<?php
session_start();
include 'db.php'; // Ensure this file connects to your database

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Simple validation query (use password_hash in production)
    $query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Admin Credentials');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <header>
        Car Parking Management System
    </header>

    <div class="container">
        <!-- Login Form -->
        <div class="login-box">
            <img src="images/car-logo.png" alt="Car Logo" class="logo">
            <form method="post">
                <h2>Admin Login</h2>
                <label for="username">Username:</label><br>
                <input type="text" id="username" name="username" required><br>

                <label for="password">Password:</label><br>
                <input type="password" id="password" name="password" required><br>

                <input type="submit" value="Login">
            </form>
        </div>

        <!-- Car Image -->
        <div class="car-image">
            <img src="images/car-banner.jpeg" alt="Car Image">
        </div>
    </div>

    <footer>
        &copy; 2025 Car Parking System. All rights reserved.
    </footer>
</body>

</html>