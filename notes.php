<?php
include("config/db.php");

/* COURSE CHECK */
if (!isset($_GET['course'])) {
    die("No course selected");
}

$course = mysqli_real_escape_string($con, $_GET['course']);
$semester = isset($_GET['semester']) ? mysqli_real_escape_string($con, $_GET['semester']) : '';

/* CHECK DATABASE CONNECTION */
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

/* FETCH SEMESTERS */
$semesters_query = mysqli_query($con,
    "SELECT DISTINCT semester_name
     FROM quiz_exam_notes
     WHERE course_name='$course'
     ORDER BY semester_name ASC");

if (!$semesters_query) {
    die("Error fetching semesters: " . mysqli_error($con));
}

$semester_count = mysqli_num_rows($semesters_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes - <?= htmlspecialchars($course) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    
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
            --warning: #f8961e;
            --danger: #f94144;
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
            max-width: 1400px;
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

        .navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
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
            border: 2px solid transparent;
        }

        .back-btn:hover {
            background: white;
            border-color: var(--primary);
            color: var(--primary);
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--gray);
            font-size: 0.95rem;
        }

        .breadcrumb a {
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
        }

        .breadcrumb a:hover {
            color: var(--secondary);
            text-decoration: underline;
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

        .stats-card {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 15px 30px;
            border-radius: var(--border-radius);
            font-weight: 700;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .semester-filter {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .filter-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .filter-icon {
            width: 50px;
            height: 50px;
            background: var(--light-gray);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.3rem;
        }

        .filter-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark);
        }

        .semester-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .semester-tab {
            padding: 12px 25px;
            background: var(--light-gray);
            border-radius: 8px;
            text-decoration: none;
            color: var(--dark);
            font-weight: 600;
            transition: var(--transition);
            border: 2px solid transparent;
        }

        .semester-tab:hover {
            background: white;
            border-color: var(--primary);
            color: var(--primary);
        }

        .semester-tab.active {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }

        .notes-container {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
            margin-bottom: 50px;
        }

        .notes-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .notes-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .notes-title i {
            color: var(--primary);
        }

        .notes-count {
            background: var(--light-gray);
            color: var(--dark);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
        }

        .dataTables_wrapper {
            overflow-x: auto;
        }

        .dataTable {
            width: 100% !important;
            border-collapse: collapse;
        }

        .dataTable thead th {
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
            color: white;
            padding: 18px 15px;
            font-weight: 600;
            text-align: left;
            border: none;
        }

        .dataTable tbody td {
            padding: 16px 15px;
            border-bottom: 1px solid var(--light-gray);
            vertical-align: middle;
        }

        .dataTable tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        .dataTable tbody tr:nth-child(even) {
            background-color: var(--light);
        }

        .badge {
            padding: 6px 15px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
        }

        .badge.course {
            background: rgba(67, 97, 238, 0.15);
            color: var(--primary);
            border: 1px solid rgba(67, 97, 238, 0.3);
        }

        .badge.semester {
            background: rgba(76, 201, 240, 0.15);
            color: #0a8ea8;
            border: 1px solid rgba(76, 201, 240, 0.3);
        }

        .badge.category {
            background: rgba(114, 9, 183, 0.15);
            color: var(--secondary);
            border: 1px solid rgba(114, 9, 183, 0.3);
        }

        .pdf-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--danger);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .pdf-btn:hover {
            background: #d63031;
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(249, 65, 68, 0.3);
        }

        .pdf-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .pdf-filename {
            font-size: 0.85rem;
            color: var(--gray);
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            padding: 5px 10px;
            background: var(--light-gray);
            border-radius: 4px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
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

        @media (max-width: 1200px) {
            .container {
                max-width: 95%;
            }
        }

        @media (max-width: 992px) {
            .dataTables_wrapper {
                font-size: 0.9rem;
            }
            
            .pdf-btn {
                padding: 8px 15px;
                font-size: 0.85rem;
            }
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
            
            .semester-tabs {
                justify-content: center;
            }
            
            .notes-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .dataTable thead th, .dataTable tbody td {
                padding: 12px 10px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 15px;
            }
            
            .header-container, .semester-filter, .notes-container {
                padding: 20px;
            }
            
            .course-title {
                font-size: 1.6rem;
            }
            
            .stats-card {
                padding: 12px 20px;
                font-size: 1rem;
            }
            
            .navigation {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .breadcrumb {
                font-size: 0.85rem;
            }
        }

        /* Search box styling */
        .dataTables_filter input {
            padding: 10px 15px;
            border: 2px solid var(--light-gray);
            border-radius: 8px;
            width: 250px;
            font-size: 1rem;
            transition: var(--transition);
        }

        .dataTables_filter input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        /* Pagination styling */
        .dataTables_paginate .paginate_button {
            padding: 8px 15px;
            margin: 0 3px;
            border-radius: 6px;
            border: 1px solid var(--light-gray);
            transition: var(--transition);
        }

        .dataTables_paginate .paginate_button:hover {
            background: var(--primary) !important;
            color: white !important;
            border-color: var(--primary);
        }

        .dataTables_paginate .paginate_button.current {
            background: linear-gradient(to right, var(--primary), var(--secondary)) !important;
            color: white !important;
            border-color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-container">
            <div class="navigation">
                <a href="view_courses.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Back to Courses
                </a>
                
                <div class="breadcrumb">
                    <a href="view_courses.php">Courses</a>
                    <i class="fas fa-chevron-right"></i>
                    <a href="view_semesters.php?course=<?= urlencode($course) ?>"><?= htmlspecialchars($course) ?></a>
                    <?php if (!empty($semester)): ?>
                        <i class="fas fa-chevron-right"></i>
                        <span><?= htmlspecialchars($semester) ?></span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="course-header">
                <div class="course-info">
                    <div class="course-icon-large">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h1 class="course-title">
                        <?= htmlspecialchars($course) ?>
                        <?php if (!empty($semester)): ?>
                            <span style="font-size: 1.4rem; color: var(--gray); display: block; margin-top: 5px;">
                                Semester: <?= htmlspecialchars($semester) ?>
                            </span>
                        <?php endif; ?>
                    </h1>
                </div>
                
                <?php if ($semester_count > 0): ?>
                    <div class="stats-card">
                        <i class="fas fa-layer-group"></i> <?php echo $semester_count; ?> Semester<?php echo $semester_count > 1 ? 's' : ''; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="semester-filter">
            <div class="filter-header">
                <div class="filter-icon">
                    <i class="fas fa-filter"></i>
                </div>
                <h2 class="filter-title">Filter by Semester</h2>
            </div>
            
            <div class="semester-tabs">
                <?php 
                // Reset pointer for semesters query
                if ($semesters_query) {
                    mysqli_data_seek($semesters_query, 0);
                    
                    if (mysqli_num_rows($semesters_query) > 0): 
                        $first_semester = true;
                        while ($sem = mysqli_fetch_assoc($semesters_query)): 
                            $current_semester = $sem['semester_name'];
                            $is_active = (empty($semester) && $first_semester) || $current_semester == $semester;
                            $first_semester = false;
                ?>
                    <a href="notes.php?course=<?= urlencode($course) ?>&semester=<?= urlencode($current_semester) ?>" 
                       class="semester-tab <?= $is_active ? 'active' : '' ?>">
                        <?= htmlspecialchars($current_semester) ?>
                    </a>
                <?php 
                        endwhile; 
                    else: ?>
                    <p style="color: var(--gray); padding: 15px;">No semesters available for this course.</p>
                <?php 
                    endif;
                } else { ?>
                    <p style="color: var(--danger); padding: 15px;">Error loading semesters.</p>
                <?php } ?>
            </div>
        </div>

        <div class="notes-container">
            <?php 
            // Get the semester to display
            $display_semester = $semester;
            if (empty($display_semester) && $semesters_query && mysqli_num_rows($semesters_query) > 0) {
                mysqli_data_seek($semesters_query, 0);
                $first_sem = mysqli_fetch_assoc($semesters_query);
                $display_semester = $first_sem['semester_name'];
            }
            
            if (!empty($display_semester)): 
                // Fetch notes for the selected semester
                $notes_query = mysqli_query(
                    $con,
                    "SELECT id, course_name, semester_name, category_name, pdf_file, created_at 
                     FROM quiz_exam_notes
                     WHERE course_name='$course'
                     AND semester_name='$display_semester'
                     ORDER BY created_at DESC"
                );
                
                if (!$notes_query) {
                    echo '<div class="error-message" style="background: rgba(249,65,68,0.1); color: var(--danger); padding: 20px; border-radius: 8px; margin-bottom: 20px;">Error fetching notes: ' . mysqli_error($con) . '</div>';
                    $notes_count = 0;
                } else {
                    $notes_count = mysqli_num_rows($notes_query);
                }
            ?>
                <div class="notes-header">
                    <h2 class="notes-title">
                        <i class="fas fa-sticky-note"></i>
                        Materials for <?= htmlspecialchars($display_semester) ?>
                    </h2>
                    
                    <?php if ($notes_count > 0): ?>
                        <div class="notes-count">
                            <i class="fas fa-file-pdf"></i> <?php echo $notes_count; ?> Document<?php echo $notes_count > 1 ? 's' : ''; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if ($notes_count > 0): ?>
                    <table id="notesTable" class="display">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Course</th>
                                <th>Semester</th>
                                <th>Category</th>
                                <th>PDF File</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($notes_query)): 
                                // Build PDF URL path based on course and semester
                                $pdf_url = "/quiz/adminpanel/pdf_uploads/" .
                                    rawurlencode($row['course_name']) . "/" .
                                    rawurlencode($row['semester_name']) . "/" .
                                    rawurlencode($row['pdf_file']);
                                
                                // Format created_at date
                                $created_date = date('d M Y', strtotime($row['created_at']));
                                $created_time = date('h:i A', strtotime($row['created_at']));
                            ?>
                                <tr>
                                    <td><strong>#<?= $row['id'] ?></strong></td>
                                    <td>
                                        <span class="badge course" title="<?= htmlspecialchars($row['course_name']) ?>">
                                            <?= htmlspecialchars($row['course_name']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge semester" title="<?= htmlspecialchars($row['semester_name']) ?>">
                                            <?= htmlspecialchars($row['semester_name']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge category" title="<?= htmlspecialchars($row['category_name']) ?>">
                                            <?= htmlspecialchars($row['category_name']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="pdf-info">
                                            <?php if (!empty($row['pdf_file'])): ?>
                                                <a class="pdf-btn" target="_blank" href="<?= $pdf_url ?>">
                                                    <i class="fas fa-file-pdf"></i> View PDF
                                                </a>
                                                <div class="pdf-filename" title="<?= htmlspecialchars($row['pdf_file']) ?>">
                                                    <i class="fas fa-paperclip"></i> <?= htmlspecialchars(substr($row['pdf_file'], 0, 30)) ?>
                                                    <?php if (strlen($row['pdf_file']) > 30): ?>...<?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                <span style="color: var(--gray); font-style: italic;">No PDF uploaded</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display: flex; flex-direction: column; gap: 3px;">
                                            <span style="font-weight: 600;"><?= $created_date ?></span>
                                            <small style="color: var(--gray);"><?= $created_time ?></small>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    
                    <script>
                        $(document).ready(function() {
                            $('#notesTable').DataTable({
                                "pageLength": 10,
                                "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                                "order": [[5, 'desc']], // Sort by Created At by default (column index 5)
                                "language": {
                                    "search": "Search:",
                                    "lengthMenu": "Show _MENU_ entries",
                                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                                    "infoEmpty": "Showing 0 to 0 of 0 entries",
                                    "infoFiltered": "(filtered from _MAX_ total entries)",
                                    "zeroRecords": "No matching records found",
                                    "paginate": {
                                        "previous": "<i class='fas fa-chevron-left'></i>",
                                        "next": "<i class='fas fa-chevron-right'></i>"
                                    }
                                },
                                "dom": '<"top"<"dataTables-header"lf>>rt<"bottom"<"dataTables-footer"ip>><"clear">',
                                "initComplete": function() {
                                    // Add custom styling to DataTables elements
                                    $('.dataTables_length select').addClass('form-control').css({
                                        'width': '80px',
                                        'display': 'inline-block'
                                    });
                                    
                                    $('.dataTables_filter input').addClass('form-control').attr('placeholder', 'Search materials...').css({
                                        'width': '300px'
                                    });
                                },
                                "responsive": true,
                                "autoWidth": false,
                                "columns": [
                                    { "width": "5%" },   // ID
                                    { "width": "15%" },  // Course
                                    { "width": "15%" },  // Semester
                                    { "width": "15%" },  // Category
                                    { "width": "30%" },  // PDF File
                                    { "width": "15%" }   // Created At
                                ]
                            });
                            
                            // Add custom CSS to DataTables wrapper
                            $('.dataTables_wrapper').css('margin-top', '20px');
                        });
                    </script>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-file-excel"></i>
                        </div>
                        <h3>No Materials Available</h3>
                        <p>There are no notes, quizzes, or exams for this semester yet.</p>
                        <div style="margin-top: 20px;">
                            <a href="admin_panel.php" class="back-btn" style="background: var(--primary); color: white;">
                                <i class="fas fa-plus-circle"></i> Add New Material
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h3>No Semester Selected</h3>
                    <p>Please select a semester from the filter above to view materials.</p>
                    <p style="margin-top: 10px; color: var(--gray); font-size: 0.9rem;">
                        If no semesters are showing, make sure materials have been added for this course.
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <footer>
            <p class="copyright">Notes Management System &copy; <?php echo date('Y'); ?></p>
            <p style="font-size: 0.85rem; margin-top: 5px; color: var(--gray);">
                Displaying <?= $notes_count ?? 0 ?> materials for <?= htmlspecialchars($course) ?>
                <?php if (!empty($display_semester)): ?> - <?= htmlspecialchars($display_semester) ?><?php endif; ?>
            </p>
        </footer>
    </div>

    <?php 
    // Close database connections
    if (isset($notes_query) && $notes_query) {
        mysqli_free_result($notes_query);
    }
    if (isset($semesters_query) && $semesters_query) {
        mysqli_free_result($semesters_query);
    }
    mysqli_close($con); 
    ?>
</body>
</html>