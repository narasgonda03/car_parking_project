<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Parking System</title>
    <link rel="icon" href="images/car-logo.png"> <!-- Replace with your icon path -->
    <link rel="stylesheet" href="style.css"> <!-- External CSS -->
    <style>
        /* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #1abc9c;
    color: white;
}

/* Navigation Bar */
.navbar {
    background-color: #2c3e50;
    padding: 20px 30px;
     display: flex;
    justify-content: space-between;
    align-items: center;
} 

.logo {
    font-size: 20px;
    font-weight: bold;
}

.nav-links a {
    color: white;
    margin-left: 20px;
    text-decoration: none;
    font-weight: bold;
    text-transform: uppercase;
}

 .nav-links a:hover {
    text-decoration: underline;
} 

/* Main Section */
.main-section {
    text-align: center;
    padding: 80px 20px;
}

.parking-icon {
    width: 150px;
    height: auto;
    margin-bottom: 30px;
}

h1 {
    font-size: 36px;
    margin-bottom: 10px;
    font-weight: bold;
}

.divider {
    font-size: 24px;
    margin-top: 10px;
}

/* Footer */
.footer {
    background-color: #2c3e50;
    padding: 15px;
    text-align: center;
    position: fixed;
    width: 100%;
    bottom: 0;
}

    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="logo">CAR PARKING  SYSTEM</div>
        <div class="nav-links">
            <a href="admin_login.php">ADMIN</a>
            <a href="user_login.php">USERS</a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-section">
        <img src="images/car-logo.png" alt="Parking Icon" class="parking-icon">
        <h1>CAR PARKING MANAGEMENT SYSTEM</h1>
        <div class="divider">&#9733;</div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        &copy; 2025 Car Parking System. All rights reserved.
    </footer>
</body>
</html>
