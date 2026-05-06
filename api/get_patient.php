<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("
    SELECT *
    FROM patients
    WHERE id = ? AND clinic_id = ?
");

$stmt->execute([$id, $_SESSION['clinic_id']]);

echo json_encode($stmt->fetch());