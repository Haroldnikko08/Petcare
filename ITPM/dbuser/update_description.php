<?php
include '../conn.php';
header('Content-Type: application/json');
session_start();

$data = json_decode(file_get_contents('php://input'), true);

// Validation
if (!isset($data['date'], $data['time'], $data['type_of_service'], $data['description'])) {
    echo json_encode(['success' => false, 'message' => 'Incomplete data']);
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// UPDATE with JOIN
$stmt = $conn->prepare("
    UPDATE appointments
    JOIN available_slots ON appointments.slot_id = available_slots.id
    JOIN information ON appointments.user_id =  information.user_id
    SET appointments.description = ?
    WHERE information.user_id = ?
      AND available_slots.date = ?
      AND available_slots.time = ?
      AND available_slots.type_of_service = ?
");

$stmt->bind_param("sisss", $data['description'], $user_id, $data['date'], $data['time'], $data['type_of_service']);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
