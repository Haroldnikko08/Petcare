<?php
session_start();
include '../conn.php';
header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
  echo json_encode(['success' => false, 'message' => 'Not logged in']);
  exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$date = $data['date'];
$time = $data['time'];
$service = $data['type_of_service'];

// Get slot ID
$stmt = $conn->prepare("SELECT id FROM available_slots WHERE date = ? AND time = ? AND type_of_service = ?");
$stmt->bind_param("sss", $date, $time, $service);
$stmt->execute();
$result = $stmt->get_result();

if ($slot = $result->fetch_assoc()) {
  $slot_id = $slot['id'];

  // Delete from appointments table
  $delete = $conn->prepare("DELETE FROM appointments WHERE user_id = ? AND slot_id = ?");
  $delete->bind_param("ii", $user_id, $slot_id);
  $delete->execute();

  // Update slot back to available
  $update = $conn->prepare("UPDATE available_slots SET status = 'Available' WHERE id = ?");
  $update->bind_param("i", $slot_id);
  $update->execute();

  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'message' => 'Slot not found']);
}
