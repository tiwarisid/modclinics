<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$token = trim($_POST['token'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if (!$token || strlen($password) < 6 || $password !== $confirmPassword) {
    header("Location: ../reset_password.php?token=" . urlencode($token) . "&error=1");
    exit;
}

require '../config/db.php';

try {
    $stmt = $pdo->prepare(
        "SELECT user_id FROM password_resets WHERE token = ? AND expires_at >= NOW()"
    );
    $stmt->execute([$token]);
    $row = $stmt->fetch();

    if (!$row) {
        header("Location: ../forgot_password.php?error=1");
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $update = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
    $update->execute([$passwordHash, $row['user_id']]);

    $delete = $pdo->prepare("DELETE FROM password_resets WHERE token = ?");
    $delete->execute([$token]);

    header("Location: ../login.php?reset=1");
    exit;
} catch (Exception $e) {
    header("Location: ../forgot_password.php?error=1");
    exit;
}
