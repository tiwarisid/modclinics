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