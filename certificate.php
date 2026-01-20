<?php
$username = $_GET['name']   ?? "Student Name";
$course   = $_GET['course_name'] ?? "Course Name";
$quiz     = $_GET['quiz']   ?? "Quiz Title";
$score    = $_GET['score']  ?? "0";
$date     = date("d F Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Certificate</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Inter',sans-serif;}
body{background:linear-gradient(135deg,#dbeafe,#e0f2fe);padding:50px;}
.certificate{
    max-width:900px;
    margin:auto;
    background:#fff;
    border-radius:20px;
    padding:60px 50px;
    position:relative;
    box-shadow:0 20px 50px rgba(0,0,0,0.1);
    border:6px solid #6366f1;
    text-align:center;
}
.certificate:before{
    content:"";
    position:absolute;
    inset:15px;
    border:2px dashed #a5b4fc;
    border-radius:15px;
}
.header h1{
    font-family:'Playfair Display',serif;
    font-size:44px;
    color:#4f46e5;
    font-weight:700;
}
.header p{
    font-size:18px;
    color:#6b7280;
    margin-top:8px;
}
.name{
    font-size:38px;
    font-weight:700;
    color:#111827;
    margin:25px 0;
    text-transform:uppercase;
}
.line{
    width:250px;
    height:3px;
    background:#4f46e5;
    margin:15px auto 25px;
    border-radius:2px;
}
.content{
    font-size:18px;
    color:#1f2937;
    line-height:1.8;
}
.badges{
    display:flex;
    justify-content:center;
    gap:15px;
    margin:30px 0;
}
.badge{
    padding:10px 25px;
    border-radius:25px;
    font-size:16px;
    font-weight:600;
    color:#fff;
}
.course{background:#0ea5e9;}
.quiz{background:#f97316;}
.score{background:#16a34a;}
.date{background:#6b7280;}
.actions{
    margin-top:25px;
    text-align:center;
}
.btn{
    padding:12px 30px;
    font-size:16px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    margin:6px;
}
.print{background:#4f46e5;color:#fff;}
.back{background:#2563eb;color:#fff;text-decoration:none;}
.btn:hover{opacity:.9;}
@media print{
    body{background:none;}
    .actions{display:none;}
}
</style>
</head>

<body>

<div class="certificate">
    <div class="header">
        <h1>Certificate of Achievement</h1>
        <p>This certificate is proudly presented to</p>
    </div>

    <div class="name"><?= htmlspecialchars($username) ?></div>

    <div class="line"></div>

    <div class="content">
        For successfully completing the <strong><?= htmlspecialchars($quiz) ?></strong> <br>
        under the course <strong><?= htmlspecialchars($course) ?></strong>
    </div>

    <div class="badges">
        <div class="badge course">Course: <?= htmlspecialchars($course) ?></div>
        <div class="badge quiz">Quiz: <?= htmlspecialchars($quiz) ?></div>
        <div class="badge score">Score: <?= htmlspecialchars($score) ?>%</div>
        <div class="badge date">Date: <?= $date ?></div>
    </div>
</div>

<div class="actions">
    <button class="btn print" onclick="window.print()">Print / Download</button>
    <a href="courses.php" class="btn back">Back to Quiz</a>
</div>

</body>
</html>
