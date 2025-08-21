<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include PHPMailer files directly (without Composer)
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] === "POST" 
    && isset($_POST['name'], $_POST['email'], $_POST['subject'], $_POST['message'])) {

    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration (using your Gmail details)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'mongodbmongoose1@gmail.com';  // Your Gmail
        $mail->Password   = 'tgcs nryr svou kvdh';         // Your App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender & Recipient
        $mail->setFrom($_POST['email'], $_POST['name']);
        $mail->addAddress('saifmohammed73586@gmail.com', 'Mohammed Saif');
        $mail->addReplyTo($_POST['email'], $_POST['name']);

        // Attachments
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
            $mail->addAttachment(
                $_FILES['attachment']['tmp_name'],
                $_FILES['attachment']['name']
            );
        }

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form: ' . $_POST['subject'];
        $mail->Body    = "
            <h2>New Contact Form Submission</h2>
            <p><strong>Name:</strong> " . htmlspecialchars($_POST['name']) . "</p>
            <p><strong>Email:</strong> " . htmlspecialchars($_POST['email']) . "</p>
            <p><strong>Subject:</strong> " . htmlspecialchars($_POST['subject']) . "</p>
            <p><strong>Message:</strong></p>
            <div style='padding:10px;background:#f5f5f5;border-radius:5px;'>
                " . nl2br(htmlspecialchars($_POST['message'])) . "
            </div>
        ";

        // Plain text version
        $mail->AltBody = "Name: {$_POST['name']}\nEmail: {$_POST['email']}\nSubject: {$_POST['subject']}\n\nMessage:\n{$_POST['message']}";

        $mail->send();
        
        // JSON response for AJAX
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Thank you! Your message has been sent.'
        ]);
        exit();

    } catch (Exception $e) {
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Message could not be sent. Error: ' . $mail->ErrorInfo
        ]);
        exit();
    }

} else {
    header('Content-Type: application/json');
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Please fill all required fields.'
    ]);
    exit();
}
?>