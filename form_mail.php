<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'mail/php/src/Exception.php';
require 'mail/php/src/PHPMailer.php';
require 'mail/php/src/SMTP.php';

// Collect POST data with fallback to avoid undefined variable errors
$name = isset($_POST['name']) ? $_POST['name'] : 'N/A';
$email = isset($_POST['email']) ? $_POST['email'] : 'N/A';
$phone = isset($_POST['phone']) ? $_POST['phone'] : 'N/A';
$address = isset($_POST['address']) ? $_POST['address'] : 'N/A';
$message = isset($_POST['message']) ? $_POST['message'] : 'N/A';
$location = isset($_POST['location']) ? $_POST['location'] : '';

// Debug: Print variables
echo "<strong>Debug Output:</strong><br>";
echo "Name: $name<br>";
echo "Email: $email<br>";
echo "Phone: $phone<br>";
echo "Address: $address<br>";
echo "Message: $message<br>";
echo "Location: $location<br>";

// Prepare email message
$msg = "Name:\t$name\nEmail:\t$email\nPhone:\t$phone\nAddress:\t$address\nMessage:\t$message";

try {
    $mail = new PHPMailer(true);

    // SMTP server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'articnineweb@gmail.com'; // Replace with your email
    $mail->Password = 'rqiqmuwfolbiujch';        // Replace with your email password or app password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Email sender and recipient
   $mail->setFrom("info@fujivertex.com", "Info");
   $mail->addAddress("info@fujivertex.com", "Info");
    $mail->addAddress("sales@fujivertex.com", "Info");
    $mail->Subject = 'Client Details';

    // Email content
    $mail->Body = $msg;

    // Send email and redirect
    if ($mail->send()) {
        echo "<br>Email sent successfully!<br>";
        $yourURL = "https://www.fujivertex.com/contact" . $location;
        echo "Redirecting to: $yourURL<br>";
        echo ("<script>location.href='$yourURL'</script>");
    } else {
        echo "<br>Email could not be sent.<br>";
    }
} catch (Exception $e) {
    // Handle error and display debug information
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}<br>";
}

?>
