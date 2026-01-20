<?php
// send_otp.php - Function to send OTP via Gmail SMTP using PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer classes
require 'lib/PHPMailer-6.8.0/src/Exception.php';
require 'lib/PHPMailer-6.8.0/src/PHPMailer.php';
require 'lib/PHPMailer-6.8.0/src/SMTP.php';

/**
 * Send OTP email to user
 * @param string $email Recipient email
 * @param string $otp Plain OTP (6-digit)
 * @return bool True on success, false on failure
 */
function sendOtpEmail($email, $otp) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Gmail SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'modirudra58@gmail.com'; // Your Gmail address
        $mail->Password   = 'hzwxgqdjwavfffqr'; // Your Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('modirudra58@gmail.com', 'Quiz App');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP for Email Verification - Quiz App';
        $mail->Body    = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                    .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                    .otp { font-size: 24px; font-weight: bold; color: #333; text-align: center; margin: 20px 0; background: #f8f9fa; padding: 15px; border-radius: 5px; letter-spacing: 3px; }
                    .footer { font-size: 12px; color: #666; text-align: center; margin-top: 20px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <h2>Email Verification</h2>
                    <p>Thank you for registering with Quiz App! Your One-Time Password (OTP) for email verification is:</p>
                    <div class='otp'>{$otp}</div>
                    <p>This OTP is valid for 5 minutes. Please enter it on the verification page to complete your registration.</p>
                    <p>If you did not request this, please ignore this email.</p>
                    <div class='footer'>© 2023 Quiz App. All rights reserved.</div>
                </div>
            </body>
            </html>
        ";
        $mail->AltBody = "Your OTP for email verification is: {$otp}. This OTP is valid for 5 minutes. Please enter it on the verification page to complete your registration.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log error (in production, use proper logging)
        error_log("OTP Email failed: " . $mail->ErrorInfo);
        return false;
    }
}
?>
