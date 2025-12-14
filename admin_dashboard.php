<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include 'db.php';

$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));
$last7 = date('Y-m-d', strtotime('-6 days'));

$todays_entries = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS count FROM parked_cars WHERE DATE(entry_time) = CURDATE()"
))['count'];

$yesterdays_entries = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS count FROM parked_cars WHERE DATE(entry_time) = '$yesterday'"
))['count'];

$last_7_days_entries = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS count FROM parked_cars WHERE DATE(entry_time) BETWEEN '$last7' AND '$today'"
))['count'];

$total_entries = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS count FROM parked_cars"
))['count'];

$total_income = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT SUM(charges) AS total FROM parked_cars"
))['total'] ?? 0;

$total_exits = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS count FROM out_parked_cars"
))['count'];

$current_parked = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS count FROM parked_cars"
))['count'];
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/ad_dash.css">
</head>

<body>
    <div class="dashboard-container">
        <div class="dashboard-box">
            <div class="icon green">🚚</div>
            <div class="text">
                <h3>Today's Car Entries</h3>
                <p><?php echo $todays_entries; ?></p>
            </div>
        </div>
        <div class="dashboard-box">
            <div class="icon purple">🚙</div>
            <div class="text">
                <h3>Yesterday's Car Entries</h3>
                <p><?php echo $yesterdays_entries; ?></p>
            </div>
        </div>
        <div class="dashboard-box">
            <div class="icon blue">📅</div>
            <div class="text">
                <h3>Last 7 Days Car Entries</h3>
                <p><?php echo $last_7_days_entries; ?></p>
            </div>
        </div>
        <div class="dashboard-box">
            <div class="icon red">🚐</div>
            <div class="text">
                <h3>Total Cars Entries</h3>
                <p><?php echo $total_entries; ?></p>
            </div>
        </div>
        <div class="dashboard-box">
            <div class="icon orange">💰💰</div>
            <div class="text">
                <h3>Total Income</h3>
                <p>₹<?php echo number_format($total_income); ?></p>
            </div>
        </div>
        <div class="dashboard-box">
            <div class="icon blue">📤</div>
            <div class="text">
                <h3>Total Exits</h3>
                <p><?php echo $total_exits; ?></p>
            </div>
        </div>
        <div class="dashboard-box">
            <div class="icon cyan">🅿️</div>
            <div class="text">
                <h3>Currently Parked</h3>
                <p><?php echo $current_parked; ?></p>
            </div>
        </div>
    </div>
</body>

</html>