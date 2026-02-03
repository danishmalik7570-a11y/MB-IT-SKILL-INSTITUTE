<?php
// UPLOAD THIS FILE TO HOSTINGER public_html FOLDER
// THEN VISIT: www.your-website.com/test_connection.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test</h1>";

// 1. Try to Connect
$db_host = 'localhost'; 
$db_user = 'u505554191_admin';   // CHECK THIS!
$db_pass = 'Business8090';       // CHECK THIS!
$db_name = 'u505554191_mb';      // CHECK THIS!

echo "<p>Attempting to connect with:</p>";
echo "<ul>";
echo "<li>Host: $db_host</li>";
echo "<li>User: $db_user</li>";
echo "<li>Db Name: $db_name</li>";
echo "</ul>";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    echo "<h2 style='color:red'>CONNECTION FAILED</h2>";
    echo "<p>Error Message: " . $conn->connect_error . "</p>";
    echo "<hr>";
    echo "<h3>Troubleshooting Tips:</h3>";
    echo "<ul>";
    echo "<li><b>Code 1045:</b> Wrong Username or Password.</li>";
    echo "<li><b>Code 1049:</b> Unknown Database (Wrong Database Name).</li>";
    echo "<li>Did you add the user to the database? (In Hostinger usually automatic)</li>";
    echo "</ul>";
} else {
    echo "<h2 style='color:green'>CONNECTION SUCCESSFUL!</h2>";
    echo "<p>The database credentials are correct.</p>";
    
    // 2. Check Table
    $result = $conn->query("SHOW TABLES LIKE 'enrollments'");
    if ($result->num_rows > 0) {
        echo "<p style='color:green'>Table 'enrollments' exists.</p>";
    } else {
        echo "<p style='color:orange'>Table 'enrollments' does NOT exist generally. Creating it now...</p>";
        // Try creating it
        $sql = "CREATE TABLE IF NOT EXISTS enrollments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            status ENUM('pending', 'contacted', 'enrolled', 'rejected') DEFAULT 'pending'
        )";
        if ($conn->query($sql) === TRUE) {
             echo "<p style='color:green'>Table 'enrollments' created successfully.</p>";
        } else {
             echo "<p style='color:red'>Error creating table: " . $conn->error . "</p>";
        }
    }
}
?>
