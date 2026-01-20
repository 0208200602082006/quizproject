<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("navbar.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us | Quiz Competition</title>

<style>
/* ================= BASE STYLE ================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Arial, sans-serif;
}

body{
    background:#f4f6ff;
    color:#1f2937;
}

/* ================= WRAPPER ================= */
.wrapper{
    max-width:1200px;
    margin:110px auto 60px;
    padding:20px;
}

/* ================= HERO ================= */
.hero{
    text-align:center;
    margin-bottom:60px;
}

.hero h1{
    font-size:42px;
    font-weight:800;
    color:#2d2f39;
}

.hero p{
    margin-top:12px;
    font-size:17px;
    color:#6b7280;
    max-width:800px;
    margin-left:auto;
    margin-right:auto;
}

/* ================= SECTIONS ================= */
.section{
    background:#ffffff;
    padding:40px;
    border-radius:20px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
    margin-bottom:40px;
}

.section h2{
    font-size:28px;
    font-weight:700;
    margin-bottom:12px;
    color:#2d2f39;
}

.section p{
    font-size:15px;
    color:#4b5563;
    line-height:1.8;
}

/* ================= FEATURES ================= */
.features{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:30px;
    margin-top:30px;
}

.feature{
    background:#f9fafb;
    padding:30px;
    border-radius:18px;
    text-align:center;
    transition:0.3s;
}

.feature:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 25px rgba(0,0,0,0.12);
}

.feature h3{
    font-size:20px;
    margin-bottom:10px;
    color:#5b5bf0;
}

.feature p{
    font-size:14px;
    color:#6b7280;
}

/* ================= STATS ================= */
.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
    margin-top:30px;
}

.stat{
    text-align:center;
}

.stat h3{
    font-size:34px;
    color:#5b5bf0;
}

.stat span{
    font-size:14px;
    color:#6b7280;
}

/* ================= CTA ================= */
.cta{
    text-align:center;
    margin-top:50px;
}

.cta a{
    display:inline-block;
    padding:14px 36px;
    background:#5b5bf0;
    color:#fff;
    text-decoration:none;
    font-weight:600;
    border-radius:14px;
    transition:0.3s;
}

.cta a:hover{
    background:#4f46e5;
    box-shadow:0 10px 25px rgba(91,91,240,0.35);
}

/* ================= RESPONSIVE ================= */
@media(max-width:900px){
    .features,.stats{
        grid-template-columns:1fr;
    }
    .hero h1{
        font-size:32px;
    }
}
</style>
</head>

<body>

<div class="wrapper">

    <!-- HERO -->
    <div class="hero">
        <h1>About Our Quiz Competition</h1>
        <p>
            We provide a modern, interactive platform where learners can test
            their knowledge, improve skills, and compete with confidence.
        </p>
    </div>

    <!-- ABOUT -->
    <div class="section">
        <h2>Who We Are</h2>
        <p>
            Our Quiz Competition platform is designed to make learning engaging,
            competitive, and rewarding. We believe that knowledge grows faster
            when learning is interactive and fun. Our system supports multiple
            courses, subjects, levels, typing tests, and certificates.
        </p>
    </div>

    <!-- FEATURES -->
    <div class="section">
        <h2>What We Offer</h2>

        <div class="features">
            <div class="feature">
                <h3>🧠 Smart Quizzes</h3>
                <p>Topic-based quizzes designed to test real understanding.</p>
            </div>

            <div class="feature">
                <h3>⌨ Typing Tests</h3>
                <p>Improve speed, accuracy, and productivity.</p>
            </div>

            <div class="feature">
                <h3>🏆 Certificates</h3>
                <p>Earn certificates after completing quizzes successfully.</p>
            </div>
        </div>
    </div>

    <!-- STATS -->
    <div class="section">
        <h2>Our Impact</h2>

        <div class="stats">
            <div class="stat">
                <h3>10K+</h3>
                <span>Students</span>
            </div>
            <div class="stat">
                <h3>500+</h3>
                <span>Quizzes</span>
            </div>
            <div class="stat">
                <h3>50+</h3>
                <span>Courses</span>
            </div>
            <div class="stat">
                <h3>99%</h3>
                <span>Satisfaction</span>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="cta">
        <a href="courses.php">Start Quiz Competition</a>
    </div>

</div>

<?php include("footer.php"); ?>
    
</body>
</html>
