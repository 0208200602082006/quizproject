<?php
session_start();
include("../config/db.php");

/* DELETE NOTE */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $res = mysqli_query($con, "SELECT course_name, semester_name, pdf_file FROM quiz_exam_notes WHERE id='$id'");
    if ($row = mysqli_fetch_assoc($res)) {

        $file_path = "../pdf_uploads/{$row['course_name']}/{$row['semester_name']}/{$row['pdf_file']}";
        if (file_exists($file_path)) unlink($file_path);

        mysqli_query($con, "DELETE FROM quiz_exam_notes WHERE id='$id'");
        header("Location: view_notes.php");
        exit;
    }
}

/* PAGINATION */
$limit = 10;
$page = $_GET['page'] ?? 1;
$page = max(1, $page);
$start = ($page - 1) * $limit;

$totalRes = mysqli_query($con, "SELECT COUNT(*) AS total FROM quiz_exam_notes");
$totalRow = mysqli_fetch_assoc($totalRes);
$totalPages = ceil($totalRow['total'] / $limit);

$result = mysqli_query($con, "SELECT * FROM quiz_exam_notes ORDER BY created_at DESC LIMIT $start,$limit");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – View Notes</title>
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
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-title i {
            font-size: 32px;
            color: var(--primary-color);
            background: rgba(67, 97, 238, 0.1);
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-title h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            line-height: 1.2;
        }

        .page-title p {
            font-size: 14px;
            color: var(--gray-medium);
            font-weight: 500;
            margin-top: 5px;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .action-btn {
            padding: 12px 24px;
            border-radius: var(--border-radius);
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.3);
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        }

        .btn-dashboard {
            background: white;
            color: var(--gray-dark);
            border: 2px solid var(--gray-light);
        }

        .btn-dashboard:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            transform: translateY(-3px);
        }

        /* Stats Bar */
        .stats-bar {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: var(--shadow-lg);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border-radius: var(--border-radius);
            transition: var(--transition);
            cursor: pointer;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .stat-number {
            font-size: 36px;
            font-weight: 800;
            color: var(--primary-color);
            display: block;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--gray-medium);
            font-weight: 500;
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

        /* Table Styling */
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .data-table thead th {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            font-weight: 600;
            padding: 18px 20px;
            text-align: left;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .data-table thead th:first-child {
            border-top-left-radius: var(--border-radius);
        }

        .data-table thead th:last-child {
            border-top-right-radius: var(--border-radius);
        }

        .data-table tbody tr {
            transition: var(--transition);
            border-bottom: 1px solid var(--gray-light);
        }

        .data-table tbody tr:last-child {
            border-bottom: none;
        }

        .data-table tbody tr:hover {
            background: #f8fafc;
            transform: translateX(5px);
        }

        .data-table td {
            padding: 18px 20px;
            font-size: 14px;
            color: var(--gray-dark);
            vertical-align: middle;
        }

        /* Column Specific Styles */
        .col-id {
            font-weight: 600;
            color: var(--dark-color);
            font-family: 'Monaco', 'Courier New', monospace;
        }

        .col-course, .col-semester, .col-category {
            font-weight: 500;
        }

        /* Badge Styling */
        .badge {
            display: inline-block;
            padding: 6px 12px;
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
        }

        /* Action Buttons */
        .table-btn {
            padding: 8px 16px;
            border-radius: var(--border-radius);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-view {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(67, 97, 238, 0.4);
        }

        .btn-delete {
            background: linear-gradient(135deg, var(--danger-color), #d32f75);
            color: white;
            box-shadow: 0 4px 12px rgba(239, 71, 111, 0.3);
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(239, 71, 111, 0.4);
        }

        /* Date Styling */
        .date-cell {
            font-family: 'Monaco', 'Courier New', monospace;
            font-size: 13px;
            color: var(--gray-medium);
            white-space: nowrap;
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
            font-size: 22px;
            color: var(--gray-dark);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .empty-state p {
            color: var(--gray-medium);
            max-width: 400px;
            margin: 0 auto 25px;
            font-size: 15px;
        }

        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .pagination-btn {
            padding: 10px 16px;
            min-width: 40px;
            border-radius: var(--border-radius);
            background: white;
            border: 2px solid var(--gray-light);
            color: var(--gray-dark);
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .pagination-btn:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .pagination-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
            cursor: default;
        }

        .pagination-info {
            color: var(--gray-medium);
            font-size: 14px;
            margin: 0 15px;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .main-container {
                padding: 0 20px;
            }
            
            .stats-bar {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }
            
            .header-section {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .action-btn {
                flex: 1;
                justify-content: center;
            }
            
            .table-container {
                overflow-x: auto;
            }
            
            .data-table {
                min-width: 800px;
            }
            
            .pagination-container {
                flex-direction: column;
            }
            
            .pagination-info {
                order: -1;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 576px) {
            .stats-bar {
                grid-template-columns: 1fr;
            }
            
            .page-title h1 {
                font-size: 24px;
            }
            
            .action-btn span {
                display: none;
            }
            
            .action-btn i {
                margin-right: 0;
            }
            
            .table-btn span {
                display: none;
            }
            
            .badge {
                font-size: 10px;
                padding: 4px 8px;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }

        /* Loading State */
        .loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid var(--gray-light);
            border-radius: 50%;
            border-top-color: var(--primary-color);
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="page-title">
                <i class="fas fa-book-open"></i>
                <div>
                    <h1>View Notes</h1>
                    <p>Manage and organize all uploaded study materials</p>
                </div>
            </div>
            <div class="header-actions">
                <a href="add_note.php" class="action-btn btn-add">
                    <i class="fas fa-plus"></i>
                    <span>Add Notes</span>
                </a>
                <a href="admindashboard.php" class="action-btn btn-dashboard">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>

        <!-- Stats Bar -->
        <?php
        $totalNotes = $totalRow['total'] ?? 0;
        $currentPageItems = mysqli_num_rows($result);
        ?>
        <div class="stats-bar fade-in">
            <div class="stat-item">
                <span class="stat-number"><?php echo $totalNotes; ?></span>
                <span class="stat-label">Total Notes</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo $currentPageItems; ?></span>
                <span class="stat-label">On This Page</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo $page; ?></span>
                <span class="stat-label">Current Page</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo $totalPages; ?></span>
                <span class="stat-label">Total Pages</span>
            </div>
        </div>

        <!-- Notes Table -->
        <div class="table-container fade-in">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> All Study Notes</h2>
            </div>

            <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Category</th>
                        <th>PDF</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)):
                        $pdf_url = "../pdf_uploads/" . rawurlencode($row['course_name']) . "/" . rawurlencode($row['semester_name']) . "/" . rawurlencode($row['pdf_file']);
                    ?>
                    <tr>
                        <td class="col-id">#<?php echo $row['id']; ?></td>
                        <td class="col-course">
                            <span class="badge badge-course"><?php echo htmlspecialchars($row['course_name']); ?></span>
                        </td>
                        <td class="col-semester">
                            <span class="badge badge-semester"><?php echo htmlspecialchars($row['semester_name']); ?></span>
                        </td>
                        <td class="col-category">
                            <span class="badge badge-category"><?php echo htmlspecialchars($row['category_name']); ?></span>
                        </td>
                        <td>
                            <?php if (!empty($row['pdf_file'])): ?>
                            <a href="<?php echo $pdf_url; ?>" 
                               target="_blank" 
                               class="table-btn btn-view"
                               title="View PDF">
                                <i class="fas fa-eye"></i>
                                <span>View</span>
                            </a>
                            <?php else: ?>
                            <span style="color: var(--gray-medium); font-style: italic;">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td class="date-cell"><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>
                        <td>
                            <a href="?delete=<?php echo $row['id']; ?>" 
                               class="table-btn btn-delete"
                               onclick="return confirm('Are you sure you want to delete this note?')">
                                <i class="fas fa-trash"></i>
                                <span>Delete</span>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3>No Notes Found</h3>
                <p>You haven't uploaded any study notes yet. Start by adding your first notes.</p>
                <a href="add_note.php" class="action-btn btn-add" style="margin-top: 20px;">
                    <i class="fas fa-plus"></i>
                    <span>Add First Notes</span>
                </a>
            </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination-container fade-in">
            <div class="pagination-info">
                Page <?php echo $page; ?> of <?php echo $totalPages; ?>
            </div>
            
            <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>" class="pagination-btn">
                <i class="fas fa-chevron-left"></i>
            </a>
            <?php endif; ?>
            
            <?php 
            $startPage = max(1, $page - 2);
            $endPage = min($totalPages, $page + 2);
            
            for ($i = $startPage; $i <= $endPage; $i++): 
            ?>
            <a href="?page=<?php echo $i; ?>" 
               class="pagination-btn <?php echo ($i == $page) ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?>" class="pagination-btn">
                <i class="fas fa-chevron-right"></i>
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // Add fade-in animation to elements
        document.addEventListener('DOMContentLoaded', function() {
            const fadeElements = document.querySelectorAll('.fade-in');
            fadeElements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.1}s`;
            });

            // Add hover effects to table rows
            const tableRows = document.querySelectorAll('.data-table tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.3s ease';
                });
            });

            // Add loading state to delete buttons
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (confirm('Are you sure you want to delete this note?')) {
                        const originalHTML = this.innerHTML;
                        this.innerHTML = '<span class="loading"></span> Deleting...';
                        this.style.pointerEvents = 'none';
                        this.style.opacity = '0.7';
                    } else {
                        e.preventDefault();
                    }
                });
            });

            // Add active state to pagination buttons
            const paginationButtons = document.querySelectorAll('.pagination-btn');
            paginationButtons.forEach(button => {
                if (button.classList.contains('active')) {
                    button.addEventListener('mouseenter', function() {
                        this.style.transform = 'none';
                    });
                }
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Alt + A to add notes
            if (e.altKey && e.key === 'a') {
                e.preventDefault();
                window.location.href = 'add_note.php';
            }
            // Alt + D for dashboard
            if (e.altKey && e.key === 'd') {
                e.preventDefault();
                window.location.href = 'admindashboard.php';
            }
        });

        // Print functionality
        function printNotes() {
            window.print();
        }

        // Search functionality placeholder
        function searchNotes() {
            const searchTerm = prompt('Search notes by course, semester, or category:');
            if (searchTerm) {
                // This would be implemented with AJAX in a real application
                alert('Search functionality would filter notes for: ' + searchTerm);
            }
        }
    </script>
</body>
</html>