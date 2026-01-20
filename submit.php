<?php
session_start();
include("config/db.php");

$ans = $_POST['ans'];
$qid = $_POST['qid'];

$check = mysqli_query($con,
"SELECT correct_option FROM quiz WHERE id='$qid'");

$row = mysqli_fetch_assoc($check);

if($ans == $row['correct_option']){
    $_SESSION['score']++;
}

$_SESSION['qno']++;
header("Location: quiz.php");
exit;
