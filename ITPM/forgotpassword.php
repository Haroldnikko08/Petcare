<?php
// Include PHPMailer files manually
require 'phpmailer\phpmailer/src/Exception.php';
require 'phpmailer\phpmailer/src/PHPMailer.php';
require 'phpmailer\phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
include 'conn.php';

$success_message = '';
$error_message = '';
$step = 1; // Step tracker: 1 = Request, 2 = Verify, 3 = Reset Password

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['send_verification'])) {
        // Step 1: Request verification code
        $email = $_POST['email'];

        // Check if email exists in the database
        $query = "SELECT Email FROM information WHERE Email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // Email exists - generate and send verification code
            $verification_code = mt_rand(100000, 999999);
            $_SESSION['verification_code'] = $verification_code;
            $_SESSION['email'] = $email;

            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'haroldnikko.salanguit.9@gmail.com'; // Your Gmail
                $mail->Password = 'lhbq vdmz onvg fxuw'; // Your Gmail App Password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS encryption
                $mail->Port = 587; // TLS port

                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );

                $mail->setFrom('haroldnikko.salanguit.9@gmail.com', 'IntelliQ Password Recovery');
                $mail->addAddress($email); // Send to recipient's email
                $mail->isHTML(true);
                $mail->Subject = 'Your Verification Code';
                $mail->Body = '<h3>Your Verification Code</h3><p>' . $verification_code . '</p>';

                $mail->send();
                $success_message = "Verification code sent to your email!";
                $step = 2; // Move to verification step
            } catch (Exception $e) {
                $error_message = "Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            $error_message = "Email address not found in our records.";
            $step = 1;
        }
        $stmt->close();
    } elseif (isset($_POST['verify_code'])) {
        // Step 2: Verify the code
        $entered_code = $_POST['verification_code'];

        if ($entered_code == $_SESSION['verification_code']) {
            $success_message = "Verification successful! You can now set your new password.";
            $step = 3; // Move to reset password step
        } else {
            $error_message = "Please enter the correct verification code.";
            $step = 2;
        }
    } elseif (isset($_POST['reset_password'])) {
        // Step 3: Reset the password
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        $email = $_SESSION['email'];
    
        if ($new_password !== $confirm_password) {
            $error_message = "Passwords do not match. Please try again.";
            $step = 3;
        } else {
            // Directly use the new password without hashing
            $query = "UPDATE login l
                            JOIN information i ON l.login_id = i.userID
                            SET l.password = ?
                            WHERE i.Email = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ss", $new_password, $email);
    
            if ($stmt->execute()) {
                $success_message = "New Password set successfully! You can now log in.";
                unset($_SESSION['verification_code']);
                unset($_SESSION['email']);
                header("Location: login.php");
            } else {
                $error_message = "Failed to set password. Please try again.";
                $step = 3;
            }
            $stmt->close();
        }
    }
}    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Recovery</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f4f4f9;
        }
        .container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        input {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            padding: 12px;
            background-color: #e65c00; /* Violet color */
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #e65c00; /* Darker violet */
        }
        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Password Recovery</h2>
        <?php if ($success_message): ?>
            <div class="message success"><?= $success_message; ?></div>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <div class="message error"><?= $error_message; ?></div>
        <?php endif; ?>

        <?php if ($step == 1): ?>
            <!-- Step 1: Request Verification Code -->
            <form method="POST" action="">
                <label for="email">Enter your email address:</label>
                <input type="email" id="email" name="email" required>
                <button type="submit" name="send_verification">Send Verification Code</button>
            </form>
        <?php elseif ($step == 2): ?>
            <!-- Step 2: Verify Code -->
            <form method="POST" action="">
                <label for="verification_code">Enter Verification Code:</label>
                <input type="text" id="verification_code" name="verification_code" required>
                <button type="submit" name="verify_code">Verify</button>
            </form>
        <?php elseif ($step == 3): ?>
            <!-- Step 3: Reset Password -->
            <form method="POST" action="">
                <label for="new_password">New Password:</label>
                <input type="password" id="new_password" name="new_password" required>
                <label for="confirm_password">Confirm New Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
                <button type="submit" name="reset_password">Change Password</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>  