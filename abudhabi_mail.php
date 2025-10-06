<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'mail/php/src/Exception.php';
require 'mail/php/src/PHPMailer.php';
require 'mail/php/src/SMTP.php';

$mail = new PHPMailer(true);
$mail->SMTPDebug = 2; // Debug output
$mail->Debugoutput = 'html';

try {
    // Form Data
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    $location = $_POST['location'] ?? '/thank-you';

    // Setup
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'articnineweb@gmail.com';
   $mail->Password = 'rqiqmuwfolbiujch';   // App password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipients
     $mail->setFrom("info@fujivertex.com", "Info");
    //  $mail->setFrom("gayathri@artic9.com", "Client");
    $mail->addAddress("info@fujivertex.com", "Info");
    $mail->addAddress("sales@fujivertex.com", "Info");
    // Content
    $mail->Subject = 'Client Details Abu Dhabi';
    $mail->Body = "Name: $name\nEmail: $email\nMessage: $message";

    // Send
    if ($mail->send()) {
        echo "Success! Redirecting...";
        echo "<script>window.location.href='https://www.fujivertex.com/abu-dhabi$location';</script>";
    } else {
        echo "Email not sent.";
    }
} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}
?>