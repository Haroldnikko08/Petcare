<?php
include '../conn.php';

$sql = "
  SELECT 
  p.pet_id, 
  p.petname, 
  p.rfid_uid,
  p.gender,
  i.firstname, 
  i.lastname
FROM pet_info p
JOIN information i ON p.user_id = i.User_id
";

$result = $conn->query($sql);
$pets = [];

while ($row = $result->fetch_assoc()) {
  $pets[] = $row;
}

header('Content-Type: application/json');
echo json_encode(['success' => true, 'data' => $pets]);
