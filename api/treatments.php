<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

ini_set('display_errors', 0);
error_reporting(0);

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode(['data' => [], 'error' => 'Unauthorized']);
    exit;
}

try {
    $search = $_GET['search'] ?? '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $offset = ($page - 1) * $limit;
    $clinic_id = $_SESSION['clinic_id'];

    // 1. Count total records for pagination
    $countSql = "SELECT COUNT(*) FROM treatments t JOIN patients p ON t.patient_id = p.id WHERE t.clinic_id = ?";
    $countParams = [$clinic_id];

    if ($search) {
        $countSql .= " AND (p.full_name LIKE ? OR p.phone LIKE ? OR t.title LIKE ? OR t.diagnosis LIKE ?)";
        $like = "%$search%";
        $countParams[] = $like;
        $countParams[] = $like;
        $countParams[] = $like;
        $countParams[] = $like;
    }

    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($countParams);
    $total_records = (int)$countStmt->fetchColumn();
    $total_pages = ceil($total_records / $limit);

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
            LIMIT $limit OFFSET $offset
        ");

        $like = "%$search%";

        $stmt->execute([
            $clinic_id,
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
            LIMIT $limit OFFSET $offset
        ");

        $stmt->execute([$clinic_id]);
    }

    $treatments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return structured response for frontend pagination
    echo json_encode([
        'data' => $treatments,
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