<?php
session_start();
include '../conn.php';
header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
  echo json_encode(['success' => false, 'message' => 'Not logged in']);
  exit;
}

$today = date('Y-m-d');

// JOIN appointments + available_slots
$stmt = $conn->prepare("
  SELECT 
    available_slots.date, 
    available_slots.time, 
    available_slots.type_of_service, 
    available_slots.status,
    appointments.description
  FROM appointments
  JOIN available_slots ON appointments.slot_id = available_slots.id
  WHERE appointments.user_id = ? AND available_slots.date >= ?
  ORDER BY available_slots.date, available_slots.time ASC
");

$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
  $bookings[] = $row;
}

echo json_encode(['success' => true, 'data' => $bookings]);
