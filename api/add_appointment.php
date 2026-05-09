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
    $status = $_POST['status'] ?? 'scheduled';

    // Validate required fields
    if (!$patient_id || !$appointment_datetime) {
        echo json_encode([
            'success' => false,
            'error' => 'Patient and appointment time are required'
        ]);
        exit;
    }

    // Validate appointment datetime is not in the past
    $appointment_time = strtotime($appointment_datetime);
    $current_time = time();

    if ($appointment_time <= $current_time) {
        echo json_encode([
            'success' => false,
            'error' => 'Cannot schedule appointments in the past'
        ]);
        exit;
    }

    // Check if patient exists and belongs to this clinic
    $stmt = $pdo->prepare("SELECT id FROM patients WHERE id = ? AND clinic_id = ?");
    $stmt->execute([$patient_id, $_SESSION['clinic_id']]);
    if (!$stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'error' => 'Patient not found'
        ]);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO appointments (
            clinic_id,
            patient_id,
            appointment_datetime,
            status,
            notes
        )
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_SESSION['clinic_id'],
        $patient_id,
        $appointment_datetime,
        $status,
        $notes
    ]);

    echo json_encode([
        'success' => true,
        'id' => $pdo->lastInsertId()
    ]);
} catch (Exception $e) {

    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
