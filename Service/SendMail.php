<?php

namespace Service;

use \Spark\Facades\config;
use \Spark\support\Log;

use \PHPMailer\PHPMailer\PHPMailer;
use \PHPMailer\PHPMailer\SMTP;
use \PHPMailer\PHPMailer\Exception;

ini_set('max_execution_time', 0);
require getcwd().'/vendor/autoload.php';


class SendMail
{

    protected function sendMail($to, $user, $assunto, $template)
    {
        config::env();
        $from = getenv('MAIL_FROM');
        $mail = new PHPMailer(true);
        try
        {
            // 1. Server Settings
            $mail->isSMTP();                                            // Send using SMTP
            $mail->Host       = getenv('MAIL_HOST');                     // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
            $mail->Username   = getenv('MAIL_FROM_ADDRESS');           // SMTP username
            $mail->Password   = getenv('MAIL_PASSWORD');                 // SMTP password
            $mail->SMTPSecure = 'ssl';     // Enable TLS/SSL encryption
            $mail->Port       = getenv('MAIL_PORT');                                    // TCP port to connect to
            $mail->CharSet    = 'UTF-8';
            $mail->Encoding   = 'base64';
            // 2. Recipients
            $mail->setFrom(getenv('MAIL_FROM_ADDRESS'),$from);
            $mail->addAddress($to, $user); // Add a recipient
            // 3. Content Formatting
            $mail->isHTML(true);                                        // Set email format to HTML
            $mail->Subject = $assunto;
            // Inline styling is highly recommended for email templates
            $mail->Body  = $template;
            $mail->send();
            return;
        }
        catch (\Exception $e)
        {
            Log::critical("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }
    }
}