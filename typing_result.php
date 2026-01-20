<?php
if(!isset($_POST['wpm'])){
    header("location: typing_test.php");
    exit();
}

$wpm = $_POST['wpm'];
$cpm = $_POST['cpm'];
$errors = $_POST['errors'];
$accuracy = $_POST['accuracy'];
$time = $_POST['time'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Typing Result</title>

<style>
body{
    background:#f4f7ff;
    font-family:Arial;
}
.container{
    max-width:700px;
    margin:80px auto;
    background:#fff;
    padding:40px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    text-align:center;
}
h1{
    color:#5b5bf0;
    margin-bottom:30px;
}
.result{
    font-size:20px;
    margin:12px 0;
}
.good{color:green;}
.bad{color:red;}
button{
    margin-top:25px;
    padding:14px 40px;
    background:#5b5bf0;
    color:#fff;
    border:none;
    border-radius:10px;
    font-size:16px;
    cursor:pointer;
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container">
<h1>Typing Test Result</h1>

<p class="result"><b>Time:</b> <?php echo $time; ?> seconds</p>
<p class="result"><b>WPM:</b> <?php echo $wpm; ?></p>
<p class="result"><b>CPM:</b> <?php echo $cpm; ?></p>
<p class="result bad"><b>Errors:</b> <?php echo $errors; ?></p>
<p class="result good"><b>Accuracy:</b> <?php echo $accuracy; ?>%</p>

<button onclick="window.location.href='typing_test.php'">
Try Again
</button>

</div>

<?php include 'footer.php'; ?>

</body>
</html>
