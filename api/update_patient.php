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
$email = trim($_POST['email'] ?? '');

if (!$id || empty($name)) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $pdo->prepare("
    UPDATE patients
    SET full_name = ?, phone = ?, email = ?
    WHERE id = ? AND clinic_id = ?
");

$stmt->execute([
    $name,
    $phone,
    $email ?: null,
    $id,
    $_SESSION['clinic_id']
]);

echo json_encode(['success' => true]);