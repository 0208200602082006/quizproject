<?php
session_start();
$con = mysqli_connect('localhost','root','','quiz_project');
if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}

$error = "";

if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password']; // raw password

    // FETCH USER BY USERNAME
    $qry = "SELECT * FROM users WHERE username='$username' LIMIT 1";
    $res = mysqli_query($con, $qry);

    if(mysqli_num_rows($res) == 1) {
        $row = mysqli_fetch_assoc($res);

        // VERIFY PASSWORD USING ARGON2ID
        if(password_verify($password, $row['password'])){
            // Check if email is verified
            if($row['verified'] == 1){
                $_SESSION['id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];

                if($row['role'] == 'admin'){
                    header("Location: ../quiz/adminpanel/admin/admindashboard.php");
                } else {
                    header("Location: ../quiz/home.php");
                }
                exit();
            } else {
                // Email not verified - redirect to verification page
                $_SESSION['pending_email'] = $row['email'];
                header("Location: verify_otp.php");
                exit();
            }
        } else {
            $error = "Invalid Username or Password";
        }
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | QuizTyping</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{min-height:100vh;display:flex;justify-content:center;align-items:center;background:linear-gradient(135deg,#3d3bc1,#16a34a);}
.login-box{background:#fff;width:400px;padding:40px;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,.15);}
.login-box h2{text-align:center;margin-bottom:25px;}
.input-group{margin-bottom:18px;display:flex;flex-direction:column;}
.input-group label{font-size:14px;color:#374151;margin-bottom:6px;}
.input-group input{padding:12px;border:1px solid #d1d5db;border-radius:8px;outline:none;}
button{width:100%;padding:14px;background:#22c55e;border:none;color:white;border-radius:10px;cursor:pointer;}
button:hover{opacity:0.9;transform:translateY(-2px);}
.error{background:#fee2e2;color:#b91c1c;padding:10px;border-radius:8px;margin-bottom:15px;text-align:center;font-size:14px;}
.login-link{text-align:center;margin-top:18px;font-size:14px;}
.login-link a{color:#16a34a;text-decoration:none;font-weight:500;}
.login-link a:hover{text-decoration:underline;}
</style>
</head>
<body>
<div class="login-box">
<h2>Login</h2>

<?php if($error != "") { echo "<div class='error'>$error</div>"; } ?>

<form method="POST">
    <div class="input-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter your username" required>
    </div>
    <div class="input-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>
    </div>
    <button type="submit" name="login">Login</button>
</form>

<div class="login-link">
    <a href="register.php">Don't have an account? Register</a>
</div>
</div>
</body>
</html>