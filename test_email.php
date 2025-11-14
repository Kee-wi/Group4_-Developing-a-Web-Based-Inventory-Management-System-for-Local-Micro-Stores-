<?php
require_once 'vendor/autoload.php';
include 'db_connect.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
    $mail = new PHPMailer(true);
    
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'mkradonis@tip.edu.ph';
    $mail->Password = 'iyyc qnez xnqq tkex';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('no-reply@kioskbuddy.com', 'Kiosk Stock Buddy');
    $mail->addAddress('mkradonis@tip.edu.ph', 'Test');

    $mail->Subject = 'Test Email';
    $mail->Body = 'This is a test email to check PHPMailer.';

    if ($mail->send()) {
        echo "Email sent successfully.";
    } else {
        echo "Failed to send email.";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>