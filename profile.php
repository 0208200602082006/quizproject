<?php
session_start();
include("config/db.php");

/* Demo session (remove in production) */
$_SESSION['user_id'] = 1;

/* Fetch user data */
$user_id = $_SESSION['user_id'];
$query = mysqli_query($con, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($query);

$first = $user['first_name'];
$last  = $user['last_name'];
$email = $user['email'];
$phone = $user['phone'];
$initials = strtolower(substr($first,0,1).substr($last,0,1));

/* Update Profile */
if(isset($_POST['update'])){
    $fn = $_POST['first_name'];
    $ln = $_POST['last_name'];
    $ph = $_POST['phone'];

    mysqli_query($con,"UPDATE users SET 
        first_name='$fn',
        last_name='$ln',
        phone='$ph'
        WHERE id='$user_id'
    ");

    header("Location: profile.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', Arial, sans-serif;
}
body{
    background:#f4f6fb;
}

/* ===== TOP CARD ===== */
.profile-card{
    background:#fff;
    margin:30px;
    padding:25px;
    border-radius:14px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
.profile-left{
    display:flex;
    gap:20px;
    align-items:center;
}
.avatar{
    width:70px;
    height:70px;
    border-radius:50%;
    background:linear-gradient(135deg,#6366f1,#7c3aed);
    color:#fff;
    font-size:26px;
    font-weight:600;
    display:flex;
    align-items:center;
    justify-content:center;
}
.profile-info h2{
    font-size:22px;
}
.profile-info p{
    font-size:14px;
    color:#666;
    margin-top:4px;
}
.status{
    background:#d1fae5;
    color:#065f46;
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
}

/* ===== LAYOUT ===== */
.container{
    display:flex;
    gap:25px;
    margin:30px;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:240px;
    background:#fff;
    padding:20px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
.sidebar a{
    display:block;
    padding:14px;
    margin-bottom:10px;
    border-radius:10px;
    text-decoration:none;
    color:#444;
    font-weight:500;
}
.sidebar a.active{
    background:#1366ff;
    color:#fff;
}

/* ===== FORM ===== */
.content{
    flex:1;
    background:#fff;
    padding:30px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
.content h3{
    margin-bottom:20px;
}
.form-row{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}
.form-group{
    flex:1;
}
label{
    font-size:14px;
    font-weight:500;
}
input{
    width:100%;
    padding:12px;
    margin-top:6px;
    border-radius:8px;
    border:1px solid #ddd;
}
input[readonly]{
    background:#f1f3f5;
}
button{
    padding:12px 25px;
    border:none;
    border-radius:8px;
    background:#1366ff;
    color:#fff;
    font-size:15px;
    cursor:pointer;
}
</style>
</head>

<body>

<!-- TOP PROFILE -->
<div class="profile-card">
    <div class="profile-left">
        <div class="avatar"><?= $initials ?></div>
        <div class="profile-info">
            <h2><?= $first ?> <?= $last ?></h2>
            <p>✉ <?= $email ?></p>
            <p>📞 <?= $phone ?></p>
        </div>
    </div>
    <div class="status">Active</div>
</div>

<!-- MAIN SECTION -->
<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a class="active">👤 Profile</a>
        <a href="#">📄 Applications</a>
        <a href="#">⭐ Saved Jobs</a>
        <a href="#">⚙ Settings</a>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <h3>Edit Profile</h3>

        <form method="post">
            <div class="form-row">
                <div class="form-group">
                    <label>First Name *</label>
                    <input type="text" name="first_name" value="<?= $first ?>" required>
                </div>
                <div class="form-group">
                    <label>Last Name *</label>
                    <input type="text" name="last_name" value="<?= $last ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" value="<?= $email ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="text" name="phone" value="<?= $phone ?>" required>
                </div>
            </div>

            <button name="update">Save Changes</button>
        </form>
    </div>

</div>

</body>
</html>
