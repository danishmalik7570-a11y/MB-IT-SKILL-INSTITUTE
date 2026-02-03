<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'mb_institute';

$conn = new mysqli($db_host, $db_user, $db_pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$conn->query("CREATE DATABASE IF NOT EXISTS $db_name");
$conn->select_db($db_name);

// Create table if not exists with essential columns
$table_query = "CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    course VARCHAR(100) NOT NULL,
    message TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($table_query);

// Add 'status' column if it doesn't exist
$check_column = $conn->query("SHOW COLUMNS FROM enrollments LIKE 'status'");
if ($check_column->num_rows == 0) {
    $conn->query("ALTER TABLE enrollments ADD COLUMN status ENUM('pending', 'contacted', 'enrolled', 'rejected') DEFAULT 'pending' AFTER message");
}

// Add fee columns if they don't exist
$check_fees = $conn->query("SHOW COLUMNS FROM enrollments LIKE 'total_fees'");
if ($check_fees->num_rows == 0) {
    $conn->query("ALTER TABLE enrollments ADD COLUMN total_fees DECIMAL(10,2) DEFAULT 0.00 AFTER status");
    $conn->query("ALTER TABLE enrollments ADD COLUMN paid_fees DECIMAL(10,2) DEFAULT 0.00 AFTER total_fees");
    $conn->query("ALTER TABLE enrollments ADD COLUMN remaining_fees DECIMAL(10,2) DEFAULT 0.00 AFTER paid_fees");
}

// Add student details columns if they don't exist
$check_details = $conn->query("SHOW COLUMNS FROM enrollments LIKE 'father_name'");
if ($check_details->num_rows == 0) {
    $conn->query("ALTER TABLE enrollments ADD COLUMN father_name VARCHAR(100) DEFAULT '' AFTER name");
    $conn->query("ALTER TABLE enrollments ADD COLUMN cnic_bform VARCHAR(20) DEFAULT '' AFTER father_name");
    $conn->query("ALTER TABLE enrollments ADD COLUMN course_status ENUM('pending', 'in-progress', 'completed') DEFAULT 'pending' AFTER course");
}
?>
