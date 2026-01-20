<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("config/db.php");
include("navbar.php");

/* VALIDATE SEMESTER */
if (!isset($_GET['semester_id'])) {
    header("Location: start_quiz.php");
    exit;
}

$semester_id = (int)$_GET['semester_id'];

/* FETCH SEMESTER INFO */
$semRes = mysqli_query($con, "SELECT * FROM semesters WHERE id='$semester_id'");
if (mysqli_num_rows($semRes) == 0) {
    header("Location: courses.php");
    exit;
}
$semester = mysqli_fetch_assoc($semRes);

/* FETCH CATEGORIES */
$categories = mysqli_query($con, "
    SELECT * FROM category 
    WHERE semester_id='$semester_id'
    ORDER BY category_name
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($semester['semester_name']) ?> - Subjects | SkillMastery Pro</title>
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
        --gradient-subject: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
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
        max-width: 1400px;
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

    .semester-badge {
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

    .semester-highlight {
        background: var(--gradient-subject);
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

    /* Subjects Grid */
    .subjects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .subject-card {
        background: var(--gradient-card);
        border-radius: var(--radius-lg);
        padding: 40px 32px;
        text-align: center;
        transition: var(--transition);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .subject-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        opacity: 0;
        transition: var(--transition);
    }

    .subject-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary);
    }

    .subject-card:hover::before {
        opacity: 1;
    }

    .subject-icon {
        width: 70px;
        height: 70px;
        background: var(--gradient-subject);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        color: white;
        font-size: 1.75rem;
        transition: var(--transition);
    }

    .subject-card:hover .subject-icon {
        transform: scale(1.1) rotate(10deg);
    }

    .subject-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 15px;
    }

    .subject-meta {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 25px;
        font-size: 0.875rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--gray-600);
        background: var(--gray-100);
        padding: 6px 12px;
        border-radius: 20px;
    }

    .meta-item i {
        color: var(--primary);
        font-size: 0.8rem;
    }

    .subject-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--primary);
        color: white;
        padding: 12px 24px;
        border-radius: var(--radius-md);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: 2px solid var(--primary);
        font-size: 0.95rem;
    }

    .subject-btn:hover {
        background: white;
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79, 70, 229, 0.2);
    }

    .subject-btn i {
        transition: transform 0.3s ease;
    }

    .subject-btn:hover i {
        transform: translateX(4px);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        grid-column: 1 / -1;
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--gray-200);
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 1.8rem;
        color: var(--gray-600);
        margin-bottom: 10px;
    }

    .page-footer {
        text-align: center;
        margin-top: 80px;
        padding-top: 40px;
        border-top: 1px solid var(--gray-200);
        color: var(--gray-600);
        font-size: 0.875rem;
    }

    /* Quick Actions */
    .quick-actions {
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
        padding: 12px 24px;
        border-radius: var(--radius-md);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: 2px solid;
    }

    .action-btn.notes {
        background: var(--secondary);
        color: white;
        border-color: var(--secondary);
    }

    .action-btn.notes:hover {
        background: white;
        color: var(--secondary);
        transform: translateY(-2px);
    }

    .action-btn.materials {
        background: var(--accent);
        color: white;
        border-color: var(--accent);
    }

    .action-btn.materials:hover {
        background: white;
        color: var(--accent);
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .page-wrapper {
            padding: 30px 15px;
        }
        
        .page-title {
            font-size: 2rem;
        }
        
        .subjects-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .subject-card {
            padding: 30px 20px;
        }
        
        .breadcrumb-nav {
            justify-content: center;
        }
        
        .subject-meta {
            flex-direction: column;
            gap: 10px;
        }
    }

    @media (max-width: 480px) {
        .page-title {
            font-size: 1.6rem;
        }
        
        .semester-badge {
            padding: 8px 20px;
            font-size: 0.75rem;
        }
        
        .quick-actions {
            flex-direction: column;
            align-items: center;
        }
        
        .action-btn {
            width: 100%;
            max-width: 300px;
            justify-content: center;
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
        <a href="semesters.php?course_id=<?= urlencode($semester['course_name']) ?>" class="breadcrumb-link">
            <i class="fas fa-calendar-alt"></i>
            <span>Semesters</span>
        </a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-link" style="background: var(--primary); color: white;">
            <i class="fas fa-book-open"></i>
            <span><?= htmlspecialchars($semester['semester_name']) ?></span>
        </span>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <span class="semester-badge">
            <i class="fas fa-graduation-cap"></i> Academic Subjects
        </span>
        <h1 class="page-title">
            <span class="semester-highlight"><?= htmlspecialchars($semester['semester_name']) ?></span> Subjects
        </h1>
        <p class="page-subtitle">
            Select a subject to access comprehensive learning materials, assessments, and study resources
        </p>
        
        <div class="quick-actions">
            <a href="notes.php?course=<?= urlencode($semester['course_name']) ?>&semester=<?= urlencode($semester['semester_name']) ?>" 
               class="action-btn notes">
                <i class="fas fa-sticky-note"></i>
                View Study Notes
            </a>
            <a href="materials.php?semester=<?= $semester_id ?>" class="action-btn materials">
                <i class="fas fa-file-pdf"></i>
                Access Materials
            </a>
        </div>
    </div>

    <!-- Subjects Grid -->
    <div class="subjects-grid">
        <?php if (mysqli_num_rows($categories) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($categories)): ?>
                <a href="start_quiz.php?cat_id=<?= $row['id'] ?>" class="subject-card">
                    <div class="subject-icon">
                        <i class="fas fa-atom"></i>
                    </div>
                    <h3 class="subject-title"><?= htmlspecialchars($row['category_name']) ?></h3>
                    <div class="subject-meta">
                        <span class="meta-item">
                            <i class="fas fa-question-circle"></i>
                            <span>Quiz Available</span>
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span>Multiple Levels</span>
                        </span>
                    </div>
                    <span class="subject-btn">
                        Start Assessment
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3>No Subjects Available</h3>
                <p>Subjects for this semester are currently being developed.</p>
                <a href="semesters.php?course_id=<?= urlencode($semester['course_name']) ?>" 
                   class="subject-btn" style="margin-top: 20px;">
                    <i class="fas fa-arrow-left"></i>
                    Back to Semesters
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="page-footer">
        <p><?= htmlspecialchars($semester['semester_name']) ?> Curriculum &copy; <?php echo date('Y'); ?></p>
        <p style="margin-top: 8px; font-size: 0.75rem; opacity: 0.7;">
            Displaying <?= mysqli_num_rows($categories) ?> academic subjects
        </p>
    </div>
</div>

</body>
</html>