<?php
// Database connection settings
$host = "localhost"; // or your DB host
$user = "root";
$password = "";
$database = "peersiswa";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>