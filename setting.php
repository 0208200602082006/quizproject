<?php
$con = mysqli_connect('localhost','root','','quiz_project');
session_start();

$id = $_SESSION['id'] ?? 0;
$username = $_SESSION['username'] ?? 'User';

// Get current user info
$qry = "SELECT * FROM users WHERE id='$id'";
$res = mysqli_query($con, $qry);
$row = mysqli_fetch_assoc($res);

// Handle profile update
if(isset($_POST['update_profile'])){
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);

    mysqli_query($con, "UPDATE users SET name='$name', email='$email' WHERE id='$id'");
    $msg = "Profile updated successfully!";
}

// Handle password change
if(isset($_POST['change_password'])){
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if($current == $row['password']){ // plain text check (for demo only)
        if($new === $confirm){
            mysqli_query($con, "UPDATE users SET password='$new' WHERE id='$id'");
            $msg = "Password changed successfully!";
        } else {
            $error = "New passwords do not match.";
        }
    } else {
        $error = "Current password is incorrect.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Settings</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Poppins',sans-serif; background:#eef2f7; padding:20px; }
.container { max-width:700px; margin:40px auto; background:#fff; padding:25px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,.1); }
h2 { margin-bottom:20px; color:#1e293b; }
label { display:block; margin-top:15px; font-weight:600; }
input[type=text], input[type=email], input[type=password] { width:100%; padding:10px; margin-top:5px; border-radius:8px; border:1px solid #ccc; }
button { margin-top:20px; padding:10px 20px; background:#2563eb; color:#fff; border:none; border-radius:8px; cursor:pointer; }
button:hover { background:#1e40af; }
.success { color:green; margin-top:10px; }
.error { color:red; margin-top:10px; }
hr { margin:30px 0; border:none; border-top:1px solid #e5e7eb; }
</style>
</head>
<body>

<div class="container">
    <h2>Profile Settings</h2>

    <?php if(isset($msg)) echo "<div class='success'>$msg</div>"; ?>
    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <!-- Profile Update -->
    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($row['name'] ?? '') ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($row['email'] ?? '') ?>" required>

        <button type="submit" name="update_profile">Update Profile</button>
    </form>

    <hr>

    <!-- Password Change -->
    <form method="POST">
        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" name="change_password">Change Password</button>
    </form>
</div>

</body>
</html>
