<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $dosage = $_POST['dosage'];
    $instructions = $_POST['instructions'];
    $quantity = $_POST['quantity'];
    $expiration_date = $_POST['expiration_date'];

    if ($conn) {
        $sql = "UPDATE medications SET name = ?, dosage = ?, instructions = ?, quantity = ?, expiration_date = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssisi", $name, $dosage, $instructions, $quantity, $expiration_date, $id);
        if ($stmt->execute()) {
            header("Location: medication_dashboard.php");
            exit();
        } else {
            echo "Error updating medicine: " . $conn->error;
        }
        $stmt->close();
    } else {
        echo "Database connection failed.";
    }
    $conn->close();
}
?>
