<?php
session_start();
include("../config/db.php");

/* ADD COURSE */
if(isset($_POST['add_course'])){
    $course_name = mysqli_real_escape_string($con, $_POST['course_name']);

    if(!empty($course_name)){
        mysqli_query($con,"INSERT INTO courses (course_name) VALUES ('$course_name')");
        $_SESSION['message'] = "Course added successfully!";
        $_SESSION['message_type'] = "success";
    }else{
        $_SESSION['message'] = "Course name cannot be empty!";
        $_SESSION['message_type'] = "error";
    }
    header("Location: courses.php");
    exit;
}

/* DELETE COURSE */
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($con,"DELETE FROM courses WHERE id='$id'");
    $_SESSION['message'] = "Course deleted successfully!";
    $_SESSION['message_type'] = "success";
    header("Location: courses.php");
    exit;
}

/* FETCH COURSES */
$courses = mysqli_query($con,"SELECT * FROM courses ORDER BY id DESC");
$total_courses = mysqli_num_rows($courses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management | Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-dark: #3a56d4;
            --secondary-color: #7209b7;
            --success-color: #06d6a0;
            --danger-color: #ef476f;
            --warning-color: #ffd166;
            --dark-color: #1a1a2e;
            --light-color: #f8f9fa;
            --gray-light: #e2e8f0;
            --gray-medium: #94a3b8;
            --gray-dark: #475569;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.07);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.1);
            --shadow-xl: 0 20px 40px rgba(0,0,0,0.12);
            --transition: all 0.3s ease;
            --border-radius: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fb 0%, #eef2f7 100%);
            min-height: 100vh;
            padding: 40px 30px;
        }

        .main-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 30px;
            border-left: 5px solid var(--primary-color);
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--primary-color), transparent 70%);
            opacity: 0.1;
            border-radius: 0 0 0 100%;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            position: relative;
            z-index: 1;
        }

        .page-title h1 {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title p {
            font-size: 15px;
            color: var(--gray-medium);
            font-weight: 500;
        }

        .dashboard-btn {
            padding: 14px 28px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            text-decoration: none;
            border-radius: var(--border-radius);
            font-size: 15px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.3);
        }

        .dashboard-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        }

        /* Messages */
        .alert-container {
            margin-bottom: 30px;
        }

        .alert {
            padding: 16px 20px;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-success {
            background: rgba(6, 214, 160, 0.1);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }

        .alert-error {
            background: rgba(239, 71, 111, 0.1);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }

        /* Stats Card */
        .stats-card {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: var(--border-radius);
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: var(--shadow-lg);
            color: white;
            text-align: center;
        }

        .stats-content {
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-info p {
            font-size: 14px;
            opacity: 0.9;
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 40px;
            border-top: 4px solid var(--success-color);
        }

        .form-card h2 {
            font-size: 20px;
            color: var(--dark-color);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray-light);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-card h2 i {
            color: var(--success-color);
        }

        .form-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 300px;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-size: 15px;
            color: var(--dark-color);
            transition: var(--transition);
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .form-control::placeholder {
            color: var(--gray-medium);
        }

        .btn {
            padding: 16px 32px;
            border-radius: var(--border-radius);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--success-color), #05b989);
            color: white;
            box-shadow: 0 6px 20px rgba(6, 214, 160, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(6, 214, 160, 0.4);
        }

        /* Table Container */
        .table-container {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            margin-bottom: 40px;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: #f8fafc;
            border-bottom: 1px solid var(--gray-light);
        }

        .table-header h2 {
            font-size: 20px;
            color: var(--dark-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            font-weight: 600;
            text-align: left;
            padding: 18px 20px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table td {
            padding: 18px 20px;
            border-bottom: 1px solid var(--gray-light);
            font-size: 15px;
            color: var(--gray-dark);
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .table tr:hover {
            background: #f8fafc;
        }

        /* Course Badge */
        .course-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .course-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 600;
        }

        .course-name {
            font-weight: 600;
            color: var(--dark-color);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            text-decoration: none;
            font-size: 16px;
        }

        .btn-delete {
            background: rgba(239, 71, 111, 0.1);
            color: var(--danger-color);
        }

        .btn-delete:hover {
            background: var(--danger-color);
            color: white;
            transform: translateY(-2px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-icon {
            font-size: 72px;
            color: var(--gray-light);
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 22px;
            color: var(--gray-dark);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .empty-state p {
            color: var(--gray-medium);
            max-width: 400px;
            margin: 0 auto 25px;
            font-size: 16px;
        }

        /* Bottom Action Card */
        .bottom-action-card {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: var(--border-radius);
            padding: 35px;
            margin-top: 40px;
            box-shadow: var(--shadow-lg);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .bottom-action-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .bottom-action-card::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .bottom-action-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .bottom-action-card p {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            z-index: 1;
        }

        .bottom-btn {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            padding: 18px 45px;
            background: white;
            color: var(--primary-color);
            text-decoration: none;
            border-radius: var(--border-radius);
            font-size: 18px;
            font-weight: 700;
            transition: var(--transition);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .bottom-btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            color: var(--secondary-color);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .dashboard-btn {
                width: 100%;
                justify-content: center;
            }
            
            .form-row {
                flex-direction: column;
            }
            
            .form-group {
                min-width: 100%;
            }
            
            .stats-content {
                flex-direction: column;
                text-align: center;
            }
            
            .stat-item {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 25px 20px;
            }
            
            .header, .form-card, .stats-card {
                padding: 25px;
            }
            
            .page-title h1 {
                font-size: 28px;
            }
            
            .table-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .table {
                display: block;
                overflow-x: auto;
            }
            
            .bottom-action-card {
                padding: 25px;
            }
            
            .bottom-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 20px 15px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-icon {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="page-title">
                    <h1><i class="fas fa-graduation-cap"></i> Course Management</h1>
                    <p>Add, edit, and manage academic courses</p>
                </div>
                <a href="admindashboard.php" class="dashboard-btn">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Dashboard</span>
                </a>
            </div>
        </div>

        <!-- Messages -->
        <?php if(isset($_SESSION['message'])): ?>
        <div class="alert-container">
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?>">
                <i class="fas fa-<?php echo $_SESSION['message_type'] == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <span><?php echo $_SESSION['message']; ?></span>
            </div>
        </div>
        <?php 
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        endif; ?>

        <!-- Stats Card -->
        <div class="stats-card">
            <div class="stats-content">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_courses; ?></h3>
                        <p>Total Courses</p>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Unlimited</h3>
                        <p>Courses Available</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <h2><i class="fas fa-plus-circle"></i> Add New Course</h2>
            
            <form method="post">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" 
                               name="course_name" 
                               class="form-control" 
                               placeholder="Enter Course Name (e.g., Computer Science, Mathematics, etc.)" 
                               required>
                    </div>
                    <button type="submit" name="add_course" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        <span>Add Course</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Course Table -->
        <div class="table-container">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> All Courses (<?php echo $total_courses; ?>)</h2>
                <div class="table-info">
                    <span style="color: var(--gray-medium); font-size: 14px;">
                        <i class="fas fa-info-circle"></i> Click delete to remove a course
                    </span>
                </div>
            </div>

            <?php if($total_courses > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>ID</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $count = 0;
                    mysqli_data_seek($courses, 0);
                    while($row = mysqli_fetch_assoc($courses)): 
                        $count++;
                        $initials = strtoupper(substr($row['course_name'], 0, 2));
                    ?>
                    <tr>
                        <td>
                            <div class="course-badge">
                                <div class="course-icon"><?php echo $initials; ?></div>
                                <div>
                                    <div class="course-name"><?php echo htmlspecialchars($row['course_name']); ?></div>
                                    <div style="font-size: 13px; color: var(--gray-medium);">
                                        Added <?php echo date('M d, Y'); ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td style="font-family: 'Monaco', 'Courier New', monospace; font-weight: 600;">
                            #<?php echo $row['id']; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="?delete=<?php echo $row['id']; ?>" 
                                   class="btn-icon btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete the course: <?php echo addslashes($row['course_name']); ?>?')"
                                   title="Delete Course">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3>No Courses Found</h3>
                <p>Start by adding your first course using the form above.</p>
                <button class="btn btn-primary" onclick="document.querySelector('input[name=\"course_name\"]').focus()">
                    <i class="fas fa-plus"></i> Add First Course
                </button>
            </div>
            <?php endif; ?>
        </div>

        <!-- Bottom Action Card -->
        <div class="bottom-action-card">
            <h3><i class="fas fa-arrow-right"></i> Next Step: Semester Management</h3>
            <p>After setting up courses, proceed to add semesters for each course to organize your curriculum.</p>
            <a href="semesters.php" class="bottom-btn">
                <i class="fas fa-calendar-alt"></i>
                <span>Manage Semesters</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    <script>
        // Auto-hide messages after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);

        // Focus animation for form input
        const courseInput = document.querySelector('input[name="course_name"]');
        courseInput.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        courseInput.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });

        // Add smooth scroll to form when page loads with empty input
        <?php if(isset($_SESSION['message_type']) && $_SESSION['message_type'] == 'error'): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const formCard = document.querySelector('.form-card');
            if(formCard) {
                setTimeout(() => {
                    formCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 100);
            }
        });
        <?php endif; ?>

        // Add hover effect to table rows
        document.querySelectorAll('.table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });

        // Confirm before deleting with better UX
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if(!confirm('Are you sure you want to delete this course?')) {
                    e.preventDefault();
                    // Add visual feedback
                    this.style.animation = 'shake 0.5s ease';
                    setTimeout(() => {
                        this.style.animation = '';
                    }, 500);
                }
            });
        });

        // Add shake animation for delete cancellation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>