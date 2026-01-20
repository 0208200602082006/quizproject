<?php
$con = mysqli_connect('localhost','root','','quiz_project');
session_start();

$id = $_SESSION['id'] ?? 0;
$username = $_SESSION['username'] ?? 'User';

// Handle new support message
if(isset($_POST['submit_ticket'])){
    $subject = mysqli_real_escape_string($con, $_POST['subject']);
    $message = mysqli_real_escape_string($con, $_POST['message']);

    mysqli_query($con, "INSERT INTO support_tickets(user_id, subject, message, status, created_at) 
                       VALUES('$id','$subject','$message','Pending', NOW())");
    $msg = "Your query has been submitted successfully!";
}

// Fetch previous tickets
$tickets = mysqli_query($con, "SELECT * FROM support_tickets WHERE user_id='$id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Help & Support</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
body{font-family:'Poppins',sans-serif; background:#eef2f7; padding:20px;}
.container{max-width:800px;margin:40px auto;background:#fff;padding:25px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,.1);}
h2{margin-bottom:20px;color:#1e293b;}
label{display:block;margin-top:15px;font-weight:600;}
input[type=text], textarea{width:100%;padding:10px;margin-top:5px;border-radius:8px;border:1px solid #ccc;}
textarea{resize:none;height:100px;}
button{margin-top:20px;padding:10px 20px;background:#2563eb;color:#fff;border:none;border-radius:8px;cursor:pointer;}
button:hover{background:#1e40af;}
.success{color:green;margin-top:10px;}
.ticket{border:1px solid #e5e7eb;padding:15px;border-radius:10px;margin-top:15px;background:#f9fafb;}
.ticket h4{margin:0;color:#1e293b;}
.ticket p{margin:5px 0;}
.ticket .status{font-weight:600;color:#2563eb;}
</style>
</head>
<body>

<div class="container">
    <h2>Help & Support</h2>

    <?php if(isset($msg)) echo "<div class='success'>$msg</div>"; ?>

    <!-- Submit New Ticket -->
    <form method="POST">
        <label>Subject</label>
        <input type="text" name="subject" required>

        <label>Message</label>
        <textarea name="message" required></textarea>

        <button type="submit" name="submit_ticket">Submit Query</button>
    </form>

    <hr style="margin:30px 0;">

    <!-- Previous Tickets -->
    <h3>Your Queries</h3>
    <?php while($t = mysqli_fetch_assoc($tickets)) { ?>
        <div class="ticket">
            <h4><?= htmlspecialchars($t['subject']) ?></h4>
            <p><?= nl2br(htmlspecialchars($t['message'])) ?></p>
            <p>Status: <span class="status"><?= $t['status'] ?></span></p>
            <p><small>Submitted on <?= date("d M Y, H:i", strtotime($t['created_at'])) ?></small></p>
        </div>
    <?php } ?>
</div>

</body>
</html>
