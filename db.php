<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "realestate_db";
$port = 3307;   // CRITICAL FIX

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
