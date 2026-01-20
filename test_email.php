<?php
// test_email.php - Test email configuration

echo "<h1>Email Configuration Test</h1>";

// Test 1: Check ini_get values
echo "<h2>Test 1: PHP Mail Configuration</h2>";
echo "SMTP Host: " . ini_get('SMTP') . "<br>";
echo "SMTP Port: " . ini_get('smtp_port') . "<br>";
echo "Sendmail From: " . ini_get('sendmail_from') . "<br>";
echo "Sendmail Path: " . ini_get('sendmail_path') . "<br>";

// Test 2: Try to send a test email
echo "<h2>Test 2: Sending Test Email</h2>";

$test_email = "modirudra58@gmail.com"; // Send to yourself for testing
$subject = "Test Email from Quiz App";
$message = "This is a test email to verify Gmail SMTP configuration.\n\nIf you receive this, the email system is working!";
$headers = 'From: modirudra58@gmail.com' . "\r\n" .
           'Reply-To: modirudra58@gmail.com' . "\r\n" .
           'X-Mailer: PHP/' . phpversion();

$result = mail($test_email, $subject, $message, $headers);

if ($result) {
    echo "<span style='color: green;'>✓ Test email sent successfully! Check your inbox.</span>";
} else {
    echo "<span style='color: red;'>✗ Test email failed. Check error logs.</span>";
    echo "<br><br><strong>Troubleshooting:</strong>";
    echo "<br>1. Make sure XAMPP sendmail is configured correctly";
    echo "<br>2. Check C:\\xampp\\sendmail\\sendmail.ini";
    echo "<br>3. Verify Gmail app password";
    echo "<br>4. Check PHP error logs";
}

// Test 3: Check if sendmail exists
echo "<h2>Test 3: Sendmail Executable</h2>";
$sendmail_path = "C:\\xampp\\sendmail\\sendmail.exe";
if (file_exists($sendmail_path)) {
    echo "<span style='color: green;'>✓ Sendmail executable found at: $sendmail_path</span>";
} else {
    echo "<span style='color: red;'>✗ Sendmail executable NOT found at: $sendmail_path</span>";
}
?>
