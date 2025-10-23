<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $appointment_id = intval($_POST['id']);

    // Fetch appointment details
    $sql = "SELECT a.id, a.appointment_time, a.reason, a.status, s.first_name, s.last_name
            FROM appointments a
            JOIN students s ON a.student_id = s.id
            WHERE a.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc();
    $stmt->close();

    if ($appointment) {
        // Update status to Completed
        $update_sql = "UPDATE appointments SET status = 'Completed' WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $appointment_id);
        $update_stmt->execute();
        $update_stmt->close();

        // Insert into appointment_logs
        $student_name = trim($appointment['first_name'] . ' ' . $appointment['last_name']);
        $date = date('Y-m-d', strtotime($appointment['appointment_time']));
        $time = date('H:i:s', strtotime($appointment['appointment_time']));
        $reason = $appointment['reason'];
        $status = 'Completed';

        $insert_sql = "INSERT INTO appointment_logs (appointment_id, student_name, date, time, reason, status) VALUES (?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("isssss", $appointment_id, $student_name, $date, $time, $reason, $status);
        $insert_stmt->execute();
        $insert_stmt->close();

        echo json_encode(['success' => true, 'message' => 'Appointment marked as done and moved to logs']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Appointment not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
