<?php
include '../conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = $_POST['uid'];
    $weight = $_POST['weight'];
    $temperature = $_POST['temperature'];
    $symptoms = $_POST['symptoms'];
    $diagnosis = $_POST['diagnosis'];
    $treatment = $_POST['treatment'];
    $next_visit = $_POST['next_visit'];
    $vet_notes = $_POST['vet_notes'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Get pet_id using UID
    $stmt = $conn->prepare("SELECT pet_id FROM pet_info WHERE RFID_UID = ?");
    $stmt->bind_param("s", $uid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $pet_id = $row['pet_id'];

        $insert = $conn->prepare("INSERT INTO medical 
            (pet_id, weight, temperature, symptoms, diagnosis, treatment, next_visit, vet_notes, Date, Time) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $insert->bind_param("isssssssss", $pet_id, $weight, $temperature, $symptoms, $diagnosis, $treatment, $next_visit, $vet_notes, $date, $time);

        if ($insert->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Insert failed']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'UID not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
