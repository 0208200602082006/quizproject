<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Advanced Typing Speed Test</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', Arial, sans-serif;
}
body{
    background:linear-gradient(135deg,#6366f1,#22c55e);
    min-height:100vh;
}

/* MAIN CONTAINER */
.container{
    max-width:1200px;
    margin:40px auto;
    padding:20px;
    text-align:center;
}

/* HEADER */
h1{
    font-size:48px;
    color:#fff;
}
.subtitle{
    color:#e0e7ff;
    margin-top:10px;
    font-size:18px;
}

/* STATS */
.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin:40px 0;
}
.stat-card{
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(10px);
    padding:25px;
    border-radius:18px;
    color:#fff;
    box-shadow:0 15px 30px rgba(0,0,0,0.15);
    transition:transform 0.3s;
}
.stat-card:hover{
    transform:translateY(-5px);
}
.stat-card h2{
    font-size:36px;
}
.stat-card span{
    font-size:14px;
    opacity:0.9;
}

/* TEST BOX */
.test-box{
    background:#fff;
    padding:30px;
    border-radius:22px;
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
    margin-top:20px;
}

/* PROGRESS */
.progress-bar{
    width:100%;
    height:12px;
    background:#e5e7eb;
    border-radius:20px;
    overflow:hidden;
    margin-bottom:8px;
}
.progress{
    height:100%;
    width:0%;
    background:linear-gradient(to right,#22c55e,#6366f1);
    transition:width 0.2s;
}

/* PARAGRAPH */
.text{
    background:#f9fafb;
    padding:22px;
    border-radius:14px;
    font-size:20px;
    line-height:1.7;
    color:#374151;
    margin:20px 0;
}

/* INPUT */
textarea{
    width:100%;
    height:130px;
    padding:16px;
    font-size:18px;
    border-radius:14px;
    border:2px solid #e5e7eb;
    resize:none;
    outline:none;
}
textarea:focus{
    border-color:#6366f1;
}

/* BUTTONS */
button{
    margin-top:20px;
    padding:14px 44px;
    background:linear-gradient(to right,#22c55e,#6366f1);
    color:#fff;
    border:none;
    border-radius:14px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}
button:hover{
    transform:scale(1.05);
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* RESULT */
#resultBox{
    display:none;
    margin-top:30px;
}

/* FEATURES */
.features{
    margin-top:60px;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:30px;
}
.feature{
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(10px);
    padding:25px;
    border-radius:20px;
    color:#fff;
}
.feature p{
    opacity:0.9;
}

/* RESPONSIVE */
@media(max-width:900px){
    .stats,.features{
        grid-template-columns:1fr;
    }
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

<h1>Typing Speed Test</h1>
<p class="subtitle">Improve your speed, accuracy and confidence</p>

<!-- STATS -->
<div class="stats">
    <div class="stat-card"><h2 id="wpm">0</h2><span>Words / Min</span></div>
    <div class="stat-card"><h2 id="cpm">0</h2><span>Characters</span></div>
    <div class="stat-card"><h2 id="errors">0</h2><span>Errors</span></div>
    <div class="stat-card"><h2 id="time">60s</h2><span>Time Left</span></div>
</div>

<!-- TEST AREA -->
<div class="test-box">
    <div class="progress-bar"><div class="progress" id="progress"></div></div>
    <p id="progressText">0% Complete</p>

    <div class="text" id="paragraph"></div>

    <textarea id="input" placeholder="Start typing here..." disabled></textarea><br>
    <button onclick="startTest()">Start Test</button>
</div>

<!-- RESULT -->
<div class="test-box" id="resultBox">
    <h2 style="color:#6366f1;">📊 Your Result</h2>
    <p style="font-size:18px;margin-top:10px;">
        WPM: <b id="r_wpm"></b> |
        CPM: <b id="r_cpm"></b> |
        Errors: <b id="r_errors"></b> |
        Accuracy: <b id="r_accuracy"></b>
    </p>
</div>

<!-- FEATURES -->
<div class="features">
    <div class="feature"><h3>⚡ Speed Boost</h3><p>Train your fingers for fast typing</p></div>
    <div class="feature"><h3>🎯 Accuracy</h3><p>Reduce mistakes and improve precision</p></div>
    <div class="feature"><h3>🏆 Progress</h3><p>Track performance every attempt</p></div>
</div>

</div>

<script>
const TOTAL_TIME = 60;
let startTime, timer, started=false;

const input = document.getElementById("input");
const paragraphDiv = document.getElementById("paragraph");

const texts = [
 "Typing is an essential skill in the digital world. Regular practice improves both speed and accuracy.",
 "Consistency and patience are the keys to mastering fast and accurate typing skills.",
 "The ability to type efficiently saves time and increases productivity in daily work."
];

paragraphDiv.innerText = texts[Math.floor(Math.random()*texts.length)];

function startTest(){
    if(started) return;
    started=true;
    input.disabled=false;
    input.value="";
    input.focus();
    startTime=Date.now();
    timer=setInterval(updateTimer,1000);
}

function updateTimer(){
    let elapsed=Math.floor((Date.now()-startTime)/1000);
    let remaining=TOTAL_TIME-elapsed;
    document.getElementById("time").innerText=remaining+"s";
    if(remaining<=0) finishTest();
}

function finishTest(){
    clearInterval(timer);
    input.disabled=true;
    started=false;

    let typed=input.value;
    let text=paragraphDiv.innerText;
    let errors=0;

    for(let i=0;i<typed.length;i++){
        if(typed[i]!==text[i]) errors++;
    }

    let cpm=typed.length;
    let wpm=Math.round(cpm/5);
    let accuracy=typed.length?Math.round(((typed.length-errors)/typed.length)*100):0;

    document.getElementById("r_wpm").innerText=wpm;
    document.getElementById("r_cpm").innerText=cpm;
    document.getElementById("r_errors").innerText=errors;
    document.getElementById("r_accuracy").innerText=accuracy+"%";

    document.getElementById("resultBox").style.display="block";
}

input.addEventListener("input",()=>{
    if(!started) return;

    let typed=input.value;
    let text=paragraphDiv.innerText;
    let errors=0;

    for(let i=0;i<typed.length;i++){
        if(typed[i]!==text[i]) errors++;
    }

    let elapsed=Math.max(1,Math.floor((Date.now()-startTime)/1000));
    let wpm=Math.round(((typed.length/5)/elapsed)*60);

    document.getElementById("wpm").innerText=wpm;
    document.getElementById("cpm").innerText=typed.length;
    document.getElementById("errors").innerText=errors;

    let progress=Math.min((typed.length/text.length)*100,100);
    document.getElementById("progress").style.width=progress+"%";
    document.getElementById("progressText").innerText=Math.round(progress)+"% Complete";
});
</script>

<?php include 'footer.php'; ?>

</body>
</html>
