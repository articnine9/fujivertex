<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'mail/php/src/Exception.php';
require 'mail/php/src/PHPMailer.php';
require 'mail/php/src/SMTP.php';

// Collect form data
$name = isset($_POST['name']) ? $_POST['name'] : 'N/A';
$email = isset($_POST['email']) ? $_POST['email'] : 'N/A';
$phone = isset($_POST['phone']) ? $_POST['phone'] : 'N/A';
$address = isset($_POST['address']) ? $_POST['address'] : 'N/A';
$message = isset($_POST['message']) ? $_POST['message'] : 'N/A';
$location = isset($_POST['location']) ? $_POST['location'] : '';

// Debug: Print variables for confirmation
echo "<strong>Debug Output:</strong><br>";
echo "Name: $name<br>";
echo "Email: $email<br>";
echo "Phone: $phone<br>";
echo "Address: $address<br>";
echo "Message: $message<br>";
echo "Location: $location<br>";

// Create the email message body
$msg = "Name:\t$name\nEmail:\t$email\nPhone:\t$phone\nAddress:\t$address\nMessage:\t$message";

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
    $mail->setFrom("info@fujiotismonarch.com", "Client");
    $mail->addAddress("info@fujiotismonarch.com", "Info");
    $mail->Subject = 'Client Details from Abu Dhabi';

    // Message body
    $mail->Body = $msg;

    // Send the email
    if ($mail->send()) {
        echo "Message sent successfully!<br>";
        $yourURL = "https://www.fujivertex.com/abu-dhabi" . $location;
        echo "Redirecting to: $yourURL<br>";
        echo ("<script>location.href='$yourURL'</script>");
    } else {
        echo "Failed to send the message.<br>";
    }
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}<br>";
}

?>
