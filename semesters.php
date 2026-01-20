<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("config/db.php");
include("navbar.php");

/* VALIDATE COURSE */
if (!isset($_GET['course_id'])) {
    header("Location: courses.php");
    exit;
}

$course_id = (int)$_GET['course_id'];

/* FETCH COURSE NAME */
$courseRes = mysqli_query($con, "SELECT * FROM courses WHERE id='$course_id'");
if (mysqli_num_rows($courseRes) == 0) {
    header("Location: courses.php");
    exit;
}
$course = mysqli_fetch_assoc($courseRes);

/* FETCH SEMESTERS */
$semesters = mysqli_query(
    $con,
    "SELECT * FROM semesters 
     WHERE course_name='" . mysqli_real_escape_string($con, $course['course_name']) . "'
     ORDER BY semester_name"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($course['course_name']) ?> - Semesters | SkillMastery Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
    :root {
        --primary: #4F46E5;
        --primary-dark: #4338CA;
        --secondary: #10B981;
        --accent: #F59E0B;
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

    .program-badge {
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

    .course-highlight {
        background: linear-gradient(135deg, var(--primary) 0%, #7C3AED 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-subtitle {
        font-size: 1.125rem;
        color: var(--gray-600);
        max-width: 600px;
        margin: 0 auto;
        opacity: 0.9;
    }

    /* Semesters Grid */
    .semesters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .semester-card {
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

    .semester-card::before {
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

    .semester-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary);
    }

    .semester-card:hover::before {
        opacity: 1;
    }

    .semester-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        color: white;
        font-size: 1.75rem;
        transition: var(--transition);
    }

    .semester-card:hover .semester-icon {
        transform: scale(1.1) rotate(10deg);
    }

    .semester-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .semester-number {
        font-size: 0.875rem;
        color: var(--gray-600);
        background: var(--gray-100);
        padding: 4px 12px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 20px;
    }

    .semester-btn {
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

    .semester-btn:hover {
        background: white;
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79, 70, 229, 0.2);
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

    @media (max-width: 768px) {
        .page-wrapper {
            padding: 30px 15px;
        }
        
        .page-title {
            font-size: 2rem;
        }
        
        .semesters-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .semester-card {
            padding: 30px 20px;
        }
        
        .breadcrumb-nav {
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .page-title {
            font-size: 1.6rem;
        }
        
        .program-badge {
            padding: 8px 20px;
            font-size: 0.75rem;
        }
    }
    </style>
</head>
<body>

<div class="page-wrapper">
    <!-- Breadcrumb Navigation -->
    <div class="breadcrumb-nav">
        <a href="courses.php" class="breadcrumb-link">
            <i class="fas fa-arrow-left"></i>
            <span>All Programs</span>
        </a>
        <span class="breadcrumb-separator">/</span>
        <span class="breadcrumb-link" style="background: var(--primary); color: white;">
            <i class="fas fa-book"></i>
            <span><?= htmlspecialchars($course['course_name']) ?></span>
        </span>
    </div>

    <!-- Page Header -->
    <div class="page-header">
        <span class="program-badge">
            <i class="fas fa-calendar-alt"></i> Academic Semesters
        </span>
        <h1 class="page-title">
            <span class="course-highlight"><?= htmlspecialchars($course['course_name']) ?></span> Program
        </h1>
        <p class="page-subtitle">
            Select an academic semester to access subjects, study materials, and assessments
        </p>
    </div>

    <!-- Semesters Grid -->
    <div class="semesters-grid">
        <?php if (mysqli_num_rows($semesters) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($semesters)): ?>
                <a href="category.php?semester_id=<?= $row['id'] ?>" class="semester-card">
                    <div class="semester-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h3 class="semester-title"><?= htmlspecialchars($row['semester_name']) ?></h3>
                    <span class="semester-number">Semester</span>
                    <span class="semester-btn">
                        Explore Subjects
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <h3>No Semesters Available</h3>
                <p>Academic semesters for this program are currently being structured.</p>
                <a href="courses.php" class="semester-btn" style="margin-top: 20px;">
                    <i class="fas fa-arrow-left"></i>
                    Back to Programs
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="page-footer">
        <p><?= htmlspecialchars($course['course_name']) ?> Academic Program &copy; <?php echo date('Y'); ?></p>
        <p style="margin-top: 8px; font-size: 0.75rem; opacity: 0.7;">
            Displaying <?= mysqli_num_rows($semesters) ?> academic semesters
        </p>
    </div>
</div>

</body>
</html>