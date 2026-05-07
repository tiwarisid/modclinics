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
               a.id,
    a.patient_id,
    a.appointment_datetime,
    a.status,
    a.notes,
    p.full_name,
    p.phone
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            WHERE a.clinic_id = ?
            AND (
                p.full_name LIKE ?
                OR p.phone LIKE ?
            )
            ORDER BY a.appointment_datetime DESC
        ");

        $like = "%$search%";

        $stmt->execute([
            $_SESSION['clinic_id'],
            $like,
            $like
        ]);

    } else {

        $stmt = $pdo->prepare("
            SELECT
    a.id,
    a.patient_id,
    a.appointment_datetime,
    a.status,
    a.notes,
    p.full_name,
    p.phone
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            WHERE a.clinic_id = ?
            ORDER BY a.appointment_datetime DESC
        ");

        $stmt->execute([
            $_SESSION['clinic_id']
        ]);
    }

    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($appointments);

} catch (Exception $e) {

    echo json_encode([]);

}