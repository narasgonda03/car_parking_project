<?php
session_start();
if (!isset($_SESSION['users'])) {
    echo "Unauthorized access";
    exit();
}
$username = htmlspecialchars($_SESSION['users']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Car Parking Dashboard</title>
</head>
<body>
    <h2>Welcome, <?php echo $username; ?>!</h2>
    <p>This is your Car Parking Dashboard.</p>

   
</body>
</html>
