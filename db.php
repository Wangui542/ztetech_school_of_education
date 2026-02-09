<?php
// Database configuration for Zetech School of Education
$host = 'localhost';
$username = 'root';
$password = '';  // Default XAMPP password is empty
$database = 'zetech_school_of_education';  // Your exact database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    // If connection fails, show error but don't stop the page
    error_log("Database connection failed: " . $conn->connect_error);
    $conn = null;  // Set to null so we know connection failed
}

// Set charset to UTF-8
if ($conn) {
    $conn->set_charset("utf8mb4");
}
?>