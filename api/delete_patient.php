<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $pdo->prepare("
    DELETE FROM patients
    WHERE id = ? AND clinic_id = ?
");

$stmt->execute([$id, $_SESSION['clinic_id']]);

echo json_encode(['success' => true]);