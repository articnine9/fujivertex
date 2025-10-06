<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'mail/php/src/Exception.php';
require 'mail/php/src/PHPMailer.php';
require 'mail/php/src/SMTP.php';

// Collect form data
$name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    $location = $_POST['location'] ?? '/thank-you';

// Debug: Print variables for confirmation
echo "<strong>Debug Output:</strong><br>";
echo "Name: $name<br>";
echo "Email: $email<br>";
echo "Message: $message<br>";
echo "Location: $location<br>";

// Create the email message body
$msg = "Name:\t$name\nEmail:\t$email\nMessage:\t$message";

try {
    $mail = new PHPMailer(true);

    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'articnineweb@gmail.com'; // Your email address
   $mail->Password = 'rqiqmuwfolbiujch';         // Your email password or app-specific password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipient settings
    $mail->setFrom("info@fujivertex.com", "Info");
    $mail->addAddress("info@fujivertex.com", "Info");
    $mail->addAddress("sales@fujivertex.com", "Info");
    $mail->Subject = 'Client Details Ajman';

    // Message body
    $mail->Body = $msg;

    // Send the email
    if ($mail->send()) {
        echo "<br>Email sent successfully!<br>";
        $yourURL = "https://www.fujivertex.com/ajman" . $location;
        echo "Redirecting to: $yourURL<br>";
        echo ("<script>location.href='$yourURL'</script>");
    } else {
        echo "<br>Failed to send the email.<br>";
    }
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}<br>";
}

?>
