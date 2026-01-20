<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("config/db.php");
include("navbar.php");

/* VALIDATE CATEGORY */
if (!isset($_GET['cat_id'])) {
    header("Location: courses.php");
    exit;
}

$cat_id = (int)$_GET['cat_id'];

/* FETCH CATEGORY INFO */
$catRes = mysqli_query($con, "SELECT * FROM category WHERE id='$cat_id'");
if (mysqli_num_rows($catRes) == 0) {
    header("Location: courses.php");
    exit;
}

$category = mysqli_fetch_assoc($catRes);

/* QUIZ LEVELS */
$levels = [
    'easy' => ['name' => 'Beginner', 'color' => '#10B981', 'icon' => 'fa-seedling'],
    'medium' => ['name' => 'Intermediate', 'color' => '#F59E0B', 'icon' => 'fa-chart-line'],
    'hard' => ['name' => 'Advanced', 'color' => '#EF4444', 'icon' => 'fa-fire']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment Portal - <?= htmlspecialchars($category['category_name']) ?> | SkillMastery Pro</title>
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
    }

    .page-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    /* Navigation */
    .breadcrumb-nav {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }

    .breadcrumb-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--gray-600);
        text-decoration: none;
        font-weight: 500;
        padding: 10px 16px;
        border-radius: var(--radius-md);
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(10px);
        border: 1px solid var(--gray-200);
        transition: var(--transition);
    }

    .breadcrumb-link:hover {
        background: white;
        color: var(--primary);
        border-color: var(--primary);
        transform: translateY(-2px);
    }

    .breadcrumb-separator {
        color: var(--gray-300);
        font-size: 0.9rem;
    }

    /* Header */
    .page-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .subject-badge {
        display: inline-block;
        background: rgba(79, 70, 229, 0.1);
        color: var(--primary);
        padding: 10px 24px;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 20px;
        border: 1px solid rgba(79, 70, 229, 0.2);
        backdrop-filter: blur(10px);
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 16px;
        color: var(--dark);
    }

    .subject-highlight {
        background: linear-gradient(135deg, var(--primary) 0%, #7C3AED 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-subtitle {
        font-size: 1.125rem;
        color: var(--gray-600);
        max-width: 600px;
        margin: 0 auto 30px;
        opacity: 0.9;
    }

    /* Assessment Info */
    .assessment-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        max-width: 800px;
        margin: 0 auto 40px;
    }

    .info-card {
        background: white;
        padding: 25px;
        border-radius: var(--radius-lg);
        text-align: center;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--gray-200);
        transition: var(--transition);
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .info-icon {
        font-size: 2rem;
        margin-bottom: 15px;
        color: var(--primary);
    }

    .info-label {
        font-size: 0.875rem;
        color: var(--gray-600);
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .info-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
    }

    /* Levels Section */
    .levels-section {
        max-width: 800px;
        margin: 0 auto;
    }

    .levels-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .levels-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .levels-subtitle {
        color: var(--gray-600);
        font-size: 1rem;
    }

    .levels-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }

    .level-card {
        background: var(--gradient-card);
        border-radius: var(--radius-lg);
        padding: 35px 25px;
        text-align: center;
        transition: var(--transition);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .level-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        transition: var(--transition);
    }

    .level-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: var(--shadow-xl);
    }

    .level-card.easy::before {
        background: #10B981;
    }

    .level-card.medium::before {
        background: #F59E0B;
    }

    .level-card.hard::before {
        background: #EF4444;
    }

    .level-card:hover::before {
        height: 6px;
    }

    .level-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 1.75rem;
        transition: var(--transition);
    }

    .level-card.easy .level-icon {
        background: linear-gradient(135deg, #10B981, #047857);
    }

    .level-card.medium .level-icon {
        background: linear-gradient(135deg, #F59E0B, #D97706);
    }

    .level-card.hard .level-icon {
        background: linear-gradient(135deg, #EF4444, #DC2626);
    }

    .level-card:hover .level-icon {
        transform: scale(1.1) rotate(10deg);
    }

    .level-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .level-difficulty {
        font-size: 0.875rem;
        color: var(--gray-600);
        background: var(--gray-100);
        padding: 4px 12px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 20px;
    }

    .level-features {
        list-style: none;
        padding: 0;
        margin-bottom: 25px;
        text-align: left;
    }

    .level-features li {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        color: var(--gray-600);
        font-size: 0.9rem;
    }

    .level-features li i {
        color: var(--primary);
        font-size: 0.8rem;
    }

    .level-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 24px;
        border-radius: var(--radius-md);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: 2px solid;
        font-size: 0.95rem;
        cursor: pointer;
        width: 100%;
        justify-content: center;
    }

    .level-card.easy .level-btn {
        background: #10B981;
        color: white;
        border-color: #10B981;
    }

    .level-card.medium .level-btn {
        background: #F59E0B;
        color: white;
        border-color: #F59E0B;
    }

    .level-card.hard .level-btn {
        background: #EF4444;
        color: white;
        border-color: #EF4444;
    }

    .level-btn:hover {
        background: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .level-card.easy .level-btn:hover {
        color: #10B981;
    }

    .level-card.medium .level-btn:hover {
        color: #F59E0B;
    }

    .level-card.hard .level-btn:hover {
        color: #EF4444;
    }

    .level-btn i {
        transition: transform 0.3s ease;
    }

    .level-btn:hover i {
        transform: translateX(4px);
    }

    /* Instructions */
    .instructions {
        background: white;
        border-radius: var(--radius-lg);
        padding: 30px;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--gray-200);
        margin-top: 50px;
    }

    .instructions h3 {
        font-size: 1.5rem;
        color: var(--dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .instructions h3 i {
        color: var(--primary);
    }

    .instructions ul {
        list-style: none;
        padding: 0;
    }

    .instructions li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 15px;
        color: var(--gray-600);
    }

    .instructions li i {
        color: var(--primary);
        margin-top: 2px;
        font-size: 0.9rem;
    }

    /* Form */
    form {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .form-group {
        position: relative;
    }

    select {
        width: 100%;
        padding: 16px 20px;
        border-radius: var(--radius-md);
        border: 2px solid var(--gray-200);
        background: white;
        font-size: 1rem;
        font-family: 'Inter', sans-serif;
        color: var(--dark);
        appearance: none;
        cursor: pointer;
        transition: var(--transition);
    }

    select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .form-group::after {
        content: '\f078';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-600);
        pointer-events: none;
    }

    .submit-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: var(--primary);
        color: white;
        padding: 16px 32px;
        border-radius: var(--radius-md);
        border: none;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        justify-content: center;
        margin: 0 auto;
        min-width: 200px;
    }

    .submit-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
    }

    .submit-btn i {
        transition: transform 0.3s ease;
    }

    .submit-btn:hover i {
        transform: translateX(5px);
    }

    /* Page Footer */
    .page-footer {
        text-align: center;
        margin-top: 80px;
        padding-top: 40px;
        border-top: 1px solid var(--gray-200);
        color: var(--gray-600);
        font-size: 0.875rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-wrapper {
            padding: 30px 15px;
        }
        
        .page-title {
            font-size: 2rem;
        }
        
        .assessment-info {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .levels-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .level-card {
            padding: 25px 20px;
        }
        
        .breadcrumb-nav {
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .page-title {
            font-size: 1.6rem;
        }
        
        .subject-badge {
            padding: 8px 20px;
            font-size: 0.75rem;
        }
        
        .info-card {
            padding: 20px 15px;
        }
        
        .instructions {
            padding: 20px;
        }
    }
    </style>
</head>
<body>

<div class="page-wrapper">
    <!-- Breadcrumb Navigation -->
    <div class="breadcrumb-nav">
        <a href="courses.php" class="breadcrumb-link">
            <i class="fas fa-home"></i>
            <span>Programs</span>
        </a>
        <span class="breadcrumb-separator">/</span>
        <a href="category.php?semester_id=<?= $category['semester_id'] ?>" class="breadcrumb-link">
            <i class="fas fa-book-open"></i>
            <span>Subjects</span>
        </a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-link" style="background: var(--primary); color: white;">
            <i class="fas fa-clipboard-check"></i>
            <span>Assessment</span>
        </span>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <span class="subject-badge">
            <i class="fas fa-chart-bar"></i> Assessment Portal
        </span>
        <h1 class="page-title">
            <span class="subject-highlight"><?= htmlspecialchars($category['category_name']) ?></span> Assessment
        </h1>
        <p class="page-subtitle">
            Test your knowledge and track your progress with our comprehensive assessment system
        </p>

        <!-- Assessment Info -->
        <div class="assessment-info">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-question-circle"></i>
                </div>
                <div class="info-label">Questions</div>
                <div class="info-value">10-15</div>
            </div>
            
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="info-label">Duration</div>
                <div class="info-value">15-20 min</div>
            </div>
            
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="info-label">Score</div>
                <div class="info-value">Instant</div>
            </div>
            
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-redo"></i>
                </div>
                <div class="info-label">Retry</div>
                <div class="info-value">Unlimited</div>
            </div>
        </div>
    </div>

    <!-- Levels Section -->
    <div class="levels-section">
        <div class="levels-header">
            <h2 class="levels-title">Select Assessment Level</h2>
            <p class="levels-subtitle">Choose a difficulty level that matches your current proficiency</p>
        </div>

        <form method="get" action="quiz.php" id="assessmentForm">
            <input type="hidden" name="cat_id" value="<?= $cat_id ?>">
            
            <div class="levels-grid">
                <?php foreach ($levels as $key => $level): ?>
                    <div class="level-card <?= $key ?>" onclick="selectLevel('<?= $key ?>')">
                        <div class="level-icon">
                            <i class="fas <?= $level['icon'] ?>"></i>
                        </div>
                        <h3 class="level-title"><?= $level['name'] ?></h3>
                        <span class="level-difficulty"><?= ucfirst($key) ?> Level</span>
                        
                        <ul class="level-features">
                            <?php if ($key === 'easy'): ?>
                                <li><i class="fas fa-check-circle"></i> Basic concepts</li>
                                <li><i class="fas fa-check-circle"></i> 10 questions</li>
                                <li><i class="fas fa-check-circle"></i> 15 minutes</li>
                            <?php elseif ($key === 'medium'): ?>
                                <li><i class="fas fa-check-circle"></i> Intermediate topics</li>
                                <li><i class="fas fa-check-circle"></i> 12 questions</li>
                                <li><i class="fas fa-check-circle"></i> 18 minutes</li>
                            <?php else: ?>
                                <li><i class="fas fa-check-circle"></i> Advanced concepts</li>
                                <li><i class="fas fa-check-circle"></i> 15 questions</li>
                                <li><i class="fas fa-check-circle"></i> 20 minutes</li>
                            <?php endif; ?>
                        </ul>
                        
                        <button type="button" class="level-btn" data-level="<?= $key ?>">
                            Start <?= $level['name'] ?> Assessment
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="form-group" style="max-width: 400px; margin: 0 auto;">
                <select name="level" id="levelSelect" required style="display: none;">
                    <option value="">-- Select Difficulty Level --</option>
                    <?php foreach ($levels as $key => $level): ?>
                        <option value="<?= $key ?>"><?= $level['name'] ?> (<?= ucfirst($key) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="submit-btn">
                <i class="fas fa-play-circle"></i>
                Launch Assessment
            </button>
        </form>

        <!-- Instructions -->
        <div class="instructions">
            <h3><i class="fas fa-info-circle"></i> Assessment Guidelines</h3>
            <ul>
                <li><i class="fas fa-check"></i> Each assessment is timed - complete within the allocated duration</li>
                <li><i class="fas fa-check"></i> Questions are randomly selected from our extensive database</li>
                <li><i class="fas fa-check"></i> Instant results with detailed performance analysis</li>
                <li><i class="fas fa-check"></i> Progress tracking across multiple attempts</li>
                <li><i class="fas fa-check"></i> Recommended learning paths based on your performance</li>
            </ul>
        </div>
    </div>

    <div class="page-footer">
        <p>SkillMastery Pro Assessment System &copy; <?php echo date('Y'); ?></p>
        <p style="margin-top: 8px; font-size: 0.75rem; opacity: 0.7;">
            Comprehensive assessment platform for <?= htmlspecialchars($category['category_name']) ?>
        </p>
    </div>
</div>

<script>
function selectLevel(level) {
    document.getElementById('levelSelect').value = level;
    
    // Update all buttons
    document.querySelectorAll('.level-btn').forEach(btn => {
        btn.style.background = 'white';
        btn.style.color = 'var(--gray-600)';
        btn.style.borderColor = 'var(--gray-200)';
        
        if (btn.dataset.level === level) {
            if (level === 'easy') {
                btn.style.color = '#10B981';
                btn.style.borderColor = '#10B981';
            } else if (level === 'medium') {
                btn.style.color = '#F59E0B';
                btn.style.borderColor = '#F59E0B';
            } else {
                btn.style.color = '#EF4444';
                btn.style.borderColor = '#EF4444';
            }
        }
    });
    
    // Animate selection
    const selectedCard = document.querySelector(`.level-card.${level}`);
    selectedCard.style.transform = 'translateY(-8px) scale(1.02)';
    selectedCard.style.boxShadow = 'var(--shadow-xl)';
}

// Initialize with first level selected
document.addEventListener('DOMContentLoaded', function() {
    selectLevel('easy');
});
</script>

</body>
</html>