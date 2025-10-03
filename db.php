<?php
// Database configuration
$host = "localhost";         // Usually localhost
$db_name = "crm_db";         // Your database name
$username = "root";          // MySQL username
$password = "";              // MySQL password (empty for XAMPP by default)

// Create database connection
$conn = mysqli_connect($host, $username, $password, $db_name);

// Check connection
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: set charset to avoid encoding issues
mysqli_set_charset($conn, "utf8");
?>
