<?php
// UPLOAD THIS FILE TO HOSTINGER public_html FOLDER
// THEN VISIT: www.your-website.com/test_connection_v2.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test V2</h1>";

// CREDENTIALS FROM SCREENSHOT
$db_host = 'localhost'; 
$db_user = 'u505554191_admin';       
$db_pass = 'Business8090';           
$db_name = 'u505554191_phpMyAdmin';  // The DB visible in your screenshot

echo "<p>Detailed Connection Attempt:</p>";
echo "<ul>";
echo "<li><b>Host:</b> $db_host</li>";
echo "<li><b>User:</b> $db_user</li>";
echo "<li><b>Database:</b> $db_name</li>";
echo "</ul>";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    echo "<h2 style='color:red'>CONNECTION FAILED</h2>";
    echo "<p><b>Error:</b> " . $conn->connect_error . "</p>";
    echo "<div style='background:#fee; padding:10px; border:1px solid red; margin-top:20px;'>";
    echo "<h3>POSSIBLE CAUSES:</h3>";
    echo "<ol>";
    echo "<li><b>User Permission:</b> The user '$db_user' might not have access to '$db_name'. Go to Hostinger > Databases and check the 'Current Databases' list. See if this user is assigned to this database.</li>";
    echo "<li><b>Wrong Password:</b> Double check 'Business8090'.</li>";
    echo "</ol>";
    echo "</div>";
} else {
    echo "<h2 style='color:green'>CONNECTION SUCCESSFUL!</h2>";
    
    // Check for enrollments table
    $result = $conn->query("SELECT count(*) as count FROM enrollments");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p style='color:green; font-weight:bold; font-size:1.2em;'>Found " . $row['count'] . " enrollments in the table!</p>";
        echo "<p>You should be able to login to the Admin Dashboard now.</p>";
    } else {
        echo "<p style='color:orange'>Connected, but table 'enrollments' not found or error: " . $conn->error . "</p>";
    }
}
?>
