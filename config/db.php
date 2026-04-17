<?php
$host = "localhost";
$user = "root";
$pass = ""; // change if you set password
$dbname = "hospital_db";
$port = 3307; // 🔥 IMPORTANT

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>
