<?php
session_start();

// Check if user has pending email for verification
if (!isset($_SESSION['pending_email'])) {
    header("Location: register.php");
    exit;
}

$email = $_SESSION['pending_email'];

/* DATABASE CONNECTION */
$con = mysqli_connect('localhost','root','','quiz_project');
if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}

$error = "";
$success = "";

if(isset($_POST['verify'])) {
    $otp_input = trim($_POST['otp']);

    if(empty($otp_input)){
        $error = "Please enter the OTP.";
    } elseif(!preg_match('/^\d{6}$/', $otp_input)){
        $error = "OTP must be 6 digits.";
    } else {
        // Fetch OTP from database
        $stmt = mysqli_prepare($con, "SELECT otp_hash, expiry FROM otp_verifications WHERE email = ? ORDER BY id DESC LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $otp_hash, $expiry);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if($otp_hash && strtotime($expiry) > time()) {
            // Verify OTP
            if(password_verify($otp_input, $otp_hash)) {
                // OTP valid - mark user as verified
                $update_stmt = mysqli_prepare($con, "UPDATE users SET verified = 1 WHERE email = ?");
                mysqli_stmt_bind_param($update_stmt, "s", $email);
                mysqli_stmt_execute($update_stmt);
                mysqli_stmt_close($update_stmt);

                // Delete used OTP
                $delete_stmt = mysqli_prepare($con, "DELETE FROM otp_verifications WHERE email = ?");
                mysqli_stmt_bind_param($delete_stmt, "s", $email);
                mysqli_stmt_execute($delete_stmt);
                mysqli_stmt_close($delete_stmt);

                // Clear session
                unset($_SESSION['pending_email']);

                $success = "Email verified successfully! You can now login.";
                // Redirect to login after 2 seconds
                header("refresh:2;url=login.php");
            } else {
                $error = "Invalid OTP. Please try again.";
            }
        } else {
            $error = "OTP has expired. Please register again.";
        }
    }
}

if(isset($_POST['resend'])) {
    // Generate new OTP
    $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $otp_hash = password_hash($otp, PASSWORD_DEFAULT);
    $expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));

    // Delete old OTPs for this email
    $delete_stmt = mysqli_prepare($con, "DELETE FROM otp_verifications WHERE email = ?");
    mysqli_stmt_bind_param($delete_stmt, "s", $email);
    mysqli_stmt_execute($delete_stmt);
    mysqli_stmt_close($delete_stmt);

    // Store new OTP
    $otp_stmt = mysqli_prepare($con, "INSERT INTO otp_verifications (email, otp_hash, expiry) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($otp_stmt, "sss", $email, $otp_hash, $expiry);
    mysqli_stmt_execute($otp_stmt);
    mysqli_stmt_close($otp_stmt);

    // Send new OTP email using PHPMailer
    require 'send_otp.php';
    if (sendOtpEmail($email, $otp)) {
        $success = "New OTP sent to your email.";
    } else {
        $error = "Failed to send OTP email. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Verify OTP | QuizTyping</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{min-height:100vh;display:flex;justify-content:center;align-items:center;background:linear-gradient(135deg,#3d3bc1,#16a34a);}
.verify-box{background:#fff;width:400px;padding:40px;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,.15);}
.verify-box h2{text-align:center;margin-bottom:25px;color:#111827;font-size:26px;}
.input-group{margin-bottom:18px;display:flex;flex-direction:column;}
.input-group label{font-size:14px;color:#374151;margin-bottom:6px;}
.input-group input{padding:12px;border:1px solid #d1d5db;border-radius:8px;outline:none;text-align:center;font-size:18px;letter-spacing:2px;}
button{width:100%;padding:14px;background:#22c55e;border:none;color:white;border-radius:10px;cursor:pointer;margin-bottom:10px;}
button:hover{opacity:0.9;transform:translateY(-2px);}
.resend-btn{background:#f59e0b !important;}
.error{background:#fee2e2;color:#b91c1c;padding:10px;border-radius:8px;margin-bottom:15px;text-align:center;}
.success{background:#d1fae5;color:#065f46;padding:10px;border-radius:8px;margin-bottom:15px;text-align:center;}
.info{text-align:center;margin-bottom:15px;color:#6b7280;font-size:14px;}
</style>
</head>
<body>
<div class="verify-box">
    <h2>Verify Your Email</h2>

    <div class="info">
        We've sent a 6-digit OTP to <strong><?php echo htmlspecialchars($email); ?></strong><br>
        Please enter it below to verify your account.
    </div>

    <?php if($error != "") echo "<div class='error'>$error</div>"; ?>
    <?php if($success != "") echo "<div class='success'>$success</div>"; ?>

    <form method="POST">
        <div class="input-group">
            <label>Enter OTP</label>
            <input type="text" name="otp" maxlength="6" pattern="[0-9]{6}" required>
        </div>

        <button type="submit" name="verify">Verify OTP</button>
        <button type="submit" name="resend" class="resend-btn">Resend OTP</button>
    </form>
</div>
</body>
</html>
