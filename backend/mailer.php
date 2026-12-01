<?php

require_once __DIR__ . '/smtp_config.php';

require_once __DIR__ . '/../libraries/src/Exception.php';
require_once __DIR__ . '/../libraries/src/PHPMailer.php';
require_once __DIR__ . '/../libraries/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendEmail($to, $subject, $body, $name = "")
{
    global $smtpPassword;

    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host = 'smtp-relay.brevo.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'c5ad85001@smtp-brevo.com';
        $mail->Password = $smtpPassword;

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom(
            'jannatulferdousorjita107@gmail.com',
            'Voltora'
        );

        $mail->addAddress($to, $name);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();

        return true;

    } catch (Exception $e) {

        error_log("Email Error: " . $mail->ErrorInfo);
        return false;
    }
}

?>