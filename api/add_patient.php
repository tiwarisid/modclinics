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
$email = trim($_POST['email'] ?? '');

if (empty($name)) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO patients (clinic_id, full_name, phone, email)
    VALUES (?, ?, ?, ?)
");

$stmt->execute([
    $_SESSION['clinic_id'],
    $name,
    $phone,
    $email ?: null
]);

echo json_encode(['success' => true]);