<?php
session_start();
include '../conn.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Sanitize input
$firstname = trim($_POST['firstname']);
$lastname = trim($_POST['lastname']);
$email = trim($_POST['email']);
$contact = trim($_POST['ContactNumber']);
$address = trim($_POST['address']);

// Handle profile picture upload (optional)
$pic_path = null;

if (isset($_FILES['pic']) && $_FILES['pic']['error'] === UPLOAD_ERR_OK) {
    $fileTmp = $_FILES['pic']['tmp_name'];
    $fileName = basename($_FILES['pic']['name']);
    $targetDir = "../uploads/profile/";
    $targetFile = $targetDir . time() . "_" . $fileName;

    // Create folder if not exists
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    if (move_uploaded_file($fileTmp, $targetFile)) {
        $pic_path = str_replace("../", "", $targetFile); // store relative path
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload profile picture']);
        exit;
    }
}

// Update query
$sql = "UPDATE information SET 
            firstname = ?, 
            lastname = ?, 
            email = ?, 
            ContactNumber = ?, 
            address = ?";

if ($pic_path) {
    $sql .= ", pic = ?";
}

$sql .= " WHERE user_id = ?";

$stmt = $conn->prepare($sql);

if ($pic_path) {
    $stmt->bind_param("ssssssi", $firstname, $lastname, $email, $contact, $address, $pic_path, $user_id);
} else {
    $stmt->bind_param("sssssi", $firstname, $lastname, $email, $contact, $address, $user_id);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
}
?>
