<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

ini_set('display_errors', 0);
error_reporting(0);

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

try {
    $clinic_id = $_SESSION['clinic_id'];
    
    // Get date filter parameters
    $filter_type = $_GET['filter_type'] ?? 'today'; // 'today', 'date', 'month'
    $filter_date = $_GET['filter_date'] ?? date('Y-m-d');
    $filter_month = $_GET['filter_month'] ?? date('Y-m');
    
    $stats = [];
    
    // Total Patients (all time)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count
        FROM patients
        WHERE clinic_id = ?
    ");
    $stmt->execute([$clinic_id]);
    $stats['total_patients'] = $stmt->fetch()['count'];
    
    // Build date range based on filter type
    if ($filter_type === 'today') {
        $today = $filter_date;
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $today)) {
            $today = date('Y-m-d');
        }
        $start_date = $today . ' 00:00:00';
        $end_date = $today . ' 23:59:59';
    } elseif ($filter_type === 'date') {
        $start_date = $filter_date . ' 00:00:00';
        $end_date = $filter_date . ' 23:59:59';
    } elseif ($filter_type === 'month') {
        $start_date = $filter_month . '-01 00:00:00';
        $last_day = date('t', strtotime($filter_month . '-01'));
        $end_date = $filter_month . '-' . $last_day . ' 23:59:59';
    }
    
    // Appointments on selected date/period
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count
        FROM appointments
        WHERE clinic_id = ?
        AND appointment_datetime BETWEEN ? AND ?
    ");
    $stmt->execute([$clinic_id, $start_date, $end_date]);
    $stats['appointments_count'] = $stmt->fetch()['count'];
    
    // Collections (total amount paid from treatments on selected date/period)
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(CAST(amount_paid AS DECIMAL(10,2))), 0) as total
        FROM treatments
        WHERE clinic_id = ?
        AND created_at BETWEEN ? AND ?
    ");
    $stmt->execute([$clinic_id, $start_date, $end_date]);
    $stats['collections'] = floatval($stmt->fetch()['total']);
    
    // Pending amount (total amount - amount paid for all treatments on selected date/period)
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(CAST(amount AS DECIMAL(10,2)) - CAST(amount_paid AS DECIMAL(10,2))), 0) as total
        FROM treatments
        WHERE clinic_id = ?
        AND created_at BETWEEN ? AND ?
        AND (CAST(amount AS DECIMAL(10,2)) - CAST(amount_paid AS DECIMAL(10,2))) > 0
    ");
    $stmt->execute([$clinic_id, $start_date, $end_date]);
    $stats['pending_amount'] = floatval($stmt->fetch()['total']);
    
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'front_office') {
        $stats['collections'] = 0.0;
        $stats['pending_amount'] = 0.0;
    }
    
    echo json_encode($stats);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
