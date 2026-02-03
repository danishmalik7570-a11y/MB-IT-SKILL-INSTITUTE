<?php
require_once 'auth.php';
require_once 'db_connect.php';

if (!isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'delete') {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM enrollments WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?msg=Deleted successfully');
    } else {
        header('Location: admin_dashboard.php?error=Delete failed');
    }
}

if ($action === 'update_status') {
    $id = intval($_POST['id']);
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE enrollments SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?msg=Status updated');
    } else {
        header('Location: admin_dashboard.php?error=Update failed');
    }
}

if ($action === 'update_fees') {
    $id = intval($_POST['id']);
    $total = floatval($_POST['total_fees']);
    $paid = floatval($_POST['paid_fees']);
    $remaining = $total - $paid;

    $stmt = $conn->prepare("UPDATE enrollments SET total_fees = ?, paid_fees = ?, remaining_fees = ? WHERE id = ?");
    $stmt->bind_param("dddi", $total, $paid, $remaining, $id);
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?msg=Fees updated');
    } else {
        header('Location: admin_dashboard.php?error=Fee update failed');
    }
}

if ($action === 'manual_add') {
    $name = $_POST['name'];
    $father_name = $_POST['father_name'];
    $cnic_bform = $_POST['cnic_bform'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $course_status = $_POST['course_status'];
    $total = floatval($_POST['total_fees']);
    $paid = floatval($_POST['paid_fees']);
    $remaining = $total - $paid;
    $status = 'enrolled';

    $stmt = $conn->prepare("INSERT INTO enrollments (name, father_name, cnic_bform, email, phone, course, course_status, total_fees, paid_fees, remaining_fees, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssddds", $name, $father_name, $cnic_bform, $email, $phone, $course, $course_status, $total, $paid, $remaining, $status);
    
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?msg=Student added manually');
    } else {
        header('Location: admin_dashboard.php?error=Failed to add student');
    }
}

if ($action === 'edit_student') {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $father_name = $_POST['father_name'];
    $cnic_bform = $_POST['cnic_bform'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $course_status = $_POST['course_status'];

    $stmt = $conn->prepare("UPDATE enrollments SET name = ?, father_name = ?, cnic_bform = ?, email = ?, phone = ?, course = ?, course_status = ? WHERE id = ?");
    $stmt->bind_param("sssssssi", $name, $father_name, $cnic_bform, $email, $phone, $course, $course_status, $id);
    
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?msg=Student details updated');
    } else {
        header('Location: admin_dashboard.php?error=Failed to update student');
    }
}
?>
