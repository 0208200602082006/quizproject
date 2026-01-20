<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("config/db.php");
include("navbar.php");

/* FETCH COURSES */
$courses = mysqli_query($con, "SELECT * FROM courses ORDER BY course_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Programs | SkillMastery Pro</title>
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
        --gray-700: #374151;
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

    .page-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .header-badge {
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
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 16px;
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

    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .course-card {
        background: var(--gradient-card);
        border-radius: var(--radius-lg);
        padding: 40px 32px;
        text-align: center;
        transition: var(--transition);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        position: relative;
        overflow: hidden;
    }

    .course-card::before {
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

    .course-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary);
    }

    .course-card:hover::before {
        opacity: 1;
    }

    .course-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        color: white;
        font-size: 2rem;
        transition: var(--transition);
    }

    .course-card:hover .course-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .course-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 12px;
    }

    .course-description {
        color: var(--gray-600);
        font-size: 0.95rem;
        margin-bottom: 25px;
        line-height: 1.5;
    }

    .course-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--primary);
        color: white;
        padding: 14px 28px;
        border-radius: var(--radius-md);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: 2px solid var(--primary);
        font-size: 0.95rem;
    }

    .course-btn:hover {
        background: white;
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79, 70, 229, 0.2);
    }

    .course-btn i {
        font-size: 0.9rem;
        transition: transform 0.3s ease;
    }

    .course-btn:hover i {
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

    @media (max-width: 768px) {
        .page-wrapper {
            padding: 30px 15px;
        }
        
        .page-title {
            font-size: 2.2rem;
        }
        
        .courses-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .course-card {
            padding: 30px 20px;
        }
    }

    @media (max-width: 480px) {
        .page-title {
            font-size: 1.8rem;
        }
        
        .page-subtitle {
            font-size: 1rem;
        }
        
        .header-badge {
            padding: 8px 20px;
            font-size: 0.75rem;
        }
    }
    </style>
</head>
<body>

<div class="page-wrapper">
    <div class="page-header">
        <span class="header-badge">
            <i class="fas fa-graduation-cap"></i> Academic Programs
        </span>
        <h1 class="page-title">Select Your Academic Program</h1>
        <p class="page-subtitle">
            Choose from our comprehensive range of academic programs to access 
            specialized subjects and learning materials
        </p>
    </div>

    <div class="courses-grid">
        <?php if(mysqli_num_rows($courses) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($courses)): ?>
                <div class="course-card">
                    <div class="course-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3 class="course-title"><?= htmlspecialchars($row['course_name']) ?></h3>
                    <p class="course-description">
                        Access comprehensive curriculum, subjects, and learning resources 
                        for the <?= htmlspecialchars($row['course_name']) ?> program.
                    </p>
                    <a href="semesters.php?course_id=<?= $row['id'] ?>" class="course-btn">
                        Explore Program
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3>No Programs Available</h3>
                <p>Academic programs are currently being updated. Please check back soon.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="page-footer">
        <p>SkillMastery Pro Academic Platform &copy; <?php echo date('Y'); ?></p>
        <p style="margin-top: 8px; font-size: 0.75rem; opacity: 0.7;">
            Displaying <?= mysqli_num_rows($courses) ?> academic programs
        </p>
    </div>
</div>

</body>
</html>