<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "root", "car_parking");
if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}

$register_number = $_POST['register_number'];
$sql = "SELECT * FROM parked_cars WHERE registration_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $register_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $_SESSION['users'] = $row['owner_name']; // 👈 dashboard वर वापरणार
    $_SESSION['register_number'] = $register_number;
    header("Location: user_dashboard.php");
    exit();
} else {
    echo "<script>
        alert('Registration number doesn’t exist!');
        window.location.href = 'user_login.php';
    </script>";
}
?>
