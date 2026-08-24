<?php
// ✅ Always clear any previous output
ob_clean();
header('Content-Type: application/json');

require '../phpmailer/PHPMailer/src/Exception.php';
require '../phpmailer/PHPMailer/src/PHPMailer.php';
require '../phpmailer/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include '../conn.php';

$response = ['success' => false, 'message' => 'Unknown error'];

if (isset($_POST['approve_slot_id']) && is_numeric($_POST['approve_slot_id'])) {
    $slotId = intval($_POST['approve_slot_id']);

    // ✅ Step 1: Update slot status to 'Approved'
    $stmt = $conn->prepare("UPDATE available_slots SET status = 'Approved' WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $slotId);
        $stmt->execute();
        $stmt->close();
    } else {
        $response['message'] = 'Failed to prepare slot update.';
        echo json_encode($response);
        exit;
    }

    // ✅ Step 2: Get user and appointment info
    $stmt = $conn->prepare("
        SELECT 
            s.id AS slot_id,
            s.date,
            s.time,
            s.type_of_service,
            i.firstname,
            i.lastname,
            i.email,
            a.description
        FROM available_slots s
        LEFT JOIN appointments a ON s.id = a.slot_id
        LEFT JOIN information i ON a.user_id = i.User_id
        WHERE s.id = ?
    ");

    if ($stmt) {
        $stmt->bind_param("i", $slotId);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();

        if ($data && !empty($data['email'])) {
            // ✅ Step 3: Send email
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'haroldnikko.salanguit.9@gmail.com'; // Your Gmail
                $mail->Password = 'lhbq vdmz onvg fxuw'; // App password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('haroldnikko.salanguit.9@gmail.com', 'VetCare Appointment System');
                $mail->addAddress($data['email'], $data['firstname'] . ' ' . $data['lastname']);
                $mail->isHTML(true);
                $mail->Subject = 'Your Appointment Has Been Approved!';
                $mail->Body = "
                    <p>Hi <strong>" . htmlspecialchars($data['firstname']) . " " . htmlspecialchars($data['lastname']) . "</strong>,</p>
                    <p>Your appointment has been <strong>approved</strong>.</p>
                    <p><strong>Date:</strong> {$data['date']}<br>
                        <strong>Time:</strong> {$data['time']}<br>
                        <strong>Service:</strong> {$data['type_of_service']}<br>
                        <strong>Description:</strong> " . htmlspecialchars($data['description']) . "</p>
                    <p>Thank you for booking with us!<br><em>- VetCare Team</em></p>
                    ";

                $mail->send();
                $response = ['success' => true];
            } catch (Exception $e) {
                $response['message'] = "Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            $response['message'] = 'User email not found.';
        }
    } else {
        $response['message'] = 'Failed to prepare info retrieval.';
    }
} else {
    $response['message'] = 'Missing or invalid slot ID.';
}

// ✅ Always return clean JSON
echo json_encode($response);
exit;
