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
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $offset = ($page - 1) * $limit;
    $clinic_id = $_SESSION['clinic_id'];

    // 1. Count total records for pagination
    $countSql = "SELECT COUNT(*) FROM appointments a JOIN patients p ON a.patient_id = p.id WHERE a.clinic_id = ?";
    $countParams = [$clinic_id];

    if ($search) {
        $countSql .= " AND (p.full_name LIKE ? OR p.phone LIKE ?)";
        $countParams[] = "%$search%";
        $countParams[] = "%$search%";
    }

    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($countParams);
    $total_records = (int)$countStmt->fetchColumn();
    $total_pages = ceil($total_records / $limit);

    // 2. Fetch paginated records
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
            LIMIT $limit OFFSET $offset
        ");

        $like = "%$search%";
        $stmt->execute([
            $clinic_id,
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
            LIMIT $limit OFFSET $offset
        ");

        $stmt->execute([$clinic_id]);
    }

    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return structured response for frontend pagination
    echo json_encode([
        'data' => $appointments,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total_records' => $total_records,
            'total_pages' => $total_pages
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'data' => [],
        'error' => $e->getMessage()
    ]);
}