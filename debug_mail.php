<?php
// CRITICAL: NO OUTPUT BEFORE THIS
error_reporting(E_ALL);
ini_set('display_errors', 1); // Temporarily turn on to see fatal errors

// Include dependencies
require_once 'vendor/autoload.php';
require_once 'db_connect.php';
require_once 'email_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 1. Validate Input
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

$name = isset($_POST['name']) ? $_POST['name'] : 'Test';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
$course = isset($_POST['course']) ? $_POST['course'] : '';
$message = isset($_POST['message']) ? $_POST['message'] : '';

echo " --- Starting Process --- <br>";

try {
    // 2. Insert into Database
    $stmt = $conn->prepare("INSERT INTO enrollments (name, email, phone, course, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $course, $message);
    $stmt->execute();
    echo "1. Database Insert: SUCCESS <br>";

    // 3. PHPMailer
    $mail = new PHPMailer(true);
    echo "2. PHPMailer Instance: CREATED <br>";

    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->Timeout    = 10;
    
    echo "3. SMTP Config: DONE <br>";

    $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
    $mail->addAddress(SMTP_USER);
    $mail->isHTML(true);
    $mail->Subject = "Test Enrollment";
    $mail->Body    = "This is a test";
    
    echo "4. Attempting to Send... <br>";
    $mail->send();
    echo "5. Email: SENT SUCCESSFULLY <br>";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "<br>";
    if(isset($mail)) echo "Mailer Error: " . $mail->ErrorInfo;
}
?>
