<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'mail/php/src/Exception.php';
require 'mail/php/src/PHPMailer.php';
require 'mail/php/src/SMTP.php';

// Collect and sanitize form data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$address = isset($_POST['address']) ? trim($_POST['address']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validate required fields
if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($message)) {
    echo "All fields are required!";
    exit;
}

// Prepare message
$msg = "
    <strong>Name:</strong> $name<br>
    <strong>Email:</strong> $email<br>
    <strong>Phone:</strong> $phone<br>
    <strong>Address:</strong> $address<br>
    <strong>Message:</strong><br>$message
";

try {
    $mail = new PHPMailer(true);

    // SMTP settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'articnineweb@gmail.com';        // Gmail address
    $mail->Password = 'rqiqmuwfolbiujch';              // App Password from Google
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Email headers
    $mail->setFrom('articnineweb@gmail.com', 'Website Form'); // ✅ Use same as SMTP sender                       
    $mail->addAddress('info@fujivertex.com');
    $mail->addAddress('sales@fujivertex.com');

    $mail->Subject = 'New Client Enquiry from Website';
    $mail->isHTML(true);              // Use HTML format
    $mail->Body = $msg;

    $mail->SMTPDebug = 0;             // Set to 2 if you want to debug
    $mail->Debugoutput = 'html';

    if ($mail->send()) {
        echo "Message sent successfully!";
    } else {
        echo "Failed to send the message. Error: " . $mail->ErrorInfo;
    }
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
