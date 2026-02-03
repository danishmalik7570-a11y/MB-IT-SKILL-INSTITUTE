<?php
// HOSTINGER LIVE DATABASE CONNECTION
// Copy all this code into the db_connect.php file on your Hostinger File Manager

$db_host = 'localhost'; 
$db_user = 'muneezabilal';   // Your Hostinger Username
$db_pass = 'Business@8090';       // Your Hostinger Password
$db_name = 'u505554191_mb';      // Your Hostinger Database Name

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists (Usually invalid on shared hosting, but harmless)
// $conn->query("CREATE DATABASE IF NOT EXISTS $db_name");
// $conn->select_db($db_name);

// Create table if not exists with essential columns
$table_query = "CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    father_name VARCHAR(100) DEFAULT '',
    cnic_bform VARCHAR(20) DEFAULT '',
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    course VARCHAR(100) NOT NULL,
    course_status ENUM('pending', 'in-progress', 'completed') DEFAULT 'pending',
    message TEXT,
    status ENUM('pending', 'contacted', 'enrolled', 'rejected') DEFAULT 'pending',
    total_fees DECIMAL(10,2) DEFAULT 0.00,
    paid_fees DECIMAL(10,2) DEFAULT 0.00,
    remaining_fees DECIMAL(10,2) DEFAULT 0.00,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create the table effectively
$conn->query($table_query);
?>
