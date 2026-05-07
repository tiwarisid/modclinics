<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode([
        'success' => false
    ]);
    exit;
}

try {

    $patient_id = $_POST['patient_id'] ?? null;
    $appointment_datetime = $_POST['appointment_datetime'] ?? null;
    $notes = $_POST['notes'] ?? null;

    $stmt = $pdo->prepare("
        INSERT INTO appointments (
            clinic_id,
            patient_id,
            appointment_datetime,
            status,
            notes
        )
        VALUES (?, ?, ?, 'scheduled', ?)
    ");

    $stmt->execute([
        $_SESSION['clinic_id'],
        $patient_id,
        $appointment_datetime,
        $notes
    ]);

    echo json_encode([
        'success' => true,
        'id' => $pdo->lastInsertId()
    ]);

} catch (Exception $e) {

    echo json_encode([
        'success' => false
    ]);

}