<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Logout</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', Arial, sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#4e4ef7,#6a6aff);
}

/* Card */
.logout-card{
    background:#ffffff;
    padding:40px 45px;
    border-radius:16px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
    animation:fadeIn 0.6s ease-in-out;
}

.logout-card h2{
    color:#111827;
    margin-bottom:10px;
}

.logout-card p{
    color:#6b7280;
    margin-bottom:25px;
    font-size:15px;
}

/* Button */
.logout-card a{
    display:inline-block;
    padding:12px 26px;
    background: linear-gradient(135deg,#22c55e,#16a34a);
    color:#ffffff;
    text-decoration:none;
    border-radius:10px;
    font-weight:600;
    transition:0.3s ease;
}

.logout-card a:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

/* Animation */
@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
</style>
</head>

<body>

<div class="logout-card">
    <h2>Logged Out Successfully</h2>
    <p>You have been safely logged out of your account.</p>
    <a href="/quiz/login.php">Go to Login</a>
    <a href="admindashboard.php">Go to Website</a>
</div>

</body>
</html>