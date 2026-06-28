<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE clinic_id = ? ORDER BY name ASC");
    $stmt->execute([$_SESSION['clinic_id']]);
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($services);
} catch (Exception $e) {
    echo json_encode([]);
}
