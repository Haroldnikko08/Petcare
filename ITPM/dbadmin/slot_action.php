<?php
include '../conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $id = $_POST['slot_id'];

    if ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM available_slots WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo "Deleted";
    } elseif ($action === 'edit') {
        $date = $_POST['date'];
        $time = $_POST['time'];
        $service = $_POST['type_of_service'];

        $stmt = $conn->prepare("UPDATE available_slots SET date = ?, time = ?, type_of_service = ? WHERE id = ?");
        $stmt->bind_param("sssi", $date, $time, $service, $id);
        $stmt->execute();
        echo "Updated";
    }
}
?>
