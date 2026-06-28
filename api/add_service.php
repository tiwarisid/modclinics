<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['clinic_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);

    if (empty($name)) {
        echo json_encode(['success' => false, 'error' => 'Service name is required']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO services (clinic_id, name, price) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['clinic_id'], $name, $price]);

    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
