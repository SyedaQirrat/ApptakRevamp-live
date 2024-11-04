<?php
// Define recipient, subject, and message
$to = 'muhammad15haris@gmail.com'; // Replace with the recipient's email address
$subject = 'Test Email from PHP';
$message = 'Hello, this is a test email sent from a simple PHP script.';
$headers = 'From: khansailyas07@gmail.com' . "\r\n" . // Replace with your sender email
           'Reply-To: khansailyas07@gmail.com' . "\r\n" . // Replace with your reply-to email
           'X-Mailer: PHP/' . phpversion();

// Send the email
$success = mail($to, $subject, $message, $headers);

// Output the result
if ($success) {
    echo 'Email sent successfully.';
} else {
    echo 'Email sending failed.';
}
?>
