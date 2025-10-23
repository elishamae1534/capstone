<?php
session_start();
require_once 'db.php';

$action = $_POST['action'] ?? 'update';

$student_id = $_POST['student_id'] ?? '';
$student_name = $_POST['student_name'] ?? '';
$course = $_POST['course'] ?? '';
$reason = $_POST['reason'] ?? '';
$action_taken = $_POST['action_taken'] ?? '';
$med_id = $_POST['med_id'] ?? '';
$dosage = $_POST['dosage'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$visit_date = $_POST['visit_date'] ?? '';
$location = $_POST['location'] ?? '';

// Convert visit_date to MySQL datetime format if set
if (!empty($visit_date)) {
    $visit_date = date('Y-m-d H:i:s', strtotime($visit_date));
}

if ($action === 'add') {
    $stmt = $conn->prepare("INSERT INTO student_visits (student_id, student_name, course, reason, action_taken, med_id, dosage, quantity, visit_date, location) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", $student_id, $student_name, $course, $reason, $action_taken, $med_id, $dosage, $quantity, $visit_date, $location);
    $stmt->execute();
} else {
    $id = $_POST['id'] ?? 0;
    $stmt = $conn->prepare("UPDATE student_visits SET student_id=?, student_name=?, course=?, reason=?, action_taken=?, med_id=?, dosage=?, quantity=?, visit_date=?, location=? WHERE id=?");
    $stmt->bind_param("ssssssssssi", $student_id, $student_name, $course, $reason, $action_taken, $med_id, $dosage, $quantity, $visit_date, $location, $id);
    $stmt->execute();
}

header("Location: student_visitlogs.php");
exit;
?>
