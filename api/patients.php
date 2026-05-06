<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

// 🚫 Prevent PHP warnings breaking JSON
ini_set('display_errors', 0);
error_reporting(0);

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode([]);
    exit;
}

try {
    $search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $pdo->prepare("
        SELECT id, full_name, phone, email
        FROM patients
        WHERE clinic_id = ?
        AND (full_name LIKE ? OR phone LIKE ? OR email LIKE ?)
        ORDER BY id DESC
    ");

    $like = "%$search%";

    $stmt->execute([
        $_SESSION['clinic_id'],
        $like,
        $like,
        $like
    ]);
} else {
    $stmt = $pdo->prepare("
        SELECT id, full_name, phone, email
        FROM patients
        WHERE clinic_id = ?
        ORDER BY id DESC
    ");

    $stmt->execute([$_SESSION['clinic_id']]);
}

    $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($patients);
} catch (Exception $e) {
    echo json_encode([]);
}