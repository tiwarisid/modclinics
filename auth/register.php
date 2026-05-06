<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php");
    exit;
}

require '../config/db.php';

// Collect input
$firstName   = trim($_POST['first_name'] ?? '');
$lastName    = trim($_POST['last_name'] ?? '');
$email       = trim($_POST['email'] ?? '');
$password    = $_POST['password'] ?? '';
$clinic_name = trim($_POST['clinic_name'] ?? '');

// Validate
if (
    !$firstName ||
    !$lastName ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 6
) {
    header("Location: ../register.php?error=1");
    exit;
}

if (!$clinic_name) {
    header("Location: ../register.php?error=clinic");
    exit;
}

try {
    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        header("Location: ../register.php?error=2");
        exit;
    }

    // Start transaction
    $pdo->beginTransaction();

    // 1. Insert clinic
    $stmt = $pdo->prepare("INSERT INTO clinics (name) VALUES (?)");
    $stmt->execute([$clinic_name]);

    $clinic_id = $pdo->lastInsertId();

    // 2. Insert user linked to clinic
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO users (first_name, last_name, email, password_hash, clinic_id)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $firstName,
        $lastName,
        $email,
        $hash,
        $clinic_id
    ]);

    // Commit
    $pdo->commit();

    header("Location: ../login.php?success=1");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die("Registration failed: " . $e->getMessage());
}