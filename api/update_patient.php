<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$id    = $_POST['id'] ?? null;
$name  = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if (!$id || empty($name)) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $pdo->prepare("
    UPDATE patients
    SET full_name = ?, phone = ?, address = ?
    WHERE id = ? AND clinic_id = ?
");

$stmt->execute([
    $name,
    $phone,
    $address ?: null,
    $id,
    $_SESSION['clinic_id']
]);

echo json_encode(['success' => true]);