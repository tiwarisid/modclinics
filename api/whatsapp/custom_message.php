<?php
session_start();
require_once '../../config/db.php';

if (!isset($_SESSION['clinic_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$clinic_id = $_SESSION['clinic_id'];
$message = $_GET['message'] ?? '';

if (empty($message)) {
    http_response_code(400);
    echo json_encode(['error' => 'Message is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT full_name AS name, phone
        FROM patients
        WHERE clinic_id = ? AND phone IS NOT NULL AND phone != ''
        ORDER BY full_name
    ");
    $stmt->execute([$clinic_id]);
    $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $messages = [];
    foreach ($patients as $patient) {
        $messages[] = [
            'phone' => $patient['phone'],
            'message' => $message
        ];
    }

    echo json_encode($messages);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?>