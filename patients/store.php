<?php
session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$full_name = trim($_POST['full_name'] ?? '');
$phone     = trim($_POST['phone'] ?? '');

if (!$full_name || !$phone) {
    die("Missing required fields");
}

$clinic_id = $_SESSION['clinic_id'] ?? null;
if (!$clinic_id) {
    die("Unauthorized");
}

$stmt = $pdo->prepare("
    INSERT INTO patients (full_name, phone, clinic_id)
    VALUES (?, ?, ?)
");

$stmt->execute([$full_name, $phone, $clinic_id]);

header("Location: index.php");
exit;