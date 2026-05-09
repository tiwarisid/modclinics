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
    $stmt = $pdo->prepare("
        SELECT DISTINCT p.full_name AS name, p.phone, t.followup_date
        FROM treatments t
        JOIN patients p ON t.patient_id = p.id
        WHERE t.clinic_id = ? AND t.followup_date IS NOT NULL
        AND t.followup_date <= CURDATE()
        AND t.status = 'completed'
        ORDER BY t.followup_date
    ");
    $stmt->execute([$clinic_id]);
    $followups = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $messages = [];
    foreach ($followups as $followup) {
        $days = floor((strtotime('now') - strtotime($followup['followup_date'])) / (60*60*24));
        $message = "Doctor requested a follow-up. It's been {$days} days since your last visit.";
        $messages[] = [
            'phone' => $followup['phone'],
            'message' => $message
        ];
    }

    echo json_encode($messages);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?>