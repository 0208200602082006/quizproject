<?php include("../config/db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Advanced Typing Test</title>
    <link rel="stylesheet" href="../assets/css/typing.css">
</head>
<body>

<?php include("../includes/header.php"); ?>

<div class="typing-wrapper">

    <h1>Master Your Typing Speed</h1>
    <p class="sub">Improve speed, accuracy & consistency</p>

    <!-- STATS -->
    <div class="stats">
        <div><span id="wpm">0</span><br>WPM</div>
        <div><span id="cpm">0</span><br>CPM</div>
        <div><span id="accuracy">100%</span><br>Accuracy</div>
        <div><span id="time">60</span>s<br>Time</div>
    </div>

    <!-- TEXT DISPLAY -->
    <div id="text-box"></div>
 
    <!-- INPUT -->
    <input type="text" id="input" placeholder="Start typing here..." disabled>

    <button onclick="startTest()">Start Test</button>

</div>

<script src="../assets/js/typing.js"></script>
</body>
</html>