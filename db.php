<?php
$conn = new mysqli("localhost", "root", "", "car_parking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
