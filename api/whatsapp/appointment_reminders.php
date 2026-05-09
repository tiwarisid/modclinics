<?php
session_start();
require_once '../../config/db.php';

if (!isset($_SESSION['clinic_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$clinic_id = $_SESSION['clinic_id'];

try {
    // Get appointments in next 3-4 hours
    $stmt = $pdo->prepare("
        SELECT a.*, p.full_name AS name, p.phone
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        WHERE a.clinic_id = ? AND a.status = 'confirmed'
        AND a.appointment_datetime BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 4 HOUR)
        ORDER BY a.appointment_datetime
    ");
    $stmt->execute([$clinic_id]);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $messages = [];
    foreach ($appointments as $appointment) {
        $time = date('g:i A', strtotime($appointment['appointment_datetime']));
        $message = "Reminder: Your appointment is scheduled for today at {$time}.";
        $messages[] = [
            'phone' => $appointment['phone'],
            'message' => $message
        ];
    }

    echo json_encode($messages);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?>