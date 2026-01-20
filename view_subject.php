<?php
include("config/db.php");

if (!isset($_GET['course']) || !isset($_GET['semester'])) {
    die("Course or Semester not selected");
}

$course   = mysqli_real_escape_string($con, $_GET['course']);
$semester = mysqli_real_escape_string($con, $_GET['semester']);

/* FETCH SUBJECTS (category_name) */
$sql = "SELECT DISTINCT category_name
        FROM quiz_exam_notes
        WHERE course_name='$course'
        AND semester_name='$semester'
        ORDER BY category_name ASC";

$subjects = mysqli_query($con, $sql);

/* CHECK SQL ERROR */
if (!$subjects) {
    die("SQL Error: " . mysqli_error($con));
}

/* COUNT SUBJECTS */
$subject_count = mysqli_num_rows($subjects);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects - Notes Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* SAME UNIFIED CSS AS VIEW_SEMESTER.PHP */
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

        /* Box/Container Styling */
        .box {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
        }

        /* Back Button */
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

        /* Header Section */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .title {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .icon-large {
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

        .main-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
        }

        .subtitle {
            color: var(--gray);
            margin-top: 5px;
            font-size: 1rem;
        }

        /* Count Badge */
        .count-badge {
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

        /* Grid Layout */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 20px;
        }

        /* Card Styling */
        .card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 25px;
            color: white;
            text-align: center;
        }

        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .card-body {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-desc {
            color: var(--gray);
            margin-bottom: 20px;
            line-height: 1.6;
            flex-grow: 1;
        }

        /* Action Button */
        .action-btn {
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

        .action-btn:hover {
            background: linear-gradient(to right, var(--primary-dark), var(--secondary));
            color: white;
            transform: scale(1.03);
        }

        /* Empty State */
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

        .empty-state p {
            color: var(--gray);
            font-size: 1.1rem;
        }

        /* Footer */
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .title {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 15px;
            }
            
            .box {
                padding: 20px;
            }
            
            .main-title {
                font-size: 1.6rem;
            }
            
            .grid {
                grid-template-columns: 1fr;
            }
            
            .icon-large {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="box">
            <a href="view_semester.php?course=<?= urlencode($course) ?>" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Semesters
            </a>
            
            <div class="header">
                <div class="title">
                    <div class="icon-large">
                        <i class="fas fa-book"></i>
                    </div>
                    <div>
                        <h1 class="main-title"><?= htmlspecialchars($course) ?></h1>
                        <p class="subtitle"><?= htmlspecialchars($semester) ?> - Available Subjects</p>
                    </div>
                </div>
                
                <?php if($subject_count > 0): ?>
                    <div class="count-badge">
                        <i class="fas fa-bookmark"></i> <?= $subject_count ?> Subject<?= $subject_count > 1 ? 's' : '' ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="grid">
                <?php if($subject_count > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($subjects)): ?>
                        <div class="card">
                            <div class="card-header">
                                <div class="card-icon">
                                    <i class="fas fa-book-open"></i>
                                </div>
                                <h3 class="card-title"><?= htmlspecialchars($row['category_name']) ?></h3>
                            </div>
                            <div class="card-body">
                                <p class="card-desc">View all notes, quizzes and exam content for this subject.</p>
                                <a class="action-btn" href="notes.php?course=<?= urlencode($course) ?>&semester=<?= urlencode($semester) ?>&subject=<?= urlencode($row['category_name']) ?>">
                                    Open Subject <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-book-medical"></i>
                        </div>
                        <h3>No Subjects Found</h3>
                        <p>No subject data available for this semester.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <footer>
            <p class="copyright">Notes Management System &copy; <?= date('Y') ?></p>
        </footer>
    </div>
</body>
</html>