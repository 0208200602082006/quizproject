<?php
session_start();

/* DATABASE CONNECTION */
$con = mysqli_connect('localhost','root','','quiz_project');
if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}

$error = "";

if(isset($_POST['click'])) {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    /* CHECK EMPTY */
    if($username == "" || $email == "" || $password == ""){
        $error = "All fields are required.";
    } else {

        /* CHECK USER EXISTS */
        $checkQry = "SELECT id FROM users WHERE username=? OR email=? LIMIT 1";
        $stmt = mysqli_prepare($con, $checkQry);
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) > 0){
            $error = "Username or Email already registered.";
        } else {

            /* PASSWORD HASH */
            $hashedPassword = password_hash($password, PASSWORD_ARGON2ID);

            /* INSERT USER */
            $insertQry = "INSERT INTO users (username, email, password, role)
                          VALUES (?, ?, ?, 'user')";
            $insertStmt = mysqli_prepare($con, $insertQry);
            mysqli_stmt_bind_param($insertStmt, "sss", $username, $email, $hashedPassword);

            if(mysqli_stmt_execute($insertStmt)){
                // Generate 6-digit OTP
                $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                $otp_hash = password_hash($otp, PASSWORD_DEFAULT);
                $expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));

                // Store OTP in database
                $otp_stmt = mysqli_prepare($con, "INSERT INTO otp_verifications (email, otp_hash, expiry) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($otp_stmt, "sss", $email, $otp_hash, $expiry);
                mysqli_stmt_execute($otp_stmt);
                mysqli_stmt_close($otp_stmt);

                // Send OTP email using PHPMailer
                require 'send_otp.php';
                if (sendOtpEmail($email, $otp)) {
                    // Store email in session for verification
                    $_SESSION['pending_email'] = $email;
                    header("Location: verify_otp.php");
                    exit;
                } else {
                    $error = "Registration successful, but failed to send OTP email. Please contact support.";
                }
            } else {
                $error = "Registration failed. Try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | QuizTyping</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#3d3bc1,#16a34a);
}
.register-box{
    background:#f9cbcb;
    width:400px;
    padding:40px;
    border-radius:16px;
    box-shadow:0 10px 40px rgba(0,0,0,.15);
}
.register-box h2{
    text-align:center;
    margin-bottom:25px;
    color:#111827;
    font-size:26px;
}
.input-group{
    margin-bottom:18px;
    display:flex;
    flex-direction:column;
}
.input-group label{
    font-size:14px;
    color:#374151;
    margin-bottom:6px;
}
.input-group input{
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:8px;
    outline:none;
}
button{
    width:100%;
    padding:14px;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff;
    border:none;
    border-radius:10px;
    cursor:pointer;
}
button:hover{
    opacity:0.9;
    transform:translateY(-2px);
}
.error{
    background:#fee2e2;
    color:#b91c1c;
    padding:10px;
    border-radius:8px;
    text-align:center;
    margin-bottom:15px;
}
.login{
    text-align:center;
    margin-top:18px;
}
.login a{
    color:#16a34a;
    text-decoration:none;
    font-weight:500;
}
</style>
</head>

<body>
<div class="register-box">
    <h2>Create Account</h2>

    <?php if($error != "") echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="click">Register</button>
    </form>

    <div class="login">
        <a href="login.php">Already have an account? Login</a>
    </div>
</div>
</body>
</html>
