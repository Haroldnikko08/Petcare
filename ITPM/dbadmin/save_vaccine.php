<?php
include '../conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = $_POST['uid_vac'];
    $vaccine = $_POST['vaccine'];
    $dosage = $_POST['dosage'];
    $frequency = $_POST['frequency'];
    $symptom = $_POST['symptom'];
    $disease = $_POST['disease'];
    $date = $_POST['date_vac'];
    $time = $_POST['time_vac'];

    // Get pet_id using UID
    $stmt = $conn->prepare("SELECT pet_id FROM pet_info WHERE RFID_UID = ?");
    $stmt->bind_param("s", $uid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $pet_id = $row['pet_id'];

        $insert = $conn->prepare("INSERT INTO vaccination (pet_id, Vaccine, Dosage, Frequency, Symptom, Disease, Date, Time)
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("isssssss", $pet_id, $vaccine, $dosage, $frequency, $symptom, $disease, $date, $time);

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
