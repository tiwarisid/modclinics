<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

ini_set('display_errors', 0);
error_reporting(0);

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode(['data' => [], 'pagination' => null]);
    exit;
}

try {
    $filter_type = $_GET['filter_type'] ?? 'today';
    $filter_date = $_GET['filter_date'] ?? date('Y-m-d');
    $filter_month = $_GET['filter_month'] ?? date('Y-m');
    
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = max(1, min(100, (int)($_GET['limit'] ?? 5)));
    $offset = ($page - 1) * $limit;

    if ($filter_type === 'date' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filter_date)) {
        $filterSql = 't.next_followup_date BETWEEN ? AND ?';
        $params = [$_SESSION['clinic_id'], $filter_date, $filter_date];
    } elseif ($filter_type === 'month' && preg_match('/^\d{4}-\d{2}$/', $filter_month)) {
        $last_day = date('t', strtotime($filter_month . '-01'));
        $month_start = $filter_month . '-01';
        $month_end = $filter_month . '-' . $last_day;
        $filterSql = 't.next_followup_date BETWEEN ? AND ?';
        $params = [$_SESSION['clinic_id'], $month_start, $month_end];
    } else {
        $today = date('Y-m-d');
        $filterSql = 't.next_followup_date = ?';
        $params = [$_SESSION['clinic_id'], $today];
    }

    $sql = "
        SELECT DISTINCT
            p.id,
            p.full_name,
            p.phone,
            t.next_followup_date,
            t.title as treatment_title,
            t.clinical_notes
        FROM patients p
        JOIN treatments t ON p.id = t.patient_id
        WHERE p.clinic_id = ?
        AND t.next_followup_date IS NOT NULL
        AND {$filterSql}
    ";

    // Count Total
    $countStmt = $pdo->prepare("SELECT COUNT(DISTINCT p.id) as total FROM patients p JOIN treatments t ON p.id = t.patient_id WHERE p.clinic_id = ? AND t.next_followup_date IS NOT NULL AND {$filterSql}");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Get Data
    $stmt = $pdo->prepare($sql . " ORDER BY t.next_followup_date ASC LIMIT ? OFFSET ?");
    
    $idx = 1;
    foreach($params as $p) {
        $stmt->bindValue($idx++, $p);
    }
    $stmt->bindValue($idx++, $limit, PDO::PARAM_INT);
    $stmt->bindValue($idx++, $offset, PDO::PARAM_INT);
    
    $stmt->execute();
    $followups = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'data' => $followups,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'total_pages' => ceil($total / $limit)
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['data' => [], 'pagination' => null, 'error' => $e->getMessage()]);
}
