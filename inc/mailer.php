<?php
// inc/mailer.php
// returns true on success, false on failure
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendMailHTML($toEmail, $toName, $subject, $htmlBody, $altBody = '') {
    // path relative to this file -> PHPMailer in project root
    $phpMailerAutoload = __DIR__ . '/../PHPMailer/PHPMailerAutoload.php';
    $phpMailerSrcPath  = __DIR__ . '/../PHPMailer/src/';

    if (file_exists($phpMailerAutoload)) {
        require_once $phpMailerAutoload;
    } elseif (file_exists($phpMailerSrcPath . 'PHPMailer.php')) {
        require_once $phpMailerSrcPath . 'Exception.php';
        require_once $phpMailerSrcPath . 'PHPMailer.php';
        require_once $phpMailerSrcPath . 'SMTP.php';
    } else {
        error_log("PHPMailer not found");
        return false;
    }

    $mail = new PHPMailer(true);
    try {
        // Use PHP mail() function as backend
        $mail->isMail();
        $mail->setFrom('no-reply@yourdomain.com', 'YourBrand'); // update sender
        $mail->addAddress($toEmail, $toName);
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body    = $htmlBody;
        $mail->AltBody = $altBody ?: strip_tags($htmlBody);

        if ($mail->send()) {
            return true;
        }
        return false;
    } catch (Exception $e) {
        error_log('Mail error: ' . $mail->ErrorInfo);
        return false;
    }
}
