

<?php
session_start();
include '../conn.php';
header('Content-Type: application/json');
ob_start();
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Get POST JSON data
$data = json_decode(file_get_contents('php://input'), true);

// Validate the required fields
if (!isset($data['date'], $data['time'], $data['type_of_service'])) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Incomplete data provided.']);
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

if ($conn->connect_error) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

// First: Update slot
$stmt = $conn->prepare("UPDATE available_slots SET status = ?, type_of_service = ? WHERE date = ? AND time = ? AND status = 'Available'");
$status = 'Pending';
$stmt->bind_param("ssss", $status, $data['type_of_service'], $data['date'], $data['time']);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $stmt->close();

        $getSlot = $conn->prepare("SELECT id FROM available_slots WHERE date = ? AND time = ?");
        $getSlot->bind_param("ss", $data['date'], $data['time']);
        $getSlot->execute();
        $result = $getSlot->get_result();

        if ($row = $result->fetch_assoc()) {
            $slot_id = $row['id'];
            $getSlot->close();

            // INSERT with description
            $insert = $conn->prepare("INSERT INTO appointments (user_id, slot_id, description) VALUES (?, ?, ?)");
            $insert->bind_param("iis", $user_id, $slot_id, $data['description']); // Notice: iis (int, int, string)

            if ($insert->execute()) {
                ob_clean();
                echo json_encode(['success' => true]);
            } else {
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Failed to save appointment: ' . $insert->error]);
            }

            $insert->close();
        } else {
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Failed to retrieve slot ID.']);
        }
    } else {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Slot already booked or not available.']);
    }
} else {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Query error: ' . $stmt->error]);
}


// Cleanup
$conn->close();
?>

