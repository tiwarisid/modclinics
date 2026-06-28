<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['clinic_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    echo json_encode([
        'success' => false,
        'error' => 'Unauthorized. Only doctors can manage treatments.'
    ]);
    exit;
}

try {

    $id = $_POST['id'] ?? null;
    if (!$id) throw new Exception("Treatment ID is missing.");

    $stmt = $pdo->prepare("
        UPDATE treatments
        SET
            treatment_date = ?,
            title = ?,
            clinical_notes = ?,
            amount = ?,
            amount_paid = ?,
            payment_status = ?,
            next_followup_date = ?
        WHERE id = ?
        AND clinic_id = ?
    ");

    $stmt->execute([
        !empty($_POST['treatment_date']) ? $_POST['treatment_date'] : date('Y-m-d H:i:s'),
        $_POST['title'] ?? '',
        $_POST['clinical_notes'] ?? '',
        $_POST['amount'] ?? 0,
        $_POST['amount_paid'] ?? 0,
        $_POST['payment_status'] ?? 'pending',
        !empty($_POST['next_followup_date']) ? $_POST['next_followup_date'] : null,
        $id,
        $_SESSION['clinic_id']
    ]);

    echo json_encode([
        'success' => true
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}