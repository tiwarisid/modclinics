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
    $filter_type = $_GET['filter_type'] ?? 'today';
    $filter_date = $_GET['filter_date'] ?? date('Y-m-d');
    $filter_month = $_GET['filter_month'] ?? date('Y-m');

    if ($filter_type === 'date' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filter_date)) {
        $start_date = $filter_date . ' 00:00:00';
        $end_date = $filter_date . ' 23:59:59';
    } elseif ($filter_type === 'month' && preg_match('/^\d{4}-\d{2}$/', $filter_month)) {
        $last_day = date('t', strtotime($filter_month . '-01'));
        $start_date = $filter_month . '-01 00:00:00';
        $end_date = $filter_month . '-' . $last_day . ' 23:59:59';
    } else {
        $today = $filter_date;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $today)) {
            $today = date('Y-m-d');
        }
        $start_date = $today . ' 00:00:00';
        $end_date = $today . ' 23:59:59';
    }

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
        AND a.appointment_datetime BETWEEN ? AND ?
        ORDER BY a.appointment_datetime ASC
    ");

    $stmt->execute([
        $_SESSION['clinic_id'],
        $start_date,
        $end_date
    ]);

    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($appointments);

} catch (Exception $e) {
    echo json_encode([]);
}
