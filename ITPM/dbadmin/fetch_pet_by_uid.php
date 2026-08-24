<?php
// fetch_pet_by_uid.php
include '../conn.php';  // Make sure this file connects to your MySQL database

if (isset($_GET['uid'])) {
  $uid = $_GET['uid'];

  $stmt = $conn->prepare("
    SELECT 
      pet_info.RFID_UID, pet_info.petname,pet_info.age, pet_info.Species, pet_info.Breed, 
      pet_info.gender, pet_info.petpic,
      CONCAT(information.Firstname, ' ', information.Lastname) AS fullname
    FROM pet_info
    JOIN information ON pet_info.user_id = information.User_id
    WHERE pet_info.RFID_UID = ?
  ");
  $stmt->bind_param("s", $uid);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($row = $result->fetch_assoc()) {
    $row['success'] = true;
    echo json_encode($row);
  } else {
    echo json_encode(['success' => false]);
  }
} else {
  echo json_encode(['success' => false]);
}
?>
