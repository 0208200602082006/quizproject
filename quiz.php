<?php
session_start();
include("config/db.php");

/* VALIDATE REQUEST */
if (!isset($_GET['cat_id'], $_GET['level'])) {
    die("Invalid access");
}

$cat_id = (int)$_GET['cat_id'];
$level  = strtolower($_GET['level']);

/* FETCH SUBJECT NAME */
$catRes = mysqli_query($con, "SELECT category_name FROM category WHERE id='$cat_id'");
if (!$catRes || mysqli_num_rows($catRes) == 0) {
    die("Invalid category");
}
$category = mysqli_fetch_assoc($catRes);

/* FETCH QUESTIONS */
$qRes = mysqli_query($con,"
    SELECT * FROM quiz
    WHERE category_id='$cat_id'
    AND level='$level'
    ORDER BY RAND()
    LIMIT 15
");

$questions = [];
while ($row = mysqli_fetch_assoc($qRes)) {
    $questions[] = $row;
}

if (count($questions) == 0) {
    die("No questions available");
}

/* SET TIME BASED ON LEVEL */
$time_limits = [
    'easy' => 900,    // 15 minutes
    'medium' => 1080, // 18 minutes
    'hard' => 1200    // 20 minutes
];
$time_limit = $time_limits[$level] ?? 900;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($category['category_name']) ?> Assessment | SkillMastery Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
    :root {
        --primary: #4F46E5;
        --primary-dark: #4338CA;
        --secondary: #10B981;
        --accent: #F59E0B;
        --danger: #EF4444;
        --dark: #111827;
        --light: #F9FAFB;
        --gray-100: #F3F4F6;
        --gray-200: #E5E7EB;
        --gray-600: #4B5563;
        --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gradient-card: linear-gradient(135deg, #FFFFFF 0%, #F8FAFC 100%);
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
        padding: 20px;
    }

    .assessment-wrapper {
        max-width: 1000px;
        margin: 0 auto;
    }

    /* Assessment Header */
    .assessment-header {
        background: white;
        border-radius: var(--radius-lg);
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        position: relative;
        overflow: hidden;
    }

    .assessment-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .subject-info h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .level-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(79, 70, 229, 0.1);
        color: var(--primary);
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        border: 1px solid rgba(79, 70, 229, 0.2);
    }

    .level-badge i {
        font-size: 0.8rem;
    }

    .assessment-stats {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
    }

    .stat-item {
        text-align: center;
    }

    .stat-value {
        display: block;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary);
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    .timer-container {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 15px 25px;
        border-radius: var(--radius-md);
        font-weight: 600;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
    }

    .timer-container.warning {
        background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        animation: pulse 1s infinite;
    }

    .timer-container.danger {
        background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
        animation: pulse 0.5s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    /* Progress Bar */
    .progress-container {
        margin-top: 25px;
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .progress-label {
        font-size: 0.875rem;
        color: var(--gray-600);
        font-weight: 500;
    }

    .progress-bar {
        height: 8px;
        background: var(--gray-200);
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        width: 0%;
        transition: width 0.3s ease;
        border-radius: 4px;
    }

    /* Questions Container */
    .questions-container {
        background: white;
        border-radius: var(--radius-lg);
        padding: 40px;
        margin-bottom: 40px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
    }

    /* Question Card */
    .question-card {
        background: var(--light);
        border-radius: var(--radius-md);
        padding: 30px;
        margin-bottom: 25px;
        border: 1px solid var(--gray-200);
        transition: var(--transition);
    }

    .question-card:last-child {
        margin-bottom: 0;
    }

    .question-card:hover {
        border-color: var(--primary);
        box-shadow: var(--shadow-sm);
    }

    .question-header {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 20px;
    }

    .question-number {
        background: var(--primary);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .question-text {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark);
        line-height: 1.5;
        flex: 1;
    }

    /* Options */
    .options-container {
        display: grid;
        gap: 12px;
    }

    .option-label {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 18px 20px;
        background: white;
        border: 2px solid var(--gray-200);
        border-radius: var(--radius-md);
        cursor: pointer;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .option-label:hover {
        border-color: var(--primary);
        background: rgba(79, 70, 229, 0.02);
        transform: translateX(5px);
    }

    .option-label.selected {
        border-color: var(--primary);
        background: rgba(79, 70, 229, 0.05);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .option-radio {
        display: none;
    }

    .custom-radio {
        width: 22px;
        height: 22px;
        border: 2px solid var(--gray-300);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: var(--transition);
    }

    .option-label.selected .custom-radio {
        border-color: var(--primary);
        background: var(--primary);
    }

    .custom-radio::after {
        content: '';
        width: 10px;
        height: 10px;
        background: white;
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .option-label.selected .custom-radio::after {
        opacity: 1;
    }

    .option-text {
        font-size: 1rem;
        color: var(--dark);
        flex: 1;
        line-height: 1.4;
    }

    .option-key {
        background: var(--gray-100);
        color: var(--gray-600);
        width: 30px;
        height: 30px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    /* Submit Section */
    .submit-section {
        text-align: center;
        padding: 40px 0;
    }

    .submit-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: linear-gradient(135deg, var(--secondary) 0%, #047857 100%);
        color: white;
        padding: 18px 40px;
        border-radius: var(--radius-md);
        border: none;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    }

    .submit-btn:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 15px 30px rgba(16, 185, 129, 0.4);
    }

    .submit-btn:active {
        transform: translateY(-1px);
    }

    .submit-btn i {
        transition: transform 0.3s ease;
    }

    .submit-btn:hover i {
        transform: translateX(5px);
    }

    /* Questions Navigation */
    .questions-nav {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .nav-btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: 2px solid var(--gray-200);
        background: white;
        color: var(--gray-600);
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .nav-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
        transform: translateY(-2px);
    }

    .nav-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .nav-btn.answered {
        background: var(--secondary);
        color: white;
        border-color: var(--secondary);
    }

    /* Footer */
    .assessment-footer {
        text-align: center;
        padding: 30px 0;
        color: var(--gray-600);
        font-size: 0.875rem;
        border-top: 1px solid var(--gray-200);
        margin-top: 40px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        body {
            padding: 15px;
        }
        
        .assessment-header {
            padding: 25px 20px;
        }
        
        .header-content {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }
        
        .assessment-stats {
            justify-content: center;
        }
        
        .questions-container {
            padding: 25px 20px;
        }
        
        .question-card {
            padding: 20px;
        }
        
        .question-header {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
        
        .question-text {
            font-size: 1rem;
        }
        
        .option-label {
            padding: 15px;
        }
        
        .submit-btn {
            padding: 15px 30px;
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .timer-container {
            padding: 12px 20px;
            font-size: 1rem;
        }
        
        .stat-value {
            font-size: 1.3rem;
        }
        
        .nav-btn {
            width: 40px;
            height: 40px;
        }
        
        .question-number {
            width: 35px;
            height: 35px;
            font-size: 1rem;
        }
    }
    </style>
</head>
<body>

<div class="assessment-wrapper">
    <!-- Assessment Header -->
    <div class="assessment-header">
        <div class="header-content">
            <div class="subject-info">
                <h1><?= htmlspecialchars($category['category_name']) ?></h1>
                <span class="level-badge">
                    <i class="fas fa-chart-line"></i>
                    <?= ucfirst($level) ?> Level Assessment
                </span>
            </div>
            
            <div class="assessment-stats">
                <div class="stat-item">
                    <span class="stat-value"><?= count($questions) ?></span>
                    <span class="stat-label">Questions</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value" id="timeLimit">
                        <?= floor($time_limit / 60) ?>:<?= str_pad($time_limit % 60, 2, '0', STR_PAD_LEFT) ?>
                    </span>
                    <span class="stat-label">Time Limit</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value" id="completedCount">0</span>
                    <span class="stat-label">Completed</span>
                </div>
            </div>
            
            <div class="timer-container" id="timerDisplay">
                <i class="fas fa-clock"></i>
                <span id="timer">00:00</span>
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="progress-container">
            <div class="progress-header">
                <span class="progress-label">Assessment Progress</span>
                <span class="progress-label"><span id="currentQuestion">0</span>/<?= count($questions) ?></span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>
        </div>
    </div>

    <!-- Questions Container -->
    <form id="assessmentForm" method="post" action="../quiz/userpanel/user/result.php">
        <input type="hidden" name="cat_id" value="<?= $cat_id ?>">
        <input type="hidden" name="level" value="<?= $level ?>">
        
        <div class="questions-container" id="questionsContainer">
            <?php foreach ($questions as $i => $q): 
                $options = [$q['option1'], $q['option2'], $q['option3'], $q['option4']];
                shuffle($options);
                $option_keys = ['A', 'B', 'C', 'D'];
            ?>
                <div class="question-card" id="question-<?= $i ?>" <?= $i > 0 ? 'style="display: none;"' : '' ?>>
                    <div class="question-header">
                        <div class="question-number"><?= $i + 1 ?></div>
                        <div class="question-text"><?= htmlspecialchars($q['question']) ?></div>
                    </div>
                    
                    <div class="options-container">
                        <?php foreach ($options as $j => $opt): ?>
                            <label class="option-label" data-question="<?= $i ?>" data-option="<?= $j ?>">
                                <input type="radio" 
                                       class="option-radio"
                                       name="answer[<?= $q['id'] ?>]"
                                       value="<?= htmlspecialchars($opt) ?>"
                                       data-question="<?= $i ?>">
                                <div class="custom-radio"></div>
                                <div class="option-text"><?= htmlspecialchars($opt) ?></div>
                                <div class="option-key"><?= $option_keys[$j] ?></div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Questions Navigation -->
        <div class="questions-nav" id="questionsNav">
            <?php for ($i = 0; $i < count($questions); $i++): ?>
                <button type="button" 
                        class="nav-btn <?= $i === 0 ? 'active' : '' ?>" 
                        data-question="<?= $i ?>"
                        onclick="showQuestion(<?= $i ?>)">
                    <?= $i + 1 ?>
                </button>
            <?php endfor; ?>
        </div>

        <!-- Submit Section -->
        <div class="submit-section">
            <button type="submit" class="submit-btn" id="submitBtn">
                <i class="fas fa-paper-plane"></i>
                Submit Assessment
            </button>
        </div>
    </form>

    <div class="assessment-footer">
        <p>SkillMastery Pro Assessment Platform &copy; <?php echo date('Y'); ?></p>
        <p style="margin-top: 8px; font-size: 0.75rem; opacity: 0.7;">
            Do not refresh or navigate away from this page during the assessment
        </p>
    </div>
</div>

<script>
// Assessment Configuration
const totalQuestions = <?= count($questions) ?>;
let currentQuestion = 0;
let timeLeft = <?= $time_limit ?>;
let timerInterval;
let answers = new Array(totalQuestions).fill(null);

// Initialize timer
function startTimer() {
    updateTimerDisplay();
    timerInterval = setInterval(() => {
        timeLeft--;
        updateTimerDisplay();
        
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            document.getElementById('assessmentForm').submit();
        }
    }, 1000);
}

// Update timer display
function updateTimerDisplay() {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    const timerDisplay = document.getElementById('timer');
    const timerContainer = document.getElementById('timerDisplay');
    
    timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    
    // Update timer style based on remaining time
    timerContainer.classList.remove('warning', 'danger');
    if (timeLeft <= 300) { // 5 minutes
        timerContainer.classList.add('danger');
    } else if (timeLeft <= 600) { // 10 minutes
        timerContainer.classList.add('warning');
    }
}

// Show specific question
function showQuestion(index) {
    // Hide all questions
    document.querySelectorAll('.question-card').forEach(card => {
        card.style.display = 'none';
    });
    
    // Show selected question
    document.getElementById(`question-${index}`).style.display = 'block';
    currentQuestion = index;
    
    // Update navigation buttons
    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.classList.remove('active');
        const btnIndex = parseInt(btn.dataset.question);
        btn.classList.toggle('answered', answers[btnIndex] !== null);
    });
    
    document.querySelector(`.nav-btn[data-question="${index}"]`).classList.add('active');
    
    // Update progress
    updateProgress();
}

// Update progress bar and counters
function updateProgress() {
    const answeredCount = answers.filter(answer => answer !== null).length;
    const progressPercent = (answeredCount / totalQuestions) * 100;
    
    document.getElementById('completedCount').textContent = answeredCount;
    document.getElementById('currentQuestion').textContent = answeredCount;
    document.getElementById('progressFill').style.width = `${progressPercent}%`;
}

// Handle option selection
document.querySelectorAll('.option-label').forEach(label => {
    label.addEventListener('click', function() {
        const questionIndex = parseInt(this.dataset.question);
        const optionIndex = parseInt(this.dataset.option);
        
        // Remove selected class from all options in this question
        document.querySelectorAll(`.option-label[data-question="${questionIndex}"]`).forEach(opt => {
            opt.classList.remove('selected');
        });
        
        // Add selected class to clicked option
        this.classList.add('selected');
        
        // Mark radio as checked
        const radio = this.querySelector('.option-radio');
        radio.checked = true;
        
        // Store answer
        answers[questionIndex] = optionIndex;
        
        // Update navigation button
        const navBtn = document.querySelector(`.nav-btn[data-question="${questionIndex}"]`);
        navBtn.classList.add('answered');
        
        // Update progress
        updateProgress();
        
        // Auto-advance to next question after 1 second
        setTimeout(() => {
            if (questionIndex < totalQuestions - 1) {
                showQuestion(questionIndex + 1);
            }
        }, 1000);
    });
});

// Initialize assessment
document.addEventListener('DOMContentLoaded', function() {
    startTimer();
    updateProgress();
    
    // Submit button confirmation
    document.getElementById('submitBtn').addEventListener('click', function(e) {
        const answeredCount = answers.filter(answer => answer !== null).length;
        const unansweredCount = totalQuestions - answeredCount;
        
        if (unansweredCount > 0) {
            if (!confirm(`You have ${unansweredCount} unanswered question(s). Are you sure you want to submit?`)) {
                e.preventDefault();
            }
        }
    });
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowRight' && currentQuestion < totalQuestions - 1) {
            showQuestion(currentQuestion + 1);
        } else if (e.key === 'ArrowLeft' && currentQuestion > 0) {
            showQuestion(currentQuestion - 1);
        }
    });
});
</script>

</body>
</html>