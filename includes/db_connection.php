<?php
// db_connection.php

$host = 'localhost';
$dbname = 'swarga_swara';
$username = 'root';
$password = '';

// Create mysqli connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("Database connection error.");
}

// Set UTF-8 charset
$conn->set_charset("utf8mb4");
?>
