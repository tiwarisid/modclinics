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

    $search = $_GET['search'] ?? '';

    if ($search) {

        $stmt = $pdo->prepare("
            SELECT
                t.id,
                t.patient_id,
                t.title,
                t.diagnosis,
                t.procedure_notes,
                t.prescribed_medicines,
                t.amount,
                t.amount_paid,
                t.payment_status,
                t.next_followup_date,
                t.created_at,
                p.full_name AS patient_name,
                p.phone
            FROM treatments t
            JOIN patients p ON t.patient_id = p.id
            WHERE t.clinic_id = ?
            AND (
                p.full_name LIKE ?
                OR p.phone LIKE ?
                OR t.title LIKE ?
                OR t.diagnosis LIKE ?
            )
            ORDER BY t.id DESC
        ");

        $like = "%$search%";

        $stmt->execute([
            $_SESSION['clinic_id'],
            $like,
            $like,
            $like,
            $like
        ]);

    } else {

        $stmt = $pdo->prepare("
            SELECT
                t.id,
                t.patient_id,
                t.title,
                t.diagnosis,
                t.procedure_notes,
                t.prescribed_medicines,
                t.amount,
                t.amount_paid,
                t.payment_status,
                t.next_followup_date,
                t.created_at,
                p.full_name AS patient_name,
                p.phone
            FROM treatments t
            JOIN patients p ON t.patient_id = p.id
            WHERE t.clinic_id = ?
            ORDER BY t.id DESC
        ");

        $stmt->execute([
            $_SESSION['clinic_id']
        ]);
    }

    $treatments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($treatments);

} catch (Exception $e) {

    echo json_encode([]);
}