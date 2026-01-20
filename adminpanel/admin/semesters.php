<?php
session_start();
include("../config/db.php"); // Database connection

$msg = "";
$error = "";

/* ===========================
   EDIT SEMESTER (Prefill Form)
=========================== */
$edit_id = 0;
$edit_course = "";
$edit_semester = "";

if (isset($_GET['id'])) {
    $edit_id = (int)$_GET['id'];
    $result = mysqli_query($con, "SELECT * FROM semesters WHERE id='$edit_id'");
    if ($row = mysqli_fetch_assoc($result)) {
        $edit_course = $row['course_name'];
        $edit_semester = $row['semester_name'];
    }
}

/* ===========================
   ADD OR UPDATE SEMESTER
=========================== */
if (isset($_POST['submit_semester'])) {
    $course_name = mysqli_real_escape_string($con, $_POST['course_name']);
    $semester_name = mysqli_real_escape_string($con, $_POST['semester_name']);
    $id = (int)$_POST['id'];

    if (!empty($course_name) && !empty($semester_name)) {
        $check_query = "SELECT * FROM semesters WHERE course_name='$course_name' AND semester_name='$semester_name'";
        if ($id) $check_query .= " AND id!='$id'";
        $check = mysqli_query($con, $check_query);

        if (mysqli_num_rows($check) == 0) {
            if ($id) {
                mysqli_query($con, "UPDATE semesters SET course_name='$course_name', semester_name='$semester_name' WHERE id='$id'");
                $msg = "Semester updated successfully!";
            } else {
                mysqli_query($con, "INSERT INTO semesters (course_name, semester_name) VALUES ('$course_name', '$semester_name')");
                $msg = "Semester added successfully!";
            }
        } else {
            $error = "This course and semester combination already exists!";
        }
    } else {
        $error = "Please enter both Course Name and Semester Name!";
    }
}

/* ===========================
   DELETE SEMESTER
=========================== */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($con, "DELETE FROM semesters WHERE id='$id'");
    $msg = "Semester deleted successfully!";
}

/* ===========================
   FETCH SEMESTERS
=========================== */
$semesters = mysqli_query($con, "SELECT * FROM semesters ORDER BY id DESC");
$total_semesters = mysqli_num_rows($semesters);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semester Management | Admin Dashboard</title>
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
            max-width: 1200px;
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
            width: 120px;
            height: 120px;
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
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            text-align: center;
        }

        .stat-item {
            padding: 20px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: var(--border-radius);
            backdrop-filter: blur(10px);
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
            display: block;
        }

        .stat-label {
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
            border-top: 4px solid var(--warning-color);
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
            color: var(--warning-color);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            color: var(--gray-dark);
            margin-bottom: 8px;
            font-weight: 500;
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

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-light);
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 32px;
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
            background: linear-gradient(135deg, var(--warning-color), #e6b800);
            color: #7a5c00;
            box-shadow: 0 6px 20px rgba(255, 209, 102, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 209, 102, 0.4);
        }

        .btn-secondary {
            background: white;
            color: var(--gray-dark);
            border: 2px solid var(--gray-light);
        }

        .btn-secondary:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            transform: translateY(-3px);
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
            vertical-align: middle;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .table tr:hover {
            background: #f8fafc;
        }

        /* Semester Badge */
        .semester-badge {
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .semester-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--warning-color), #e6b800);
            color: #7a5c00;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 600;
        }

        .semester-info {
            display: flex;
            flex-direction: column;
        }

        .semester-course {
            font-weight: 600;
            color: var(--dark-color);
        }

        .semester-name {
            font-size: 14px;
            color: var(--gray-medium);
        }

        /* ID Badge */
        .id-badge {
            display: inline-block;
            padding: 6px 14px;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
            border-radius: 50px;
            font-family: 'Monaco', 'Courier New', monospace;
            font-weight: 600;
            font-size: 13px;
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

        .btn-edit {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
        }

        .btn-edit:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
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
            background: linear-gradient(135deg, var(--success-color), #05b989);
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
            background: rgba(255, 255, 255, 0.15);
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
            color: var(--success-color);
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
            color: #019875;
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
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
            
            .form-actions {
                flex-direction: column;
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
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .semester-badge {
                flex-direction: column;
                align-items: flex-start;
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
                    <h1><i class="fas fa-calendar-alt"></i> Semester Management</h1>
                    <p>Organize academic semesters for each course</p>
                </div>
                <a href="admindashboard.php" class="dashboard-btn">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Dashboard</span>
                </a>
            </div>
        </div>

        <!-- Messages -->
        <div class="alert-container">
            <?php if($msg): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $msg; ?></span>
            </div>
            <?php endif; ?>

            <?php if($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $error; ?></span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Stats Card -->
        <div class="stats-card">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number"><?php echo $total_semesters; ?></span>
                    <span class="stat-label">Total Semesters</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">∞</span>
                    <span class="stat-label">Courses Supported</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">System Ready</span>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <h2><i class="fas fa-plus-circle"></i> <?php echo $edit_id ? 'Edit Semester' : 'Add New Semester'; ?></h2>
            
            <form method="post">
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Course Name</label>
                        <input type="text" 
                               name="course_name" 
                               class="form-control" 
                               placeholder="Enter Course Name (e.g., Computer Science)"
                               value="<?php echo htmlspecialchars($edit_course); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Semester Name</label>
                        <input type="text" 
                               name="semester_name" 
                               class="form-control" 
                               placeholder="Enter Semester Name (e.g., Semester 1, Fall 2024)"
                               value="<?php echo htmlspecialchars($edit_semester); ?>" 
                               required>
                    </div>
                </div>
                
                <div class="form-actions">
                    <?php if($edit_id): ?>
                    <a href="?" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel Edit
                    </a>
                    <?php endif; ?>
                    <button type="submit" name="submit_semester" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        <span><?php echo $edit_id ? 'Update Semester' : 'Add Semester'; ?></span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Semesters Table -->
        <div class="table-container">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> All Semesters (<?php echo $total_semesters; ?>)</h2>
                <div class="table-info">
                    <span style="color: var(--gray-medium); font-size: 14px;">
                        <i class="fas fa-info-circle"></i> Click edit/delete to manage
                    </span>
                </div>
            </div>

            <?php if($total_semesters > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Semester</th>
                        <th>ID</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    mysqli_data_seek($semesters, 0);
                    while($row = mysqli_fetch_assoc($semesters)): 
                        $semester_number = preg_replace('/[^0-9]/', '', $row['semester_name']);
                        $semester_initial = $semester_number ? $semester_number : substr($row['semester_name'], 0, 1);
                    ?>
                    <tr>
                        <td>
                            <div class="semester-badge">
                                <div class="semester-icon"><?php echo $semester_initial; ?></div>
                                <div class="semester-info">
                                    <div class="semester-course"><?php echo htmlspecialchars($row['course_name']); ?></div>
                                    <div class="semester-name"><?php echo htmlspecialchars($row['semester_name']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="id-badge">#<?php echo $row['id']; ?></span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="?id=<?php echo $row['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $row['id']; ?>" 
                                   class="btn-icon btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this semester?\n\nCourse: <?php echo addslashes($row['course_name']); ?>\nSemester: <?php echo addslashes($row['semester_name']); ?>')"
                                   title="Delete">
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
                    <i class="fas fa-calendar-times"></i>
                </div>
                <h3>No Semesters Found</h3>
                <p>Start by adding your first semester using the form above.</p>
                <button class="btn btn-primary" onclick="document.querySelector('input[name=\"course_name\"]').focus()">
                    <i class="fas fa-plus"></i> Add First Semester
                </button>
            </div>
            <?php endif; ?>
        </div>

        <!-- Bottom Action Card -->
        <div class="bottom-action-card">
            <h3><i class="fas fa-arrow-right"></i> Next Step: Category Management</h3>
            <p>After setting up semesters, proceed to create categories for organizing quiz questions.</p>
            <a href="category.php" class="bottom-btn">
                <i class="fas fa-tags"></i>
                <span>Go to Category Management</span>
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

        // Focus animation for form inputs
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Auto-focus first form field when editing
        <?php if($edit_id): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const firstInput = document.querySelector('input[name="course_name"]');
            if (firstInput) {
                firstInput.focus();
                firstInput.select();
            }
        });
        <?php endif; ?>

        // Add hover effect to table rows
        document.querySelectorAll('.table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
                this.style.boxShadow = 'var(--shadow-md)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
                this.style.boxShadow = 'none';
            });
        });

        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const courseName = document.querySelector('input[name="course_name"]').value.trim();
            const semesterName = document.querySelector('input[name="semester_name"]').value.trim();
            
            if (!courseName || !semesterName) {
                e.preventDefault();
                if (!courseName) {
                    const courseInput = document.querySelector('input[name="course_name"]');
                    courseInput.style.borderColor = 'var(--danger-color)';
                    courseInput.focus();
                }
                if (!semesterName) {
                    const semesterInput = document.querySelector('input[name="semester_name"]');
                    semesterInput.style.borderColor = 'var(--danger-color)';
                    if (!courseName) semesterInput.focus();
                }
                return false;
            }
            
            return true;
        });

        // Reset border color on input
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('input', function() {
                this.style.borderColor = '';
            });
        });
    </script>
</body>
</html>