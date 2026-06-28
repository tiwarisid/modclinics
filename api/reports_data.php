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
    
    // Parse filters
    $filter_type = $_GET['filter_type'] ?? 'year';
    $year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
    $month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('n');
    $start_date = $_GET['start_date'] ?? '';
    $end_date = $_GET['end_date'] ?? '';

    // Calculate datetime bounds
    if ($filter_type === 'month') {
        $startDate = sprintf("%04d-%02d-01 00:00:00", $year, $month);
        $endDate = date("Y-m-t 23:59:59", strtotime($startDate));
    } elseif ($filter_type === 'range') {
        $startDate = !empty($start_date) ? "$start_date 00:00:00" : sprintf("%04d-01-01 00:00:00", $year);
        $endDate = !empty($end_date) ? "$end_date 23:59:59" : sprintf("%04d-12-31 23:59:59", $year);
    } else { // 'year'
        $startDate = sprintf("%04d-01-01 00:00:00", $year);
        $endDate = sprintf("%04d-12-31 23:59:59", $year);
    }

    $numDays = 0;
    if ($filter_type === 'range') {
        $diff = strtotime($endDate) - strtotime($startDate);
        $numDays = round($diff / (60 * 60 * 24));
    }

    $data = [];
    $data['year'] = $year;
    $data['filter_type'] = $filter_type;

    // 1. Financial KPIs (Filtered by treatment_date)
    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(SUM(amount), 0) as total_billed,
            COALESCE(SUM(amount_paid), 0) as total_collected
        FROM treatments
        WHERE clinic_id = ? AND treatment_date BETWEEN ? AND ?
    ");
    $stmt->execute([$clinic_id, $startDate, $endDate]);
    $kpis = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $data['financials'] = [
        'total_billed' => floatval($kpis['total_billed']),
        'total_collected' => floatval($kpis['total_collected']),
        'total_pending' => floatval($kpis['total_billed']) - floatval($kpis['total_collected'])
    ];

    // 2. Financial Trend (Dynamic based on filter type)
    $trend_labels = [];
    $trend_billed = [];
    $trend_collected = [];

    if ($filter_type === 'month' || ($filter_type === 'range' && $numDays <= 31)) {
        // Group by day
        $stmt = $pdo->prepare("
            SELECT 
                DATE(treatment_date) as date_val,
                COALESCE(SUM(amount), 0) as billed,
                COALESCE(SUM(amount_paid), 0) as collected
            FROM treatments
            WHERE clinic_id = ? AND treatment_date BETWEEN ? AND ?
            GROUP BY DATE(treatment_date)
            ORDER BY date_val ASC
        ");
        $stmt->execute([$clinic_id, $startDate, $endDate]);
        $trend_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $dbMap = [];
        foreach ($trend_rows as $row) {
            $dbMap[$row['date_val']] = $row;
        }

        $current = strtotime(date('Y-m-d', strtotime($startDate)));
        $end = strtotime(date('Y-m-d', strtotime($endDate)));

        while ($current <= $end) {
            $dateStr = date('Y-m-d', $current);
            $trend_labels[] = date('d M', $current);
            $trend_billed[] = floatval($dbMap[$dateStr]['billed'] ?? 0);
            $trend_collected[] = floatval($dbMap[$dateStr]['collected'] ?? 0);
            $current = strtotime("+1 day", $current);
        }
    } else {
        // Group by month
        $stmt = $pdo->prepare("
            SELECT 
                DATE_FORMAT(treatment_date, '%Y-%m') as month_val,
                COALESCE(SUM(amount), 0) as billed,
                COALESCE(SUM(amount_paid), 0) as collected
            FROM treatments
            WHERE clinic_id = ? AND treatment_date BETWEEN ? AND ?
            GROUP BY DATE_FORMAT(treatment_date, '%Y-%m')
            ORDER BY month_val ASC
        ");
        $stmt->execute([$clinic_id, $startDate, $endDate]);
        $trend_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $dbMap = [];
        foreach ($trend_rows as $row) {
            $dbMap[$row['month_val']] = $row;
        }

        $current = strtotime(date('Y-m-01', strtotime($startDate)));
        $end = strtotime(date('Y-m-01', strtotime($endDate)));

        while ($current <= $end) {
            $monthStr = date('Y-m', $current);
            $trend_labels[] = date('M Y', $current);
            $trend_billed[] = floatval($dbMap[$monthStr]['billed'] ?? 0);
            $trend_collected[] = floatval($dbMap[$monthStr]['collected'] ?? 0);
            $current = strtotime("+1 month", $current);
        }
    }

    $data['monthly_trend'] = [
        'labels' => $trend_labels,
        'billed' => $trend_billed,
        'collected' => $trend_collected
    ];

    // 3. Treatment Popularity (Filtered by treatment_date)
    $stmt = $pdo->prepare("
        SELECT title, SUM(count) as count, SUM(total_revenue) as total_revenue, AVG(avg_cost) as avg_cost
        FROM (
            SELECT 
                CONVERT(s.name USING utf8mb4) COLLATE utf8mb4_general_ci as title,
                SUM(ti.quantity) as count,
                SUM(ti.quantity * ti.price_charged) as total_revenue,
                AVG(ti.price_charged) as avg_cost
            FROM treatment_items ti
            JOIN services s ON ti.service_id = s.id
            JOIN treatments t ON ti.treatment_id = t.id
            WHERE t.clinic_id = ? AND t.treatment_date BETWEEN ? AND ?
            GROUP BY s.id, s.name
            
            UNION ALL
            
            SELECT 
                CONVERT(t.title USING utf8mb4) COLLATE utf8mb4_general_ci as title,
                COUNT(*) as count,
                SUM(t.amount) as total_revenue,
                AVG(t.amount) as avg_cost
            FROM treatments t
            WHERE t.clinic_id = ? 
              AND t.treatment_date BETWEEN ? AND ?
              AND NOT EXISTS (SELECT 1 FROM treatment_items ti WHERE ti.treatment_id = t.id)
            GROUP BY t.title
        ) combined
        GROUP BY title
        ORDER BY count DESC, total_revenue DESC
        LIMIT 10
    ");
    $stmt->execute([$clinic_id, $startDate, $endDate, $clinic_id, $startDate, $endDate]);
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

    // 5. Patient Growth (Dynamic based on filter_type)
    $growth_labels = [];
    $growth_count = [];

    if ($filter_type === 'month' || ($filter_type === 'range' && $numDays <= 31)) {
        // Group by day
        $stmt = $pdo->prepare("
            SELECT 
                DATE(created_at) as date_val,
                COUNT(*) as count
            FROM patients
            WHERE clinic_id = ? AND created_at BETWEEN ? AND ?
            GROUP BY DATE(created_at)
            ORDER BY date_val ASC
        ");
        $stmt->execute([$clinic_id, $startDate, $endDate]);
        $growth_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $dbMap = [];
        foreach ($growth_rows as $row) {
            $dbMap[$row['date_val']] = (int)$row['count'];
        }

        $current = strtotime(date('Y-m-d', strtotime($startDate)));
        $end = strtotime(date('Y-m-d', strtotime($endDate)));

        while ($current <= $end) {
            $dateStr = date('Y-m-d', $current);
            $growth_labels[] = date('d M', $current);
            $growth_count[] = $dbMap[$dateStr] ?? 0;
            $current = strtotime("+1 day", $current);
        }
    } else {
        // Group by month
        $stmt = $pdo->prepare("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as month_val,
                COUNT(*) as count
            FROM patients
            WHERE clinic_id = ? AND created_at BETWEEN ? AND ?
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month_val ASC
        ");
        $stmt->execute([$clinic_id, $startDate, $endDate]);
        $growth_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $dbMap = [];
        foreach ($growth_rows as $row) {
            $dbMap[$row['month_val']] = (int)$row['count'];
        }

        $current = strtotime(date('Y-m-01', strtotime($startDate)));
        $end = strtotime(date('Y-m-01', strtotime($endDate)));

        while ($current <= $end) {
            $monthStr = date('Y-m', $current);
            $growth_labels[] = date('M Y', $current);
            $growth_count[] = $dbMap[$monthStr] ?? 0;
            $current = strtotime("+1 month", $current);
        }
    }

    $data['patient_growth'] = [
        'labels' => $growth_labels,
        'counts' => $growth_count
    ];

    // 6. Appointment Performance (Filtered by date bounds)
    $stmt = $pdo->prepare("
        SELECT 
            status,
            COUNT(*) as count
        FROM appointments
        WHERE clinic_id = ? AND appointment_datetime BETWEEN ? AND ?
        GROUP BY status
    ");
    $stmt->execute([$clinic_id, $startDate, $endDate]);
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
