<?php
// Database configuration details
$host     = "localhost";
$username = "root";       // Default XAMPP/WAMP username
$password = "";           // Default XAMPP/WAMP password (empty by default)
$dbname   = "electronics_db";

// Create MySQLi connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection status
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset to UTF-8 for proper character encoding
$conn->set_charset("utf8mb4");
?>