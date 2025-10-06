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

// Debug: Print collected variables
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

    // SMTP server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'articnineweb@gmail.com'; // Your email address
   $mail->Password = 'rqiqmuwfolbiujch';         // Your email password or app-specific password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Email sender and recipient settings
    $mail->setFrom("info@fujiotismonarch.com", "Client");
    $mail->addAddress("info@fujivertex.com", "Info");
    $mail->addAddress("sales@fujivertex.com", "Info");
    $mail->Subject = 'Client Details from Ajman';

    // Email body content
    $mail->Body = $msg;

    // Send the email and provide debug feedback
    if ($mail->send()) {
        echo "<br>Email sent successfully!<br>";
        $yourURL = "https://www.fujivertex.com/ajman" . $location;
        echo "Redirecting to: $yourURL<br>";
        echo ("<script>location.href='$yourURL'</script>");
    } else {
        echo "<br>Email could not be sent.<br>";
    }
} catch (Exception $e) {
    // Debug: Print error message if email fails
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}<br>";
}

?>
