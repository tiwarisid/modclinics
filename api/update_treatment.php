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

    $id = $_POST['id'];

    $stmt = $pdo->prepare("
        UPDATE treatments
        SET
            title = ?,
            diagnosis = ?,
            procedure_notes = ?,
            prescribed_medicines = ?,
            amount = ?,
            amount_paid = ?,
            payment_status = ?,
            next_followup_date = ?
        WHERE id = ?
        AND clinic_id = ?
    ");

    $stmt->execute([
        $_POST['title'],
        $_POST['diagnosis'],
        $_POST['procedure_notes'],
        $_POST['prescribed_medicines'],
        $_POST['amount'],
        $_POST['amount_paid'] ?? 0,
        $_POST['payment_status'],
        $_POST['next_followup_date'],
        $id,
        $_SESSION['clinic_id']
    ]);

    echo json_encode([
        'success' => true
    ]);

} catch (Exception $e) {

    echo json_encode([
        'success' => false
    ]);
}