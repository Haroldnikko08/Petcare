<?php
include '../conn.php';

$type = isset($_GET['type']) ? $_GET['type'] : '';
$petname = isset($_GET['petname']) ? $_GET['petname'] : '';

if (empty($petname)) {
    echo json_encode(['error' => 'No pet selected']);
    exit;
}

if ($type === 'medical') {
    $stmt = $conn->prepare("
        SELECT m.Med_info, p.RFID_UID, p.petname, p.species, m.weight, m.temperature, m.symptoms, 
               m.diagnosis, m.treatment, m.next_visit, m.vet_notes, m.Date, m.Time
        FROM Medical m
        JOIN pet_info p ON m.pet_id = p.pet_id
        WHERE p.petname = ?
        ORDER BY m.Date DESC, m.Time DESC
    ");
}elseif ($type === 'vaccination') {
    $stmt = $conn->prepare("
        SELECT v.Vac_id, p.RFID_UID, p.petname,p.species, 
               v.Vaccine, v.Dosage, v.Frequency, v.Symptom, v.Disease, 
               v.Date, v.Time
        FROM vaccination v
        JOIN pet_info p ON v.pet_id = p.pet_id
        WHERE p.petname = ?
        ORDER BY v.Date DESC, v.Time DESC
    ");
} else {
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

$stmt->bind_param("s", $petname);
$stmt->execute();
$result = $stmt->get_result();

$records = [];
while ($row = $result->fetch_assoc()) {
    $records[] = $row;
}

echo json_encode($records);
?>
