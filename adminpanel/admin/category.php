<?php
session_start();
include("../config/db.php");

$msg = "";
$error = "";

/* ===========================
   EDIT CATEGORY
=========================== */
$edit_id = 0;
$edit_course_id = 0;
$edit_semester_id = 0;
$edit_category = "";

if(isset($_GET['id'])){
    $edit_id = (int)$_GET['id'];
    $res = mysqli_query($con,"SELECT * FROM category WHERE id='$edit_id'");
    if($row=mysqli_fetch_assoc($res)){
        $edit_course_id   = $row['course_id'];
        $edit_semester_id = $row['semester_id'];
        $edit_category    = $row['category_name'];
    }
}

/* ===========================
   ADD / UPDATE CATEGORY
=========================== */
if(isset($_POST['submit_category'])){
    $course_id   = (int)$_POST['course_id'];
    $semester_id = (int)$_POST['semester_id'];
    $category_name = mysqli_real_escape_string($con,$_POST['category_name']);
    $id = (int)$_POST['id'];

    if($course_id && $semester_id && $category_name){
        if($id){
            mysqli_query($con,"
                UPDATE category SET
                    course_id='$course_id',
                    semester_id='$semester_id',
                    category_name='$category_name'
                WHERE id='$id'
            ");
            $msg = "Category updated successfully!";
        }else{
            mysqli_query($con,"
                INSERT INTO category(course_id,semester_id,category_name,created_at)
                VALUES('$course_id','$semester_id','$category_name',NOW())
            ");
            $msg = "Category added successfully!";
        }
    }else{
        $error = "All fields are required!";
    }
}

/* ===========================
   DELETE CATEGORY
=========================== */
if(isset($_GET['delete'])){
    mysqli_query($con,"DELETE FROM category WHERE id='".(int)$_GET['delete']."'");
    $msg = "Category deleted!";
}

/* ===========================
   FETCH COURSES
=========================== */
$courses = mysqli_query($con,"SELECT * FROM courses ORDER BY course_name");

/* ===========================
   FETCH SEMESTERS
=========================== */
$semesters = [];
$semRes = mysqli_query($con,"SELECT * FROM semesters ORDER BY semester_name");
while($s=mysqli_fetch_assoc($semRes)){
    $semesters[] = $s;
}

/* ===========================
   FETCH CATEGORY LIST
=========================== */
$result = mysqli_query($con,"
    SELECT c.*, cr.course_name, s.semester_name
    FROM category c
    JOIN courses cr ON c.course_id = cr.id
    JOIN semesters s ON c.semester_id = s.id
    ORDER BY c.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management | Admin Dashboard</title>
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
            padding: 30px;
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px 30px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 30px;
            border-left: 5px solid var(--primary-color);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-title h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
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
            padding: 12px 24px;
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

        /* Form Card */
        .form-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 40px;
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
            color: var(--primary-color);
        }

        .form-row {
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
            padding: 14px;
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

        select.form-control {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 45px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-light);
        }

        .btn {
            padding: 14px 28px;
            border-radius: var(--border-radius);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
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
            overflow-x: auto;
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
            min-width: 1000px;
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
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-light);
            font-size: 14px;
            color: var(--gray-dark);
            vertical-align: middle;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .table tr:hover {
            background: #f8fafc;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-course {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
            border: 1px solid rgba(67, 97, 238, 0.3);
        }

        .badge-semester {
            background: rgba(6, 214, 160, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(6, 214, 160, 0.3);
        }

        .badge-category {
            background: rgba(114, 9, 183, 0.1);
            color: var(--secondary-color);
            border: 1px solid rgba(114, 9, 183, 0.3);
            font-weight: 600;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            text-decoration: none;
            font-size: 14px;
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

        /* Date Cell */
        .date-cell {
            font-family: 'Monaco', 'Courier New', monospace;
            font-size: 13px;
            color: var(--gray-medium);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-icon {
            font-size: 64px;
            color: var(--gray-light);
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 20px;
            color: var(--gray-dark);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .empty-state p {
            color: var(--gray-medium);
            max-width: 400px;
            margin: 0 auto;
            font-size: 15px;
        }

        /* Bottom Action Card */
        .bottom-action-card {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: var(--border-radius);
            padding: 30px;
            margin-top: 40px;
            box-shadow: var(--shadow-lg);
            color: white;
            text-align: center;
        }

        .bottom-action-card h3 {
            font-size: 22px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .bottom-action-card p {
            font-size: 15px;
            opacity: 0.9;
            margin-bottom: 25px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .bottom-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 40px;
            background: white;
            color: var(--primary-color);
            text-decoration: none;
            border-radius: var(--border-radius);
            font-size: 17px;
            font-weight: 700;
            transition: var(--transition);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .bottom-btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            color: var(--secondary-color);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .dashboard-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 15px;
            }
            
            .header, .form-card {
                padding: 20px;
            }
            
            .table-container {
                margin: 0 -15px;
                border-radius: 0;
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
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 24px;
            }
            
            .bottom-action-card {
                padding: 20px;
            }
            
            .bottom-btn {
                width: 100%;
                justify-content: center;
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
                    <h1><i class="fas fa-tags"></i> Category Management</h1>
                    <p>Manage categories for your courses and semesters</p>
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

        <!-- Form Card -->
        <div class="form-card">
            <h2><i class="fas fa-plus-circle"></i> <?php echo $edit_id ? 'Edit Category' : 'Add New Category'; ?></h2>
            
            <form method="post">
                <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Course</label>
                        <select name="course_id" id="course" class="form-control" onchange="filterSemesters()" required>
                            <option value="">Select Course</option>
                            <?php 
                            mysqli_data_seek($courses, 0);
                            while($c = mysqli_fetch_assoc($courses)): 
                            ?>
                                <option value="<?php echo $c['id']; ?>" 
                                    <?php echo ($c['id'] == $edit_course_id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['course_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Semester</label>
                        <select name="semester_id" id="semester" class="form-control" required>
                            <option value="">Select Semester</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Category Name</label>
                    <input type="text" 
                           name="category_name" 
                           class="form-control" 
                           placeholder="Enter category name"
                           value="<?php echo htmlspecialchars($edit_category); ?>" 
                           required>
                </div>
                
                <div class="form-actions">
                    <?php if($edit_id): ?>
                    <a href="?" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel Edit
                    </a>
                    <?php endif; ?>
                    <button type="submit" name="submit_category" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        <span><?php echo $edit_id ? 'Update Category' : 'Add Category'; ?></span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Categories Table -->
        <div class="table-container">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> All Categories</h2>
                <div class="table-info">
                    <?php 
                    $totalCategories = mysqli_num_rows($result);
                    mysqli_data_seek($result, 0);
                    ?>
                    <span style="color: var(--gray-medium); font-size: 14px;">
                        Total: <strong><?php echo $totalCategories; ?></strong> categories
                    </span>
                </div>
            </div>

            <?php if($totalCategories > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Category</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><strong>#<?php echo $row['id']; ?></strong></td>
                        <td>
                            <span class="badge badge-course"><?php echo htmlspecialchars($row['course_name']); ?></span>
                        </td>
                        <td>
                            <span class="badge badge-semester"><?php echo htmlspecialchars($row['semester_name']); ?></span>
                        </td>
                        <td>
                            <span class="badge badge-category"><?php echo htmlspecialchars($row['category_name']); ?></span>
                        </td>
                        <td class="date-cell">
                            <?php echo date("d M Y", strtotime($row['created_at'])); ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="?id=<?php echo $row['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?php echo $row['id']; ?>" 
                                   class="btn-icon btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this category?')"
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
                    <i class="fas fa-tags"></i>
                </div>
                <h3>No Categories Found</h3>
                <p>Start by adding your first category using the form above.</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Bottom Action Card -->
        <div class="bottom-action-card">
            <h3><i class="fas fa-arrow-right"></i> Next Step: Quiz Management</h3>
            <p>Now that you've set up categories, proceed to create quiz questions for each category.</p>
            <a href="quiz.php" class="bottom-btn">
                <i class="fas fa-question-circle"></i>
                <span>Go to Quiz Management</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    <script>
        // Semester data from PHP
        var semesters = <?php echo json_encode($semesters); ?>;

        function filterSemesters(selected=null) {
            var courseSelect = document.getElementById("course");
            var courseName = courseSelect.options[courseSelect.selectedIndex].text;
            var semesterSelect = document.getElementById("semester");

            semesterSelect.innerHTML = '<option value="">Select Semester</option>';

            semesters.forEach(function(s) {
                if(s.course_name === courseName) {
                    var option = document.createElement("option");
                    option.value = s.id;
                    option.textContent = s.semester_name;
                    if(selected && s.id == selected) {
                        option.selected = true;
                    }
                    semesterSelect.appendChild(option);
                }
            });
        }

        // Initialize semesters if editing
        <?php if($edit_course_id): ?>
        filterSemesters(<?php echo $edit_semester_id; ?>);
        <?php endif; ?>

        // Auto-hide messages after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);

        // Add form field animations
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>