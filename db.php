<?php
/**
 * db.php - Database Connection File
 * This file handles the connection to the MySQL database using MySQLi.
 */

// Database configuration
// Default XAMPP settings: host='localhost', user='root', password='', database='mechanic_db'
$host = "localhost";
$username = "root";
$password = "";
$database = "mechanic_db";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    // In a production environment, you might want to log this error instead of echoing it
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for better character support
$conn->set_charset("utf8mb4");
?>
