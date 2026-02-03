<?php
// Complete shielding
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 0); // Hide from browser

$log_file = __DIR__ . '/mail_log.txt';

header('Content-Type: application/json');

// Include dependencies
require_once 'vendor/autoload.php';
require_once 'db_connect.php';
require_once 'email_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
    // 1. Validate and Sanitize Input
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method.");
    }

    $name = isset($_POST['name']) ? trim($conn->real_escape_string($_POST['name'])) : '';
    $father_name = isset($_POST['father_name']) ? trim($conn->real_escape_string($_POST['father_name'])) : '';
    $cnic_bform = isset($_POST['cnic_bform']) ? trim($conn->real_escape_string($_POST['cnic_bform'])) : '';
    $email = isset($_POST['email']) ? trim($conn->real_escape_string($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? trim($conn->real_escape_string($_POST['phone'])) : '';
    $course = isset($_POST['course']) ? trim($conn->real_escape_string($_POST['course'])) : '';
    $message = isset($_POST['message']) ? trim($conn->real_escape_string($_POST['message'])) : '';

    if (empty($name) || empty($email) || empty($phone) || empty($course)) {
        throw new Exception("Please fill in all required fields.");
    }

    // 2. Insert into Database
    // We update the query to include father_name and cnic_bform
    $stmt = $conn->prepare("INSERT INTO enrollments (name, father_name, cnic_bform, email, phone, course, message, course_status, total_fees, paid_fees, remaining_fees, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', 0, 0, 0, 'pending')");
    $stmt->bind_param("sssssss", $name, $father_name, $cnic_bform, $email, $phone, $course, $message);
    
    if (!$stmt->execute()) {
        throw new Exception("Database error: " . $stmt->error);
    }

    // 3. Send Emails using PHPMailer
    $mail = new PHPMailer(true);
    $email_status = "Not attempted";

    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->Timeout    = 20;

        // Debugging
        $mail->SMTPDebug = 0; // Set to 0 for production

        // --- Email to Admin ---
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress(SMTP_USER);
        $mail->isHTML(true);
        $mail->Subject = "New Enrollment: $name ($course)";
        $mail->Body    = "<h2>New Enrollment</h2><p><b>Name:</b> $name</p><p><b>Email:</b> $email</p><p><b>Phone:</b> $phone</p><p><b>Course:</b> $course</p><p><b>Message:</b><br>$message</p>";
        $mail->send();

        // --- Send Confirmation to Student ---
        $mail->clearAddresses();
        $mail->addAddress($email);
        $mail->Subject = "Application Received - MB IT Skill Institute";
        $mail->Body    = "<h2>Hello $name,</h2><p>Thank you for choosing <b>MB IT Skill Institute</b>! We have received your application for <b>$course</b>.</p><p>Our team will contact you shortly.</p><p>Regards,<br><b>MB IT Skill Institute Team</b></p>";
        $mail->send();

        $email_status = "Success";
    } catch (\Exception $me) {
        $email_status = "Failed: " . $mail->ErrorInfo;
        file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] Mailer Error: " . $mail->ErrorInfo . "\n", FILE_APPEND);
    }

    // Clear output buffer to ensure clean JSON
    $accidental_output = ob_get_clean();
    if (!empty($accidental_output)) {
        file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] Accidental Output: " . $accidental_output . "\n", FILE_APPEND);
    }

    echo json_encode([
        'success' => true, 
        'message' => 'Application submitted successfully.',
        'email_debug_info' => $email_status
    ]);

} catch (Exception $e) {
    ob_end_clean();
    file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] Fatal Error: " . $e->getMessage() . "\n", FILE_APPEND);
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    if (isset($conn)) $conn->close();
}
?>
