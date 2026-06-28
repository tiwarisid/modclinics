<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

// Prevent PHP warnings breaking JSON
ini_set('display_errors', 0);
error_reporting(0);

if (!isset($_SESSION['clinic_id'])) {
    echo json_encode([
        'data' => [],
        'pagination' => null
    ]);
    exit;
}

try {

    $search = trim($_GET['search'] ?? '');

    // Pagination params
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = max(1, min(100, (int)($_GET['limit'] ?? 10)));

    $offset = ($page - 1) * $limit;

    /*
    |--------------------------------------------------------------------------
    | Base WHERE
    |--------------------------------------------------------------------------
    */

    $where = "WHERE clinic_id = ?";
    $params = [$_SESSION['clinic_id']];

    if ($search !== '') {
        $where .= " AND (
            full_name LIKE ?
            OR phone LIKE ?
            OR address LIKE ?
        )";

        $like = "%{$search}%";

        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    /*
    |--------------------------------------------------------------------------
    | Get paginated patients
    |--------------------------------------------------------------------------
    */

    $sql = "
        SELECT id, full_name, phone, address
        FROM patients
        $where
        ORDER BY id DESC
        LIMIT ? OFFSET ?
    ";

    $stmt = $pdo->prepare($sql);

    // Bind search params first
    $index = 1;

    foreach ($params as $param) {
        $stmt->bindValue($index++, $param);
    }

    // LIMIT/OFFSET must be integers
    $stmt->bindValue($index++, $limit, PDO::PARAM_INT);
    $stmt->bindValue($index++, $offset, PDO::PARAM_INT);

    $stmt->execute();

    $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /*
    |--------------------------------------------------------------------------
    | Total count
    |--------------------------------------------------------------------------
    */

    $countSql = "
        SELECT COUNT(*) as total
        FROM patients
        $where
    ";

    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($params);

    $total = (int)$countStmt->fetch(PDO::FETCH_ASSOC)['total'];

    /*
    |--------------------------------------------------------------------------
    | Response
    |--------------------------------------------------------------------------
    */

    echo json_encode([
        'data' => $patients,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'total_pages' => ceil($total / $limit),
            'has_more' => ($page * $limit) < $total
        ]
    ]);

} catch (Exception $e) {

    echo json_encode([
        'data' => [],
        'pagination' => null
    ]);
}