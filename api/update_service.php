<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['clinic_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);

    if (!$id || empty($name)) {
        echo json_encode(['success' => false, 'error' => 'Service ID and name are required']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE services SET name = ?, price = ? WHERE id = ? AND clinic_id = ?");
    $stmt->execute([$name, $price, $id, $_SESSION['clinic_id']]);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
