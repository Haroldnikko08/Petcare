<?php
ob_start();
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

include '../conn.php';

file_put_contents("debug_log.txt", "POST:\n" . print_r($_POST, true), FILE_APPEND);
file_put_contents("debug_log.txt", "FILES:\n" . print_r($_FILES, true), FILE_APPEND);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? '';
    $rfid_uid = $_POST['rfid_uid'] ?? '';
    $petname = $_POST['petname'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $age = $_POST['age'] ?? '';
    $dob = $_POST['dob'] ?? ''; // optional if you want to store it
    $species = $_POST['species'] ?? '';
    $breed = $_POST['breed'] ?? '';



    if (isset($_FILES['pet_image']) && $_FILES['pet_image']['error'] === 0) {
        $ext = strtolower(trim(pathinfo($_FILES['pet_image']['name'], PATHINFO_EXTENSION)));
            $allowed = ['jpg', 'jpeg', 'png'];

            if (!in_array($ext, $allowed)) {
                echo json_encode(['success' => false, 'message' => 'Invalid image format']);
                exit;
            }

            $filename = 'pet_' . uniqid() . '.' . $ext;
            $uploadDir = __DIR__ . '/../uploads/pets/';
            $target = $uploadDir . $filename;
            $relativePath = 'uploads/pets/' . $filename; // for DB

            // Make sure folder exists
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
        if (move_uploaded_file($_FILES['pet_image']['tmp_name'], $target)) {
            $species = $_POST['species'] ?? '';
            $breed = $_POST['breed'] ?? '';
        
            $stmt = $conn->prepare("INSERT INTO pet_info (user_id, RFID_UID, petname, gender, species, breed, petpic, age)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssssss", $user_id, $rfid_uid, $petname, $gender, $species, $breed, $filename, $age);


            $stmt->execute();
            $stmt->close();
            echo json_encode(['success' => true]);
            exit;
        }   
    } else {
        echo json_encode(['success' => false, 'message' => 'Image not uploaded']);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
file_put_contents("debug_log.txt", ob_get_contents(), FILE_APPEND);

?>
