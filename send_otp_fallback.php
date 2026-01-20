<?php
// send_otp_fallback.php - Fallback OTP sending without PHPMailer
// Configures Gmail SMTP dynamically

/**
 * Send OTP email to user using PHP mail() function with Gmail SMTP
 *
 * @param string $email Recipient email
 * @param string $otp Plain OTP (6-digit)
 * @return bool True on success, false on failure
 */
function sendOtpEmail($email, $otp) {
    // Configure Gmail SMTP settings dynamically
    ini_set('SMTP', 'smtp.gmail.com');
    ini_set('smtp_port', 587);
    ini_set('sendmail_from', 'modirudra58@gmail.com');

    // Also try to set sendmail path for XAMPP
    ini_set('sendmail_path', '"C:\xampp\sendmail\sendmail.exe" -t -i');

    $subject = 'Your OTP for Email Verification - Quiz App';

    $message = "
Quiz App - Email Verification

Your One-Time Password (OTP) for email verification is: {$otp}

This OTP is valid for 5 minutes. Please do not share it with anyone.

If you did not request this, please ignore this email.

© 2023 Quiz App. All rights reserved.
";

    $headers = 'From: modirudra58@gmail.com' . "\r\n" .
               'Reply-To: modirudra58@gmail.com' . "\r\n" .
               'X-Mailer: PHP/' . phpversion() . "\r\n" .
               'Content-Type: text/plain; charset=UTF-8';

    // For debugging - check error logs
    error_log("Sending OTP {$otp} to {$email}");
    error_log("SMTP Settings - Host: " . ini_get('SMTP') . ", Port: " . ini_get('smtp_port'));

    $result = mail($email, $subject, $message, $headers);

    if (!$result) {
        error_log("Mail sending failed for {$email}");
        // Try alternative approach with sendmail
        return sendOtpWithSendmail($email, $otp);
    }

    return $result;
}

/**
 * Alternative sendmail approach
 */
function sendOtpWithSendmail($email, $otp) {
    $subject = 'Your OTP for Email Verification - Quiz App';
    $message = "
Quiz App - Email Verification

Your One-Time Password (OTP) for email verification is: {$otp}

This OTP is valid for 5 minutes. Please do not share it with anyone.

If you did not request this, please ignore this email.

© 2023 Quiz App. All rights reserved.
";

    // Create a temporary email file for sendmail
    $temp_file = tempnam(sys_get_temp_dir(), 'email');
    $email_content = "To: {$email}\r\n";
    $email_content .= "Subject: {$subject}\r\n";
    $email_content .= "From: modirudra58@gmail.com\r\n";
    $email_content .= "Reply-To: modirudra58@gmail.com\r\n";
    $email_content .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $email_content .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $email_content .= $message;

    file_put_contents($temp_file, $email_content);

    // Try to send using sendmail directly
    $sendmail_cmd = '"C:\xampp\sendmail\sendmail.exe" -t < "' . $temp_file . '" 2>&1';
    $output = shell_exec($sendmail_cmd);

    unlink($temp_file); // Clean up temp file

    error_log("Sendmail output: " . $output);

    return ($output !== null && strpos($output, 'error') === false);
}
?>
