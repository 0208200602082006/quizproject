<?php
session_start();
include("config/db.php");

$score = $_SESSION['score'];
$total = $_SESSION['total'];
$cat   = $_SESSION['cat'];

$user_id = $_SESSION['user_id'] ?? 0; // optional
$percent = ($score / $total) * 100;

/* SAVE RESULT */
mysqli_query($con,"
    INSERT INTO results (user_id, category_id, score, total, percentage)
    VALUES ('$user_id','$cat','$score','$total','$percent')
");

/* CLEAR SESSION */
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Quiz Result</title>

<style>
body{
    background:linear-gradient(135deg,#6c4eff,#9b7bff);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial;
}
.card{
    background:#fff;
    padding:40px;
    border-radius:20px;
    width:420px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
}
.score span{
    font-size:36px;
    font-weight:bold;
    color:#6c4eff;
}
a{
    display:inline-block;
    margin-top:20px;
    padding:12px 25px;
    background:#6c4eff;
    color:#fff;
    border-radius:10px;
    text-decoration:none;
}
</style>
</head>

<body>
<div class="card">
    <h2>🎉 Quiz Completed</h2>
    <div class="score">
        <span><?= $score ?> / <?= $total ?></span>
    </div>

    <p>
        <?php
        if($percent >= 80) echo "Excellent Performance 🔥";
        elseif($percent >= 50) echo "Good Job 👍";
        else echo "Keep Practicing 💪";
        ?>
    </p>

    <a href="/quiz/result.php">View My Results</a>
</div>
</body>
</html>
