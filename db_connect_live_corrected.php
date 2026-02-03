<?php
// HOSTINGER LIVE DATABASE CONNECTION - CORRECTED
// Copy all this code into the db_connect.php file on your Hostinger File Manager

$db_host = 'localhost'; 
$db_user = 'muneezabilal';       // Your Hostinger Username
$db_pass = 'Business@8090';           // Your Hostinger Password
$db_name = 'u505554191_phpMyAdmin';  // FROM YOUR SCREENSHOT (This is where you imported the data)

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
