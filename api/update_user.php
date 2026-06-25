<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['clinic_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Only doctors can manage users.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$id = $_POST['id'] ?? '';
$firstName = trim($_POST['first_name'] ?? '');
$lastName = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$newPassword = $_POST['password'] ?? '';
$role = trim($_POST['role'] ?? 'doctor');

if (!in_array($role, ['doctor', 'front_office'])) {
    $role = 'doctor';
}

if (!$id || !$firstName || !$lastName || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

try {
    // Check if email exists for another user
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $id]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        exit;
    }

    // Check if user belongs to clinic
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND clinic_id = ?");
    $stmt->execute([$id, $_SESSION['clinic_id']]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }

    if ($newPassword && strlen($newPassword) >= 6) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
            UPDATE users SET first_name = ?, last_name = ?, email = ?, password_hash = ?, role = ? WHERE id = ?
        ");
        $stmt->execute([$firstName, $lastName, $email, $hash, $role, $id]);
    } else {
        $stmt = $pdo->prepare("
            UPDATE users SET first_name = ?, last_name = ?, email = ?, role = ? WHERE id = ?
        ");
        $stmt->execute([$firstName, $lastName, $email, $role, $id]);
    }

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
