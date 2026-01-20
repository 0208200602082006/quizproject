<?php
session_start();
include("../config/db.php");

$admin_id = $_SESSION['admin_id'] ?? 1;
$msg = "";

/* DASHBOARD DATA */
$totalNotes = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) total FROM quiz_exam_notes"))['total'];
$pdfFiles   = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(pdf_file) total FROM quiz_exam_notes"))['total'];
$courses    = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(DISTINCT course_name) total FROM quiz_exam_notes"))['total'];
$semesters  = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(DISTINCT semester_name) total FROM quiz_exam_notes"))['total'];
$categories = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(DISTINCT category_name) total FROM quiz_exam_notes"))['total'];

/* UPLOAD */
if(isset($_POST['submit'])){
    $course_name   = mysqli_real_escape_string($con,$_POST['course_name']);
    $semester_name = mysqli_real_escape_string($con,$_POST['semester_name']);
    $category_name = mysqli_real_escape_string($con,$_POST['category_name']);

    if(!empty($_FILES['pdf_file']['name'])){
        $ext = strtolower(pathinfo($_FILES['pdf_file']['name'],PATHINFO_EXTENSION));
        if($ext!="pdf"){
            $msg="❌ Only PDF files are allowed";
        } else {
            $folder="../pdf_uploads/$course_name/$semester_name/";
            if(!is_dir($folder)) mkdir($folder,0777,true);

            $pdf=time()."_".$_FILES['pdf_file']['name'];
            move_uploaded_file($_FILES['pdf_file']['tmp_name'],$folder.$pdf);

            mysqli_query($con,"INSERT INTO quiz_exam_notes
            (user_id,course_name,semester_name,category_name,pdf_file)
            VALUES('$admin_id','$course_name','$semester_name','$category_name','$pdf')");

            header("Location:add_note.php");
            exit;
        }
    } else {
        $msg="❌ Please select a PDF file";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Study Notes | Admin Dashboard</title>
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

        .header-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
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
            gap: 10px;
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

        /* Stats Dashboard */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border-top: 4px solid var(--primary-color);
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }

        .stat-card:nth-child(1) { border-top-color: var(--primary-color); }
        .stat-card:nth-child(2) { border-top-color: var(--success-color); }
        .stat-card:nth-child(3) { border-top-color: var(--warning-color); }
        .stat-card:nth-child(4) { border-top-color: var(--secondary-color); }
        .stat-card:nth-child(5) { border-top-color: var(--danger-color); }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, transparent 0%, rgba(0,0,0,0.02) 100%);
            z-index: 1;
        }

        .stat-content {
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 2;
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            flex-shrink: 0;
        }

        .stat-card:nth-child(1) .stat-icon { background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); }
        .stat-card:nth-child(2) .stat-icon { background: linear-gradient(135deg, var(--success-color), #05b989); }
        .stat-card:nth-child(3) .stat-icon { background: linear-gradient(135deg, var(--warning-color), #e6b800); }
        .stat-card:nth-child(4) .stat-icon { background: linear-gradient(135deg, var(--secondary-color), #9d4edd); }
        .stat-card:nth-child(5) .stat-icon { background: linear-gradient(135deg, var(--danger-color), #d32f75); }

        .stat-info h3 {
            font-size: 36px;
            font-weight: 800;
            color: var(--dark-color);
            margin-bottom: 5px;
            line-height: 1;
        }

        .stat-info p {
            font-size: 14px;
            color: var(--gray-medium);
            font-weight: 500;
        }

        /* Upload Form */
        .upload-container {
            background: white;
            border-radius: var(--border-radius);
            padding: 40px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .upload-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .upload-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .upload-header h2 {
            font-size: 24px;
            color: var(--dark-color);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .upload-header p {
            color: var(--gray-medium);
            max-width: 600px;
            margin: 0 auto;
            font-size: 15px;
        }

        /* Messages */
        .alert {
            padding: 16px 20px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-error {
            background: rgba(239, 71, 111, 0.1);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }

        .alert-success {
            background: rgba(6, 214, 160, 0.1);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }

        /* Form Styles */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 25px;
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

        /* File Upload */
        .file-upload {
            position: relative;
            margin-bottom: 30px;
        }

        .file-input {
            display: none;
        }

        .file-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            border: 2px dashed var(--gray-light);
            border-radius: var(--border-radius);
            background: #f8fafc;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
        }

        .file-label:hover {
            border-color: var(--primary-color);
            background: #f0f4ff;
        }

        .file-icon {
            font-size: 48px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .file-text h4 {
            color: var(--dark-color);
            margin-bottom: 8px;
            font-size: 18px;
        }

        .file-text p {
            color: var(--gray-medium);
            font-size: 14px;
            margin-bottom: 10px;
        }

        .file-name {
            display: inline-block;
            padding: 8px 16px;
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
            border-radius: var(--border-radius);
            font-size: 14px;
            font-weight: 500;
            margin-top: 10px;
        }

        /* Submit Button */
        .submit-container {
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid var(--gray-light);
        }

        .submit-btn {
            padding: 18px 45px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 30px rgba(67, 97, 238, 0.4);
        }

        /* Instructions */
        .instructions {
            background: #f8fafc;
            border-radius: var(--border-radius);
            padding: 25px;
            margin-top: 40px;
            border-left: 4px solid var(--warning-color);
        }

        .instructions h3 {
            color: var(--dark-color);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .instructions ul {
            list-style: none;
            padding-left: 0;
        }

        .instructions li {
            padding: 8px 0;
            color: var(--gray-dark);
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .instructions li i {
            color: var(--success-color);
            margin-top: 4px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 15px;
            }
            
            .header, .upload-container {
                padding: 25px;
            }
            
            .page-title h1 {
                font-size: 28px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-info h3 {
                font-size: 28px;
            }
            
            .submit-btn {
                width: 100%;
                justify-content: center;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .stat-content {
                flex-direction: column;
                text-align: center;
            }
            
            .file-label {
                padding: 25px;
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
                    <h1><i class="fas fa-book-medical"></i> Add Study Notes</h1>
                    <p>Upload PDF notes for courses, semesters, and categories</p>
                </div>
                <div class="header-actions">
                    <a href="view_notes.php" class="btn btn-secondary">
                        <i class="fas fa-eye"></i>
                        <span>View All Notes</span>
                    </a>
                    <a href="admindashboard.php" class="btn btn-primary">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Dashboard -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalNotes; ?></h3>
                        <p>Total Notes</p>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $pdfFiles; ?></h3>
                        <p>PDF Files</p>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $courses; ?></h3>
                        <p>Active Courses</p>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $semesters; ?></h3>
                        <p>Semesters</p>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $categories; ?></h3>
                        <p>Categories</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Form -->
        <div class="upload-container">
            <div class="upload-header">
                <h2><i class="fas fa-cloud-upload-alt"></i> Upload New Notes</h2>
                <p>Add PDF notes to help students prepare for their exams and quizzes</p>
            </div>

            <?php if($msg): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $msg; ?></span>
            </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" id="uploadForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Course Name</label>
                        <input type="text" 
                               name="course_name" 
                               class="form-control" 
                               placeholder="Enter course name (e.g., Computer Science)"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Semester</label>
                        <input type="text" 
                               name="semester_name" 
                               class="form-control" 
                               placeholder="Enter semester (e.g., Semester 1, Fall 2024)"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Subject / Category</label>
                        <input type="text" 
                               name="category_name" 
                               class="form-control" 
                               placeholder="Enter subject or category (e.g., Algorithms, Mathematics)"
                               required>
                    </div>
                </div>

                <!-- File Upload -->
                <div class="file-upload">
                    <input type="file" 
                           name="pdf_file" 
                           id="pdf_file" 
                           class="file-input" 
                           accept=".pdf,application/pdf"
                           required>
                    
                    <label for="pdf_file" class="file-label" id="fileLabel">
                        <div class="file-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-text">
                            <h4>Upload PDF File</h4>
                            <p>Click to browse or drag & drop your PDF file here</p>
                            <p style="font-size: 13px; color: var(--gray-medium);">
                                Maximum file size: 10MB • Only PDF files allowed
                            </p>
                        </div>
                        <div class="file-name" id="fileName">No file selected</div>
                    </label>
                </div>

                <div class="submit-container">
                    <button type="submit" name="submit" class="submit-btn">
                        <i class="fas fa-upload"></i>
                        <span>Upload Notes</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Instructions -->
        <div class="instructions">
            <h3><i class="fas fa-info-circle"></i> Upload Guidelines</h3>
            <ul>
                <li><i class="fas fa-check-circle"></i> Only PDF files are accepted (max 10MB)</li>
                <li><i class="fas fa-check-circle"></i> Files are automatically organized by course/semester</li>
                <li><i class="fas fa-check-circle"></i> Use descriptive names for better searchability</li>
                <li><i class="fas fa-check-circle"></i> Ensure files are properly scanned/readable</li>
                <li><i class="fas fa-check-circle"></i> Files are immediately available to students</li>
            </ul>
        </div>
    </div>

    <script>
        // File upload display
        const fileInput = document.getElementById('pdf_file');
        const fileName = document.getElementById('fileName');
        const fileLabel = document.getElementById('fileLabel');

        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                fileName.textContent = file.name;
                fileName.style.display = 'inline-block';
                
                // Update label style
                fileLabel.style.borderColor = 'var(--success-color)';
                fileLabel.style.backgroundColor = 'rgba(6, 214, 160, 0.05)';
                
                // Change icon
                const icon = fileLabel.querySelector('.file-icon i');
                icon.className = 'fas fa-file-pdf';
                icon.style.color = 'var(--success-color)';
                
                // Check file size
                if (file.size > 10 * 1024 * 1024) { // 10MB
                    alert('File size exceeds 10MB limit. Please choose a smaller file.');
                    this.value = '';
                    fileName.textContent = 'No file selected';
                    resetFileLabel();
                }
                
                // Check file type
                if (!file.type.includes('pdf')) {
                    alert('Only PDF files are allowed. Please select a PDF file.');
                    this.value = '';
                    fileName.textContent = 'No file selected';
                    resetFileLabel();
                }
            } else {
                resetFileLabel();
            }
        });

        function resetFileLabel() {
            fileName.textContent = 'No file selected';
            fileName.style.display = 'inline-block';
            fileLabel.style.borderColor = '';
            fileLabel.style.backgroundColor = '';
            
            const icon = fileLabel.querySelector('.file-icon i');
            icon.className = 'fas fa-cloud-upload-alt';
            icon.style.color = 'var(--primary-color)';
        }

        // Drag and drop functionality
        fileLabel.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = 'var(--primary-color)';
            this.style.backgroundColor = '#f0f4ff';
        });

        fileLabel.addEventListener('dragleave', function(e) {
            e.preventDefault();
            if (!fileInput.files.length) {
                this.style.borderColor = '';
                this.style.backgroundColor = '';
            }
        });

        fileLabel.addEventListener('drop', function(e) {
            e.preventDefault();
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });

        // Form validation
        const form = document.getElementById('uploadForm');
        form.addEventListener('submit', function(e) {
            const course = document.querySelector('input[name="course_name"]');
            const semester = document.querySelector('input[name="semester_name"]');
            const category = document.querySelector('input[name="category_name"]');
            const file = document.getElementById('pdf_file');
            
            let valid = true;
            
            [course, semester, category].forEach(input => {
                if (!input.value.trim()) {
                    input.style.borderColor = 'var(--danger-color)';
                    valid = false;
                } else {
                    input.style.borderColor = '';
                }
            });
            
            if (!file.files.length) {
                fileLabel.style.borderColor = 'var(--danger-color)';
                valid = false;
            }
            
            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields and select a PDF file.');
            }
        });

        // Auto-hide messages after 5 seconds
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 300);
            }
        }, 5000);

        // Add animation to stat cards
        document.querySelectorAll('.stat-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    </script>
</body>
</html>