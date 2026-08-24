<?php
include '../conn.php';

if (isset($_GET['uid'])) {
    $uid = $_GET['uid'];

    $query = "SELECT petname, species FROM pet_info WHERE RFID_UID = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $uid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            'petname' => $row['petname'],
            'species' => $row['species']
        ]);
    } else {
        echo json_encode(['error' => 'No record found']);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
