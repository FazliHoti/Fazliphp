<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

error_reporting(E_ALL);
ini_set('display_errors', 1);

$basePath = __DIR__ . '/PHPMailer/src';

if (!file_exists($basePath . '/PHPMailer.php') || !file_exists($basePath . '/SMTP.php') || !file_exists($basePath . '/Exception.php')) {
    die('PHPMailer library not found. Check the PHPMailer/src path.');
}

require $basePath . '/Exception.php';
require $basePath . '/PHPMailer.php';
require $basePath . '/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$email) {
        header('Location: Send1.php?error=invalid_email');
        exit();
    }

    if ($subject === '' || $message === '') {
        header('Location: Send1.php?error=empty_fields');
        exit();
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'fazahoti58@gmail.com';
        $mail->Password = 'pwid ftop nrer dptz'; // use Gmail app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('fazahoti58@gmail.com', 'Contact Form');
        $mail->addAddress($email);
        $mail->addReplyTo('fazahoti58@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = nl2br(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));

        $mail->send();

        header('Location: Send1.php?success=1');
        exit();
    } catch (Exception $e) {
        $errorText = urlencode($e->getMessage());
        header("Location: Send1.php?error=1&info=$errorText");
        exit();
    }
}

header('Location: Send1.php');
exit();
?>
