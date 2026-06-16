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
    $patient_id = $_GET['patient_id'] ?? '';

    if ($search || $patient_id) {

        $stmt = $pdo->prepare("
            SELECT 
                t.*,
                p.full_name AS patient_name
            FROM treatments t
            JOIN patients p ON t.patient_id = p.id
            WHERE t.clinic_id = ?
            AND (
                p.full_name LIKE ?
                OR p.phone LIKE ?
                OR t.title LIKE ?
                OR t.clinical_notes LIKE ?
            )
            " . ($patient_id ? " AND t.patient_id = ? " : "") . "
            ORDER BY t.id DESC
        ");

        $like = "%$search%";

        $params = [
            $_SESSION['clinic_id'],
            $like,
            $like,
            $like,
            $like
        ];

        if ($patient_id) {
            $params[] = $patient_id;
        }

        $stmt->execute($params);

    } else {

        $stmt = $pdo->prepare("
            SELECT 
                t.*,
                p.full_name AS patient_name
            FROM treatments t
            JOIN patients p ON t.patient_id = p.id
            WHERE t.clinic_id = ?
            ORDER BY t.id DESC
        ");

        $stmt->execute([$_SESSION['clinic_id']]);
    }

    $treatments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($treatments);

} catch (Exception $e) {
    echo json_encode([]);
}