<?php
include '../conn.php';

$date = $_GET['date'];
$type = $_GET['type'];

$stmt = $conn->prepare("SELECT time, status FROM available_slots WHERE date = ? AND type_of_service = ?");
$stmt->bind_param("ss", $date, $type);
$stmt->execute();

$result = $stmt->get_result();
$slots = [];

while ($row = $result->fetch_assoc()) {
  $slots[] = $row;
}

echo json_encode($slots);
?>
