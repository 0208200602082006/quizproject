<?php
session_start();
include("../../config/db.php");

/* ===========================
   VALIDATE REQUEST
=========================== */
if (!isset($_POST['answer'], $_POST['cat_id'], $_POST['level'])) {
    die("Invalid access");
}

/* USER INFO */
$user_id  = $_SESSION['id'] ?? 0;
$username = $_SESSION['username'] ?? 'Guest';

$answers = $_POST['answer'];
$cat_id  = (int)$_POST['cat_id'];
$level   = ucfirst($_POST['level']); // Easy / Medium / Hard

/* ===========================
   FETCH CATEGORY DETAILS
=========================== */
$catRes = mysqli_query($con, "
    SELECT c.category_name, c.course_id, c.semester_id,
           cr.course_name, s.semester_name
    FROM category c
    JOIN courses cr ON c.course_id = cr.id
    JOIN semesters s ON c.semester_id = s.id
    WHERE c.id = '$cat_id'
");

if (!$catRes || mysqli_num_rows($catRes) == 0) {
    die("Invalid category");
}

$cat = mysqli_fetch_assoc($catRes);

/* ===========================
   FETCH QUESTIONS
=========================== */
$qRes = mysqli_query($con, "
    SELECT id, correct_option
    FROM quiz
    WHERE category_id='$cat_id'
    AND level='".strtolower($level)."'
");

if (!$qRes || mysqli_num_rows($qRes) == 0) {
    die("No questions found");
}

$total = 0;
$score = 0;

/* ===========================
   CHECK ANSWERS
=========================== */
while ($q = mysqli_fetch_assoc($qRes)) {
    $total++;
    $qid = $q['id'];

    if (isset($answers[$qid]) && trim($answers[$qid]) === trim($q['correct_option'])) {
        $score++;
    }
}

$percentage = ($total > 0) ? round(($score / $total) * 100, 2) : 0;

/* ===========================
   DETERMINE PERFORMANCE LEVEL
=========================== */
if ($percentage >= 90) {
    $performance = "Excellent";
    $performance_color = "#10B981";
    $performance_icon = "fa-trophy";
    $performance_bg = "rgba(16, 185, 129, 0.1)";
} elseif ($percentage >= 80) {
    $performance = "Very Good";
    $performance_color = "#22C55E";
    $performance_icon = "fa-star";
    $performance_bg = "rgba(34, 197, 94, 0.1)";
} elseif ($percentage >= 70) {
    $performance = "Good";
    $performance_color = "#F59E0B";
    $performance_icon = "fa-chart-line";
    $performance_bg = "rgba(245, 158, 11, 0.1)";
} elseif ($percentage >= 60) {
    $performance = "Fair";
    $performance_color = "#F97316";
    $performance_icon = "fa-check-circle";
    $performance_bg = "rgba(249, 115, 22, 0.1)";
} else {
    $performance = "Needs Improvement";
    $performance_color = "#EF4444";
    $performance_icon = "fa-redo";
    $performance_bg = "rgba(239, 68, 68, 0.1)";
}

/* ===========================
   INSERT RESULT (USERNAME ADDED)
=========================== */
$stmt = $con->prepare("
    INSERT INTO results
    (user_id, username, course_name, semester_name, category_id, level, score, total, percentage, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
");

$stmt->bind_param(
    "isssisiii",
    $user_id,
    $username,
    $cat['course_name'],
    $cat['semester_name'],
    $cat_id,
    $level,
    $score,
    $total,
    $percentage
);
$stmt->execute();
$result_id = $con->insert_id;
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment Results | SkillMastery Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
    :root {
        --primary: #4F46E5;
        --primary-dark: #4338CA;
        --secondary: #10B981;
        --accent: #F59E0B;
        --danger: #EF4444;
        --warning: #F59E0B;
        --success: #10B981;
        --dark: #111827;
        --light: #F9FAFB;
        --gray-100: #F3F4F6;
        --gray-200: #E5E7EB;
        --gray-600: #4B5563;
        --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gradient-success: linear-gradient(135deg, #10B981 0%, #047857 100%);
        --gradient-warning: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        --gradient-danger: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
        --shadow-lg: 0 10px 25px -5px rgba(0,0,0,0.15);
        --shadow-xl: 0 20px 40px -10px rgba(0,0,0,0.2);
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        color: var(--dark);
        min-height: 100vh;
        line-height: 1.6;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .result-wrapper {
        max-width: 800px;
        width: 100%;
    }

    /* Success Animation */
    .success-animation {
        text-align: center;
        margin-bottom: 30px;
    }

    .success-icon {
        width: 100px;
        height: 100px;
        background: var(--gradient-success);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 3rem;
        animation: bounce 1s ease infinite;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    /* Main Result Card */
    .result-card {
        background: white;
        border-radius: var(--radius-xl);
        padding: 40px;
        box-shadow: var(--shadow-xl);
        border: 1px solid var(--gray-200);
        position: relative;
        overflow: hidden;
    }

    .result-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    /* Header */
    .result-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .result-header h1 {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 10px;
        background: linear-gradient(135deg, var(--primary) 0%, #7C3AED 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .assessment-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(79, 70, 229, 0.1);
        color: var(--primary);
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
        border: 1px solid rgba(79, 70, 229, 0.2);
    }

    /* Performance Score */
    .performance-section {
        display: flex;
        align-items: center;
        gap: 30px;
        margin-bottom: 40px;
        background: <?= $performance_bg ?>;
        padding: 30px;
        border-radius: var(--radius-lg);
        border: 1px solid <?= $performance_color ?>30;
    }

    .score-circle {
        position: relative;
        width: 140px;
        height: 140px;
        flex-shrink: 0;
    }

    .circle-bg {
        fill: none;
        stroke: var(--gray-200);
        stroke-width: 8;
    }

    .circle-progress {
        fill: none;
        stroke: <?= $performance_color ?>;
        stroke-width: 8;
        stroke-linecap: round;
        stroke-dasharray: 440;
        stroke-dashoffset: calc(440 - (440 * <?= $percentage ?>) / 100);
        transform: rotate(-90deg);
        transform-origin: 50% 50%;
        transition: stroke-dashoffset 1s ease;
    }

    .score-value {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 2.5rem;
        font-weight: 800;
        color: <?= $performance_color ?>;
    }

    .score-percent {
        position: absolute;
        top: 70%;
        left: 50%;
        transform: translateX(-50%);
        font-size: 1rem;
        color: var(--gray-600);
    }

    .performance-details {
        flex: 1;
    }

    .performance-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: <?= $performance_color ?>;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .performance-description {
        color: var(--gray-600);
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .performance-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .stat-item {
        display: flex;
        flex-direction: column;
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--gray-600);
        margin-bottom: 5px;
    }

    .stat-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--dark);
    }

    /* Result Grid */
    .result-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .result-item {
        background: var(--gray-100);
        padding: 20px;
        border-radius: var(--radius-md);
        transition: var(--transition);
    }

    .result-item:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }

    .item-label {
        font-size: 0.875rem;
        color: var(--gray-600);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .item-value {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark);
    }

    .level-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .level-badge.easy {
        background: rgba(16, 185, 129, 0.1);
        color: #10B981;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .level-badge.medium {
        background: rgba(245, 158, 11, 0.1);
        color: #F59E0B;
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .level-badge.hard {
        background: rgba(239, 68, 68, 0.1);
        color: #EF4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    /* Action Buttons */
    .action-section {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 40px;
        flex-wrap: wrap;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 28px;
        border-radius: var(--radius-md);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: 2px solid;
        font-size: 0.95rem;
        min-width: 180px;
        justify-content: center;
    }

    .action-btn.primary {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .action-btn.primary:hover {
        background: white;
        color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);
    }

    .action-btn.secondary {
        background: white;
        color: var(--gray-700);
        border-color: var(--gray-200);
    }

    .action-btn.secondary:hover {
        background: var(--gray-100);
        border-color: var(--gray-300);
        transform: translateY(-3px);
    }

    .action-btn i {
        transition: transform 0.3s ease;
    }

    .action-btn:hover i {
        transform: translateX(5px);
    }

    /* Recommendations */
    .recommendations {
        background: linear-gradient(135deg, #FEF3C7 0%, #FFFBEB 100%);
        border-radius: var(--radius-lg);
        padding: 25px;
        margin-top: 30px;
        border: 1px solid #FCD34D;
    }

    .recommendations h3 {
        font-size: 1.1rem;
        color: #92400E;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .recommendations ul {
        list-style: none;
        padding: 0;
    }

    .recommendations li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 10px;
        color: #92400E;
        font-size: 0.95rem;
    }

    .recommendations li i {
        color: #F59E0B;
        margin-top: 2px;
        font-size: 0.8rem;
    }

    /* Footer */
    .result-footer {
        text-align: center;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid var(--gray-200);
        color: var(--gray-600);
        font-size: 0.875rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        body {
            padding: 15px;
        }
        
        .result-card {
            padding: 30px 20px;
        }
        
        .result-header h1 {
            font-size: 1.8rem;
        }
        
        .performance-section {
            flex-direction: column;
            text-align: center;
        }
        
        .score-circle {
            width: 120px;
            height: 120px;
        }
        
        .score-value {
            font-size: 2rem;
        }
        
        .result-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .action-section {
            flex-direction: column;
            align-items: center;
        }
        
        .action-btn {
            width: 100%;
            max-width: 300px;
        }
    }

    @media (max-width: 480px) {
        .performance-section {
            padding: 20px;
        }
        
        .score-circle {
            width: 100px;
            height: 100px;
        }
        
        .score-value {
            font-size: 1.5rem;
        }
        
        .result-header h1 {
            font-size: 1.5rem;
        }
        
        .assessment-badge {
            padding: 8px 16px;
            font-size: 0.75rem;
        }
    }
    </style>
</head>
<body>

<div class="result-wrapper">
    <!-- Success Animation -->
    <div class="success-animation">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
    </div>

    <!-- Main Result Card -->
    <div class="result-card">
        <!-- Header -->
        <div class="result-header">
            <h1>Assessment Completed!</h1>
            <span class="assessment-badge">
                <i class="fas fa-trophy"></i>
                <?= htmlspecialchars($level) ?> Level Assessment
            </span>
        </div>

        <!-- Performance Score -->
        <div class="performance-section">
            <div class="score-circle">
                <svg width="140" height="140" viewBox="0 0 140 140">
                    <circle class="circle-bg" cx="70" cy="70" r="64"></circle>
                    <circle class="circle-progress" cx="70" cy="70" r="64"></circle>
                </svg>
                <div class="score-value"><?= $percentage ?></div>
                <div class="score-percent">% Score</div>
            </div>
            
            <div class="performance-details">
                <h3 class="performance-title">
                    <i class="fas <?= $performance_icon ?>"></i>
                    <?= $performance ?>
                </h3>
                <p class="performance-description">
                    You scored <?= $score ?> out of <?= $total ?> questions correctly. 
                    <?= $performance == 'Excellent' ? 'Outstanding performance!' : 
                       ($performance == 'Very Good' ? 'Great job! Keep it up.' : 
                       ($performance == 'Good' ? 'Good effort! There\'s room for improvement.' : 
                       ($performance == 'Fair' ? 'Keep practicing to improve your score.' : 
                       'Consider reviewing the material and trying again.'))) ?>
                </p>
                
                <div class="performance-stats">
                    <div class="stat-item">
                        <span class="stat-label">Correct Answers</span>
                        <span class="stat-value" style="color: var(--success);"><?= $score ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Total Questions</span>
                        <span class="stat-value"><?= $total ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Accuracy Rate</span>
                        <span class="stat-value"><?= round(($score/$total)*100, 0) ?>%</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Difficulty Level</span>
                        <span class="stat-value">
                            <span class="level-badge <?= strtolower($level) ?>">
                                <?= htmlspecialchars($level) ?>
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Result Grid -->
        <div class="result-grid">
            <div class="result-item">
                <div class="item-label">
                    <i class="fas fa-user-graduate"></i>
                    Student
                </div>
                <div class="item-value"><?= htmlspecialchars($username) ?></div>
            </div>
            
            <div class="result-item">
                <div class="item-label">
                    <i class="fas fa-book"></i>
                    Academic Program
                </div>
                <div class="item-value"><?= htmlspecialchars($cat['course_name']) ?></div>
            </div>
            
            <div class="result-item">
                <div class="item-label">
                    <i class="fas fa-calendar-alt"></i>
                    Semester
                </div>
                <div class="item-value"><?= htmlspecialchars($cat['semester_name']) ?></div>
            </div>
            
            <div class="result-item">
                <div class="item-label">
                    <i class="fas fa-atom"></i>
                    Subject
                </div>
                <div class="item-value"><?= htmlspecialchars($cat['category_name']) ?></div>
            </div>
        </div>

        <!-- Recommendations -->
        <?php if ($percentage < 80): ?>
        <div class="recommendations">
            <h3><i class="fas fa-lightbulb"></i> Recommended Next Steps</h3>
            <ul>
                <li><i class="fas fa-check-circle"></i> Review incorrect answers in study materials</li>
                <li><i class="fas fa-check-circle"></i> Practice with <?= strtolower($level) ?> level questions again</li>
                <li><i class="fas fa-check-circle"></i> Explore additional learning resources for this topic</li>
                <li><i class="fas fa-check-circle"></i> Consider attempting medium difficulty for practice</li>
            </ul>
        </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="action-section">
            <a href="../../courses.php" class="action-btn primary">
                <i class="fas fa-home"></i>
                Back to Programs
            </a>
            <a href="../user/history.php" class="action-btn secondary">
                <i class="fas fa-history"></i>
                View Assessment History
            </a>
            <a href="/quiz/start_quiz.php?cat_id=<?= $cat_id ?>" class="action-btn secondary">
                <i class="fas fa-redo"></i>
                Retry Assessment
            </a>
        </div>

        <!-- Footer -->
        <div class="result-footer">
            <p>Assessment ID: #<?= $result_id ?> | Completed on <?= date('F j, Y') ?></p>
            <p style="margin-top: 5px; font-size: 0.75rem; opacity: 0.7;">
                Your result has been saved to your academic profile
            </p>
        </div>
    </div>
</div>

<script>
// Animate the progress circle
document.addEventListener('DOMContentLoaded', function() {
    const circle = document.querySelector('.circle-progress');
    const length = circle.getTotalLength();
    
    // Set initial state
    circle.style.strokeDasharray = length;
    circle.style.strokeDashoffset = length;
    
    // Trigger animation
    setTimeout(() => {
        circle.style.transition = 'stroke-dashoffset 1.5s ease';
        circle.style.strokeDashoffset = 'calc(440 - (440 * <?= $percentage ?>) / 100)';
    }, 500);
    
    // Add confetti effect for excellent scores
    if (<?= $percentage ?> >= 90) {
        setTimeout(() => {
            createConfetti();
        }, 1500);
    }
});

function createConfetti() {
    const colors = ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'];
    const confettiCount = 50;
    
    for (let i = 0; i < confettiCount; i++) {
        const confetti = document.createElement('div');
        confetti.style.cssText = `
            position: fixed;
            width: 10px;
            height: 10px;
            background: ${colors[Math.floor(Math.random() * colors.length)]};
            border-radius: 50%;
            top: -20px;
            left: ${Math.random() * 100}%;
            opacity: 0.8;
            z-index: 1000;
            pointer-events: none;
            transform: rotate(${Math.random() * 360}deg);
        `;
        
        document.body.appendChild(confetti);
        
        // Animate confetti
        const animation = confetti.animate([
            { transform: 'translateY(0) rotate(0deg)', opacity: 1 },
            { transform: `translateY(${window.innerHeight + 100}px) rotate(${Math.random() * 360}deg)`, opacity: 0 }
        ], {
            duration: 2000 + Math.random() * 2000,
            easing: 'cubic-bezier(0.215, 0.610, 0.355, 1)'
        });
        
        animation.onfinish = () => confetti.remove();
    }
}
</script>

</body>
</html>