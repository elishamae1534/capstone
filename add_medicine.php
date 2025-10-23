<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $dosage = $_POST['dosage'];
    $instructions = $_POST['instructions'];
    $quantity = $_POST['quantity'];
    $expiration_date = $_POST['expiration_date'];

    $stmt = $conn->prepare("
        INSERT INTO medications (name, dosage, instructions, quantity, expiration_date)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssds", $name, $dosage, $instructions, $quantity, $expiration_date);

    if ($stmt->execute()) {
        header("Location: medication_dashboard.php?success=1");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>
