<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$name  = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if (empty($name)) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO patients (clinic_id, full_name, phone, address)
    VALUES (?, ?, ?, ?)
");

$stmt->execute([
    $_SESSION['clinic_id'],
    $name,
    $phone,
    $address ?: null
]);

echo json_encode(['success' => true]);