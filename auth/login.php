<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
    header("Location: ../login.php?error=1");
    exit;
}

require '../config/db.php';

$stmt = $pdo->prepare("
    SELECT 
        u.id,
        u.first_name,
        u.last_name,
        u.email,
        u.password_hash,
        u.clinic_id,
        u.role,
        c.name AS clinic_name
    FROM users u
    JOIN clinics c ON u.clinic_id = c.id
    WHERE u.email = ?
");
$stmt->execute([$email]);

$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    header("Location: ../login.php?error=1");
    exit;
}

session_regenerate_id(true);

$_SESSION['user_id'] = $user['id'];
$_SESSION['email'] = $user['email'];
$_SESSION['name'] = trim($user['first_name'] . ' ' . $user['last_name']);
$_SESSION['clinic_id'] = $user['clinic_id'];     
$_SESSION['clinic_name'] = $user['clinic_name']; 
$_SESSION['role'] = $user['role'] ?? 'doctor'; 
header("Location: ../dashboard.php");
exit;