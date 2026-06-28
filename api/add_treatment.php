<?php
session_start();
require '../config/db.php';

header('Content-Type: application/json');

// Prevent PHP notices/warnings from corrupting JSON output
ini_set('display_errors', 0);
error_reporting(0);

if (!isset($_SESSION['clinic_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized. Only doctors can manage treatments.']);
    exit;
}

try {
    $patient_id = $_POST['patient_id'] ?? null;
    $title = trim($_POST['title'] ?? '');
    $clinical_notes = $_POST['clinical_notes'] ?? '';
    $amount = !empty($_POST['amount']) ? $_POST['amount'] : 0;
    $amount_paid = !empty($_POST['amount_paid']) ? $_POST['amount_paid'] : 0;
    $payment_status = $_POST['payment_status'] ?? 'pending';
    $next_followup_date = $_POST['next_followup_date'] ?? null;
    $treatment_date = !empty($_POST['treatment_date']) ? $_POST['treatment_date'] : date('Y-m-d H:i:s');

    if (!$patient_id || !$title) {
        echo json_encode(['success' => false, 'error' => 'Patient and title are required']);
        exit;
    }

    // Check if patient exists and belongs to this clinic
    $stmt = $pdo->prepare("SELECT id FROM patients WHERE id = ? AND clinic_id = ?");
    $stmt->execute([$patient_id, $_SESSION['clinic_id']]);
    if (!$stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'error' => 'Patient not found'
        ]);
        exit;
    }

    // Convert empty strings to null for date fields to avoid MySQL strict mode errors
    if (empty($next_followup_date)) {
        $next_followup_date = null;
    }

    $stmt = $pdo->prepare("
        INSERT INTO treatments (
            clinic_id,
            patient_id,
            treatment_date,
            title,
            clinical_notes,
            amount,
            amount_paid,
            payment_status,
            next_followup_date
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_SESSION['clinic_id'],
        $patient_id,
        $treatment_date,
        $title,
        $clinical_notes,
        $amount,
        $amount_paid,
        $payment_status,
        $next_followup_date
    ]);

    $treatment_id = $pdo->lastInsertId();

    // Insert treatment line items if provided
    $items_json = $_POST['items'] ?? '[]';
    $items = json_decode($items_json, true);
    if (is_array($items)) {
        $stmtItem = $pdo->prepare("
            INSERT INTO treatment_items (treatment_id, service_id, quantity, price_charged)
            VALUES (?, ?, ?, ?)
        ");
        foreach ($items as $item) {
            $service_id = $item['service_id'] ?? null;
            $quantity = $item['quantity'] ?? 1;
            $price_charged = $item['price_charged'] ?? 0;
            if ($service_id) {
                $stmtItem->execute([$treatment_id, $service_id, $quantity, $price_charged]);
            }
        }
    }

    // Automatically create an appointment if a follow-up date is set
    if (!empty($next_followup_date)) {
        $appt_datetime = $next_followup_date . ' 09:00:00'; // Default to 9 AM
        $appt_notes = "Auto-generated follow-up for treatment: " . $title;
        
        $stmtAppt = $pdo->prepare("
            INSERT INTO appointments (clinic_id, patient_id, appointment_datetime, status, notes)
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $stmtAppt->execute([$_SESSION['clinic_id'], $patient_id, $appt_datetime, 'scheduled', $appt_notes]);
    }

    echo json_encode([
        'success' => true,
        'id' => $treatment_id,
        'patient_id' => $patient_id
    ]);
    exit;

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
    exit;
}