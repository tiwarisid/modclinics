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

    $id = $_POST['id'];

    $stmt = $pdo->prepare("
        DELETE FROM treatments
        WHERE id = ?
        AND clinic_id = ?
    ");

    $stmt->execute([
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