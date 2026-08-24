<?php
include '../conn.php';

$query = "SELECT 
            available_slots.date,
            available_slots.time,
            available_slots.status,
            information.firstname,
            information.lastname
          FROM available_slots
          LEFT JOIN appointments ON available_slots.id = appointments.slot_id
          LEFT JOIN information ON appointments.user_id = information.User_id
          WHERE available_slots.date >= CURDATE()
            AND (available_slots.status = 'Pending' OR available_slots.status = 'Approved' OR available_slots.status = 'Completed')
          ORDER BY available_slots.date, available_slots.time";

$result = $conn->query($query);

$events = [];

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $events[] = [
      'title' => $row['firstname'] . ' ' . $row['lastname'],
      'start' => $row['date'] . 'T' . $row['time'],
      'status' => $row['status'], // ✅ Add status in extendedProps
    ];
  }
}

header('Content-Type: application/json');
echo json_encode($events);

$conn->close();
?>
