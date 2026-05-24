<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['clinic_id']) || !isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            t.*, 
            p.full_name AS patient_name 
        FROM treatments t
        JOIN patients p ON t.patient_id = p.id
        WHERE t.id = ? AND t.clinic_id = ?
    ");
    $stmt->execute([$_GET['id'], $_SESSION['clinic_id']]);
    $treatment = $stmt->fetch();

    if ($treatment) {
        echo json_encode($treatment);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Treatment not found']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}