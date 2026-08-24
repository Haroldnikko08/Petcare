<?php
include '../conn.php';

$filter = $_GET['filter'] ?? 'week';

// Define today's date
$today = date('Y-m-d');
$startDate = '';

if ($filter === 'week') {
    $startDate = date('Y-m-d', strtotime('monday this week'));
} elseif ($filter === 'month') {
    $startDate = date('Y-m-01');
} elseif ($filter === 'year') {
    $startDate = date('Y-01-01');
} else {
    // fallback
    $startDate = date('Y-m-d');
}

$sql = "SELECT 
          p.RFID_UID,
          p.petname,
          CONCAT(i.Firstname, ' ', i.Lastname) AS owner_name,
          s.date, s.time, s.status
        FROM appointments a
        JOIN available_slots s ON a.slot_id = s.id
        JOIN information i ON a.user_id = i.User_id
        JOIN pet_info p ON p.user_id = a.user_id
        WHERE s.date >= ?
        ORDER BY s.date, s.time";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $startDate);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

$stmt->close();
echo json_encode($data);
?>