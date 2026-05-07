<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

try {

    $stmt = $pdo->prepare("
        DELETE FROM appointments
        WHERE id = ?
        AND clinic_id = ?
    ");

    $stmt->execute([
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