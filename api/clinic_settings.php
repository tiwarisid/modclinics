<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['clinic_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$clinic_id = $_SESSION['clinic_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get clinic settings
    try {
        $stmt = $pdo->prepare("SELECT name, whatsapp_number FROM clinics WHERE id = ?");
        $stmt->execute([$clinic_id]);
        $clinic = $stmt->fetch();

        if (!$clinic) {
            http_response_code(404);
            echo json_encode(['error' => 'Clinic not found']);
            exit;
        }

        echo json_encode($clinic);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update clinic settings
    $data = json_decode(file_get_contents('php://input'), true);
    $whatsapp_number = trim($data['whatsapp_number'] ?? '');

    // Validate phone number (basic validation)
    if (!empty($whatsapp_number) && !preg_match('/^[6-9]\d{9}$/', $whatsapp_number)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid phone number format. Use 10 digits starting with 6-9.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE clinics SET whatsapp_number = ? WHERE id = ?");
        $stmt->execute([$whatsapp_number, $clinic_id]);

        echo json_encode(['success' => true, 'message' => 'Settings updated successfully']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>