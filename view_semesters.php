<?php
include("config/db.php");

if (!isset($_GET['course'])) {
    die("Course not selected");
}

$course = mysqli_real_escape_string($con, $_GET['course']);

$semesters = mysqli_query(
    $con,
    "SELECT DISTINCT semester_name 
     FROM quiz_exam_notes 
     WHERE course_name='$course'
     ORDER BY semester_name ASC"
);

// Get course count
$course_count = mysqli_num_rows($semesters);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semesters - Notes Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --success: #4cc9f0;
            --border-radius: 12px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: var(--dark);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-container {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .header-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--light-gray);
            color: var(--dark);
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            margin-bottom: 25px;
            border: 2px solid transparent;
        }

        .back-btn:hover {
            background: white;
            border-color: var(--primary);
            color: var(--primary);
        }

        .course-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .course-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .course-icon-large {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }

        .course-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
        }

        .semester-count {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title {
            font-size: 1.6rem;
            color: var(--dark);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-gray);
        }

        .semester-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .semester-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .semester-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .semester-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 25px;
            color: white;
            text-align: center;
        }

        .semester-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .semester-name {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .semester-content {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .semester-desc {
            color: var(--gray);
            margin-bottom: 20px;
            line-height: 1.6;
            flex-grow: 1;
        }

        .access-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
            color: white;
            padding: 14px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            width: 100%;
            text-align: center;
        }

        .access-btn:hover {
            background: linear-gradient(to right, var(--primary-dark), var(--secondary));
            color: white;
            transform: scale(1.03);
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--light-gray);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.8rem;
            color: var(--gray);
            margin-bottom: 10px;
        }

        footer {
            text-align: center;
            padding: 25px 0;
            color: var(--gray);
            border-top: 1px solid var(--light-gray);
            margin-top: 40px;
        }

        .copyright {
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            .course-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .course-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .semester-list {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 15px;
            }
            
            .header-container {
                padding: 20px;
            }
            
            .course-title {
                font-size: 1.6rem;
            }
            
            .semester-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-container">
            <a href="view_courses.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Courses
            </a>
            
            <div class="course-header">
                <div class="course-info">
                    <div class="course-icon-large">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h1 class="course-title"><?= htmlspecialchars($course) ?></h1>
                </div>
                
                <?php if ($course_count > 0): ?>
                    <div class="semester-count">
                        <i class="fas fa-layer-group"></i> <?php echo $course_count; ?> Semester<?php echo $course_count > 1 ? 's' : ''; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <h2 class="section-title">Available Semesters</h2>
            
            <div class="semester-list">
                <?php if (mysqli_num_rows($semesters) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($semesters)): ?>
                        <div class="semester-card">
                            <div class="semester-header">
                                <div class="semester-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <h3 class="semester-name"><?= htmlspecialchars($row['semester_name']) ?></h3>
                            </div>
                            
                            <div class="semester-content">
                                <p class="semester-desc">
                                    Access all notes, quizzes, and exam materials for this semester.
                                </p>
                                <a href="view_subject.php?course=<?= urlencode($course) ?>&semester=<?= urlencode($row['semester_name']) ?>" class="access-btn">
                                    <span>View Materials</span>
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <h3>No Semesters Available</h3>
                        <p>There are no semesters defined for this course.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <footer>
            <p class="copyright">Notes Management System &copy; <?php echo date('Y'); ?></p>
        </footer>
    </div>

    <?php mysqli_close($con); ?>
</body>
</html>