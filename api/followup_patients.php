<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

ini_set('display_errors', 0);
error_reporting(0);

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode([]);
    exit;
}

try {
    $today = date('Y-m-d');

    $stmt = $pdo->prepare("
        SELECT DISTINCT
            p.id,
            p.full_name,
            p.phone,
            t.next_followup_date,
            t.title as treatment_title,
            t.diagnosis
        FROM patients p
        JOIN treatments t ON p.id = t.patient_id
        WHERE p.clinic_id = ?
        AND t.next_followup_date IS NOT NULL
        AND t.next_followup_date <= ?
        AND t.next_followup_date >= DATE_SUB(?, INTERVAL 30 DAY)
        ORDER BY t.next_followup_date ASC
    ");

    $stmt->execute([
        $_SESSION['clinic_id'],
        $today,
        $today
    ]);

    $followups = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($followups);

} catch (Exception $e) {
    echo json_encode([]);
}
