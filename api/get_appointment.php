<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(null);
    exit;
}

try {

    $stmt = $pdo->prepare("
    SELECT
        a.*,
        p.full_name,
        p.phone,
        p.address
    FROM appointments a
    JOIN patients p
        ON a.patient_id = p.id
    WHERE a.id = ?
    AND a.clinic_id = ?
    LIMIT 1
");

    $stmt->execute([
        $_GET['id'],
        $_SESSION['clinic_id']
    ]);

    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode($appointment);

} catch (Exception $e) {

    echo json_encode(null);

}