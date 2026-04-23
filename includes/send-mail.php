<?php
/**
 * Helper de envío de email vía PHPMailer + SMTP Hostinger.
 * Retorna true en éxito, string con mensaje de error en fallo.
 */
function sendContactMail(string $from_name, string $from_email, string $subject, string $body) {
    $config = __DIR__ . '/../config/smtp.php';
    if (!file_exists($config)) {
        return 'Configuración SMTP no encontrada. Creá config/smtp.php a partir de config/smtp.example.php.';
    }
    require_once $config;

    $autoload = __DIR__ . '/../vendor/autoload.php';
    if (!file_exists($autoload)) {
        return 'PHPMailer no instalado. Ejecutá composer install en el servidor.';
    }
    require_once $autoload;

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress(MAIL_TO);
        $mail->addReplyTo($from_email, $from_name);

        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (PHPMailer\PHPMailer\Exception $e) {
        error_log('PHPMailer error: ' . $e->getMessage());
        return $e->getMessage();
    }
}
