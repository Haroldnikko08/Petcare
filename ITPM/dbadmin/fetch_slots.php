<?php
include '../conn.php';

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// --- FETCH DATA ---
$query = "SELECT 
            available_slots.id AS slot_id,
            available_slots.date,
            available_slots.time,
            available_slots.type_of_service,
            available_slots.status,
            appointments.id AS appointment_id,
            information.firstname,
            information.lastname,
            information.email,
            appointments.description
          FROM available_slots
          LEFT JOIN appointments ON available_slots.id = appointments.slot_id
          LEFT JOIN information ON appointments.user_id = information.User_id
          WHERE available_slots.date >= CURDATE()
          ORDER BY available_slots.date, available_slots.time";

$result = $conn->query($query);

$slots = [];

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $slots[] = $row;
  }
}

echo json_encode($slots); // 🛜 Return JSON
$conn->close();
?>
