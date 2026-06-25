<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

ini_set('display_errors', 0);
error_reporting(0);

if (!isset($_SESSION['clinic_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

try {
    $clinic_id = $_SESSION['clinic_id'];
    $year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

    $data = [];
    $data['year'] = $year;

    // 1. Financial KPIs (Yearly)
    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(SUM(amount), 0) as total_billed,
            COALESCE(SUM(amount_paid), 0) as total_collected
        FROM treatments
        WHERE clinic_id = ? AND YEAR(created_at) = ?
    ");
    $stmt->execute([$clinic_id, $year]);
    $kpis = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $data['financials'] = [
        'total_billed' => floatval($kpis['total_billed']),
        'total_collected' => floatval($kpis['total_collected']),
        'total_pending' => floatval($kpis['total_billed']) - floatval($kpis['total_collected'])
    ];

    // 2. Monthly Trend (Yearly)
    $stmt = $pdo->prepare("
        SELECT 
            MONTH(created_at) as month_num,
            COALESCE(SUM(amount), 0) as billed,
            COALESCE(SUM(amount_paid), 0) as collected
        FROM treatments
        WHERE clinic_id = ? AND YEAR(created_at) = ?
        GROUP BY MONTH(created_at)
        ORDER BY month_num ASC
    ");
    $stmt->execute([$clinic_id, $year]);
    $monthly_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Initialize 12 months array
    $monthly_trend = array_fill(1, 12, ['billed' => 0.0, 'collected' => 0.0]);
    foreach ($monthly_rows as $row) {
        $monthly_trend[(int)$row['month_num']] = [
            'billed' => floatval($row['billed']),
            'collected' => floatval($row['collected'])
        ];
    }
    // Re-index to 0-based for JS compatibility
    $data['monthly_trend'] = array_values($monthly_trend);

    // 3. Treatment Popularity (Yearly)
    $stmt = $pdo->prepare("
        SELECT 
            title,
            COUNT(*) as count,
            COALESCE(SUM(amount), 0) as total_revenue,
            COALESCE(AVG(amount), 0) as avg_cost
        FROM treatments
        WHERE clinic_id = ? AND YEAR(created_at) = ?
        GROUP BY title
        ORDER BY count DESC, total_revenue DESC
        LIMIT 10
    ");
    $stmt->execute([$clinic_id, $year]);
    $treatments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($treatments as &$t) {
        $t['count'] = (int)$t['count'];
        $t['total_revenue'] = floatval($t['total_revenue']);
        $t['avg_cost'] = floatval($t['avg_cost']);
    }
    $data['treatments'] = $treatments;

    // 4. Patient Demographics (All-time or Yearly - Gender and Age groups are best all-time clinic snapshot)
    // Gender Breakdown
    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(gender, 'unspecified') as gender,
            COUNT(*) as count
        FROM patients
        WHERE clinic_id = ?
        GROUP BY gender
    ");
    $stmt->execute([$clinic_id]);
    $genders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($genders as &$g) {
        $g['count'] = (int)$g['count'];
    }
    $data['demographics']['gender'] = $genders;

    // Age Group Breakdown
    $stmt = $pdo->prepare("
        SELECT 
            CASE 
                WHEN date_of_birth IS NULL THEN 'Unspecified'
                WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) < 18 THEN 'Under 18'
                WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 18 AND 35 THEN '18-35'
                WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 36 AND 50 THEN '36-50'
                ELSE 'Over 50'
            END as age_group,
            COUNT(*) as count
        FROM patients
        WHERE clinic_id = ?
        GROUP BY age_group
    ");
    $stmt->execute([$clinic_id]);
    $ages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($ages as &$a) {
        $a['count'] = (int)$a['count'];
    }
    $data['demographics']['age_group'] = $ages;

    // 5. Patient Growth (Monthly for selected year)
    $stmt = $pdo->prepare("
        SELECT 
            MONTH(created_at) as month_num,
            COUNT(*) as count
        FROM patients
        WHERE clinic_id = ? AND YEAR(created_at) = ?
        GROUP BY MONTH(created_at)
        ORDER BY month_num ASC
    ");
    $stmt->execute([$clinic_id, $year]);
    $patient_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $patient_growth = array_fill(1, 12, 0);
    foreach ($patient_rows as $row) {
        $patient_growth[(int)$row['month_num']] = (int)$row['count'];
    }
    $data['patient_growth'] = array_values($patient_growth);

    // 6. Appointment Performance (Yearly)
    $stmt = $pdo->prepare("
        SELECT 
            status,
            COUNT(*) as count
        FROM appointments
        WHERE clinic_id = ? AND YEAR(appointment_datetime) = ?
        GROUP BY status
    ");
    $stmt->execute([$clinic_id, $year]);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($appointments as &$appt) {
        $appt['count'] = (int)$appt['count'];
    }
    $data['appointments'] = $appointments;

    // 7. Outstanding Balances (Top 15 patients with unpaid/partially paid treatments - All time)
    $stmt = $pdo->prepare("
        SELECT 
            p.full_name as patient_name,
            p.phone,
            t.title as treatment_title,
            t.created_at as treatment_date,
            t.amount,
            t.amount_paid,
            (COALESCE(t.amount, 0) - COALESCE(t.amount_paid, 0)) as pending_amount
        FROM treatments t
        JOIN patients p ON t.patient_id = p.id
        WHERE t.clinic_id = ?
          AND (COALESCE(t.amount, 0) - COALESCE(t.amount_paid, 0)) > 0
        ORDER BY pending_amount DESC, treatment_date DESC
        LIMIT 15
    ");
    $stmt->execute([$clinic_id]);
    $pending_payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($pending_payments as &$pay) {
        $pay['amount'] = floatval($pay['amount']);
        $pay['amount_paid'] = floatval($pay['amount_paid']);
        $pay['pending_amount'] = floatval($pay['pending_amount']);
    }
    $data['pending_payments'] = $pending_payments;

    echo json_encode($data);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
