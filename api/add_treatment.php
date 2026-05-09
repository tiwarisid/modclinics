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

    $patient_id = $_POST['patient_id'];
    $title = $_POST['title'];
    $diagnosis = $_POST['diagnosis'];
    $procedure_notes = $_POST['procedure_notes'];
    $prescribed_medicines = $_POST['prescribed_medicines'];
    $amount = $_POST['amount'];
    $amount_paid = $_POST['amount_paid'] ?? 0;
    $payment_status = $_POST['payment_status'];
    $next_followup_date = $_POST['next_followup_date'];

    $stmt = $pdo->prepare("
        INSERT INTO treatments (
            clinic_id,
            patient_id,
            title,
            diagnosis,
            procedure_notes,
            prescribed_medicines,
            amount,
            amount_paid,
            payment_status,
            next_followup_date
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_SESSION['clinic_id'],
        $patient_id,
        $title,
        $diagnosis,
        $procedure_notes,
        $prescribed_medicines,
        $amount,
        $amount_paid,
        $payment_status,
        $next_followup_date
    ]);

    echo json_encode([
        'success' => true
    ]);

} catch (Exception $e) {

    echo json_encode([
        'success' => false
    ]);
}