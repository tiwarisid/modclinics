<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

try {

    $stmt = $pdo->prepare("
        UPDATE appointments
        SET
            appointment_datetime = ?,
            status = ?,
            notes = ?
        WHERE id = ?
        AND clinic_id = ?
    ");

    $stmt->execute([
        $_POST['appointment_datetime'],
        $_POST['status'],
        $_POST['notes'],
        $_POST['id'],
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