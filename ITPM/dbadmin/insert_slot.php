<?php
include '../conn.php';
date_default_timezone_set('Asia/Manila');

$slots = json_decode($_POST['slots'], true);
$inserted = [];

foreach ($slots as $slot) {
    $date = $slot['date'];
    $time = $slot['time'];
    $service = $slot['service'];

    $stmt = $conn->prepare("INSERT INTO available_slots (date, time, type_of_service, status) VALUES (?, ?, ?, 'Available')");
    $stmt->bind_param("sss", $date, $time, $service);
    if ($stmt->execute()) {
        $inserted[] = [
            'id' => $stmt->insert_id,
            'date' => $date,
            'time' => $time,
            'type_of_service' => $service,
            'status' => 'Available'
        ];
    }
}



header('Content-Type: application/json');
echo json_encode($inserted);




?>
