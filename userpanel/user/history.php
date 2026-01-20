<?php
session_start();
include("../../config/db.php");

/* CURRENT USER */
$user_id = $_SESSION['id'] ?? 0;

/* PAGINATION */
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page = ($page < 1) ? 1 : $page;
$offset = ($page - 1) * $limit;

/* TOTAL RECORDS */
$stmt1 = $con->prepare("SELECT COUNT(*) AS total FROM results WHERE user_id = ?");
$stmt1->bind_param("i", $user_id);
$stmt1->execute();
$totalResults = $stmt1->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalResults / $limit);
$stmt1->close();

/* FETCH RESULTS WITH USERNAME */
$stmt2 = $con->prepare("
    SELECT id, username, course_name, semester_name, level, score, total, percentage, created_at
    FROM results
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT ? OFFSET ?
");
$stmt2->bind_param("iii", $user_id, $limit, $offset);
$stmt2->execute();
$res = $stmt2->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment History | SkillMastery Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
    :root {
        --primary: #4F46E5;
        --primary-dark: #4338CA;
        --secondary: #10B981;
        --accent: #F59E0B;
        --danger: #EF4444;
        --dark: #111827;
        --light: #F9FAFB;
        --gray-100: #F3F4F6;
        --gray-200: #E5E7EB;
        --gray-600: #4B5563;
        --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        padding: 20px;
    }

    .history-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header */
    .history-header {
        background: white;
        border-radius: var(--radius-lg);
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .history-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .header-content h1 {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 10px;
        background: linear-gradient(135deg, var(--primary) 0%, #7C3AED 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .header-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(79, 70, 229, 0.1);
        color: var(--primary);
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
        border: 1px solid rgba(79, 70, 229, 0.2);
    }

    .header-stats {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .stat-card {
        background: var(--gray-100);
        padding: 15px 25px;
        border-radius: var(--radius-md);
        text-align: center;
        min-width: 150px;
    }

    .stat-value {
        display: block;
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary);
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    /* Filters */
    .filters-section {
        background: white;
        border-radius: var(--radius-lg);
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--gray-200);
    }

    .filters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .filter-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-600);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-select {
        padding: 12px;
        border-radius: var(--radius-md);
        border: 2px solid var(--gray-200);
        background: white;
        font-family: 'Inter', sans-serif;
        color: var(--dark);
        transition: var(--transition);
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    /* Results Container */
    .results-container {
        background: white;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        margin-bottom: 40px;
    }

    /* Table */
    .results-table {
        width: 100%;
        border-collapse: collapse;
    }

    .results-table thead {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    }

    .results-table th {
        padding: 18px 15px;
        text-align: left;
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border: none;
    }

    .results-table th:first-child {
        border-top-left-radius: var(--radius-lg);
    }

    .results-table th:last-child {
        border-top-right-radius: var(--radius-lg);
    }

    .results-table tbody tr {
        transition: var(--transition);
        border-bottom: 1px solid var(--gray-200);
    }

    .results-table tbody tr:hover {
        background: rgba(79, 70, 229, 0.03);
    }

    .results-table tbody tr:nth-child(even) {
        background: var(--gray-100);
    }

    .results-table tbody tr:nth-child(even):hover {
        background: rgba(79, 70, 229, 0.05);
    }

    .results-table td {
        padding: 18px 15px;
        color: var(--dark);
    }

    /* Table Cells Styling */
    .assessment-id {
        font-weight: 700;
        color: var(--gray-600);
        font-family: 'Monaco', 'Courier New', monospace;
    }

    .student-name {
        font-weight: 600;
        color: var(--dark);
    }

    .course-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .course-name {
        font-weight: 600;
        color: var(--dark);
    }

    .semester-name {
        font-size: 0.85rem;
        color: var(--gray-600);
    }

    .level-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .level-badge.easy {
        background: rgba(16, 185, 129, 0.1);
        color: #10B981;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .level-badge.medium {
        background: rgba(245, 158, 11, 0.1);
        color: #F59E0B;
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .level-badge.hard {
        background: rgba(239, 68, 68, 0.1);
        color: #EF4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .score-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .score-value {
        font-weight: 700;
        font-size: 1.1rem;
    }

    .score-total {
        font-size: 0.85rem;
        color: var(--gray-600);
    }

    .percentage-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.9rem;
        text-align: center;
        min-width: 80px;
    }

    .percentage-badge.excellent {
        background: rgba(16, 185, 129, 0.1);
        color: #10B981;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .percentage-badge.good {
        background: rgba(245, 158, 11, 0.1);
        color: #F59E0B;
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .percentage-badge.fair {
        background: rgba(239, 68, 68, 0.1);
        color: #EF4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .date-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .date-value {
        font-weight: 600;
    }

    .time-value {
        font-size: 0.85rem;
        color: var(--gray-600);
    }

    .action-cell {
        text-align: center;
    }

    .view-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--primary);
        color: white;
        padding: 8px 16px;
        border-radius: var(--radius-sm);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        transition: var(--transition);
        border: 1px solid var(--primary);
    }

    .view-btn:hover {
        background: white;
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    /* Pagination */
    .pagination-section {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        margin-bottom: 40px;
    }

    .pagination-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: var(--radius-md);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: 2px solid var(--gray-200);
        background: white;
        color: var(--dark);
    }

    .pagination-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
        transform: translateY(-2px);
    }

    .pagination-btn.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    .pagination-info {
        background: var(--gray-100);
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
        color: var(--gray-600);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--gray-200);
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        color: var(--gray-600);
        margin-bottom: 10px;
    }

    .empty-state p {
        color: var(--gray-600);
        margin-bottom: 30px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Action Buttons */
    .action-section {
        text-align: center;
        margin-bottom: 30px;
    }

    .primary-btn {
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
    }

    .primary-btn:hover {
        background: white;
        color: var(--primary);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);
    }

    /* Footer */
    .history-footer {
        text-align: center;
        padding: 30px 0;
        color: var(--gray-600);
        font-size: 0.875rem;
        border-top: 1px solid var(--gray-200);
        margin-top: 40px;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .results-container {
            overflow-x: auto;
        }
        
        .results-table {
            min-width: 900px;
        }
    }

    @media (max-width: 768px) {
        body {
            padding: 15px;
        }
        
        .history-header {
            padding: 25px 20px;
        }
        
        .history-header h1 {
            font-size: 1.8rem;
        }
        
        .header-stats {
            gap: 15px;
        }
        
        .stat-card {
            min-width: 120px;
            padding: 12px 20px;
        }
        
        .stat-value {
            font-size: 1.5rem;
        }
        
        .filters-grid {
            grid-template-columns: 1fr;
        }
        
        .pagination-section {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 480px) {
        .history-header h1 {
            font-size: 1.5rem;
        }
        
        .header-badge {
            padding: 8px 16px;
            font-size: 0.75rem;
        }
        
        .header-stats {
            flex-direction: column;
            align-items: center;
        }
        
        .stat-card {
            width: 100%;
            max-width: 200px;
        }
        
        .pagination-section {
            flex-direction: column;
        }
        
        .pagination-btn {
            width: 100%;
            max-width: 200px;
            justify-content: center;
        }
    }
    </style>
</head>
<body>

<div class="history-wrapper">
    <!-- Header -->
    <div class="history-header">
        <div class="header-content">
            <h1>Assessment History</h1>
            <span class="header-badge">
                <i class="fas fa-history"></i>
                Performance Tracking Dashboard
            </span>
            
            <div class="header-stats">
                <div class="stat-card">
                    <span class="stat-value"><?= $totalResults ?></span>
                    <span class="stat-label">Total Assessments</span>
                </div>
                <div class="stat-card">
                    <span class="stat-value">
                        <?php 
                        $avgQuery = mysqli_query($con, "SELECT AVG(percentage) as avg_score FROM results WHERE user_id = '$user_id'");
                        $avgResult = mysqli_fetch_assoc($avgQuery);
                        echo $avgResult['avg_score'] ? round($avgResult['avg_score'], 1) : 0;
                        ?>
                    </span>
                    <span class="stat-label">Average Score</span>
                </div>
                <div class="stat-card">
                    <span class="stat-value">
                        <?php 
                        $lastWeek = date('Y-m-d', strtotime('-7 days'));
                        $weekQuery = mysqli_query($con, "SELECT COUNT(*) as count FROM results WHERE user_id = '$user_id' AND created_at >= '$lastWeek'");
                        $weekResult = mysqli_fetch_assoc($weekQuery);
                        echo $weekResult['count'];
                        ?>
                    </span>
                    <span class="stat-label">Last 7 Days</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters-section">
        <div class="filters-grid">
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-filter"></i>
                    Filter by Level
                </label>
                <select class="filter-select" onchange="filterTable()" id="levelFilter">
                    <option value="">All Levels</option>
                    <option value="Easy">Easy</option>
                    <option value="Medium">Medium</option>
                    <option value="Hard">Hard</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-calendar"></i>
                    Time Period
                </label>
                <select class="filter-select" onchange="filterTable()" id="timeFilter">
                    <option value="">All Time</option>
                    <option value="7">Last 7 Days</option>
                    <option value="30">Last 30 Days</option>
                    <option value="90">Last 90 Days</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-sort-amount-down"></i>
                    Sort By
                </label>
                <select class="filter-select" onchange="filterTable()" id="sortFilter">
                    <option value="date_desc">Most Recent</option>
                    <option value="date_asc">Oldest</option>
                    <option value="score_desc">Highest Score</option>
                    <option value="score_asc">Lowest Score</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Action Button -->
    <div class="action-section">
        <a href="../../courses.php" class="primary-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Academic Programs
        </a>
    </div>

    <!-- Results Container -->
    <div class="results-container">
        <?php if($res->num_rows == 0): ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3>No Assessment History Found</h3>
                <p>You haven't completed any assessments yet. Start your learning journey by taking an assessment.</p>
                <a href="../../courses.php" class="primary-btn" style="margin-top: 20px;">
                    <i class="fas fa-play-circle"></i>
                    Start First Assessment
                </a>
            </div>
        <?php else: ?>
            <table class="results-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Program & Semester</th>
                        <th>Level</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Date & Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = $offset + 1;
                    while($row = $res->fetch_assoc()):
                        $percentage = (int)$row['percentage'];
                        $percentageClass = ($percentage >= 80) ? 'excellent' : (($percentage >= 60) ? 'good' : 'fair');
                        $date = date("M d, Y", strtotime($row['created_at']));
                        $time = date("h:i A", strtotime($row['created_at']));
                    ?>
                    <tr>
                        <td class="assessment-id">#<?= $row['id'] ?></td>
                        <td class="student-name"><?= htmlspecialchars($row['username'] ?? 'Guest') ?></td>
                        <td>
                            <div class="course-info">
                                <span class="course-name"><?= htmlspecialchars($row['course_name']) ?></span>
                                <span class="semester-name"><?= htmlspecialchars($row['semester_name']) ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="level-badge <?= strtolower($row['level']) ?>">
                                <?= $row['level'] ?>
                            </span>
                        </td>
                        <td>
                            <div class="score-info">
                                <span class="score-value"><?= $row['score'] ?></span>
                                <span class="score-total">/ <?= $row['total'] ?> questions</span>
                            </div>
                        </td>
                        <td>
                            <span class="percentage-badge <?= $percentageClass ?>">
                                <?= $percentage ?>%
                            </span>
                        </td>
                        <td>
                            <div class="date-info">
                                <span class="date-value"><?= $date ?></span>
                                <span class="time-value"><?= $time ?></span>
                            </div>
                        </td>
                        <td class="action-cell">
                            <a href="result_details.php?id=<?= $row['id'] ?>" class="view-btn">
                                <i class="fas fa-eye"></i>
                                View
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if($totalPages > 1): ?>
    <div class="pagination-section">
        <a href="?page=<?= $page-1 ?>" class="pagination-btn <?= $page <= 1 ? 'disabled' : '' ?>">
            <i class="fas fa-chevron-left"></i>
            Previous
        </a>
        
        <span class="pagination-info">
            Page <?= $page ?> of <?= $totalPages ?>
        </span>
        
        <a href="?page=<?= $page+1 ?>" class="pagination-btn <?= $page >= $totalPages ? 'disabled' : '' ?>">
            Next
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <div class="history-footer">
        <p>SkillMastery Pro Assessment Platform &copy; <?php echo date('Y'); ?></p>
        <p style="margin-top: 8px; font-size: 0.75rem; opacity: 0.7;">
            Displaying <?= $res->num_rows ?> of <?= $totalResults ?> assessments
        </p>
    </div>
</div>

<script>
function filterTable() {
    const level = document.getElementById('levelFilter').value;
    const time = document.getElementById('timeFilter').value;
    const sort = document.getElementById('sortFilter').value;
    
    let url = '?';
    if (level) url += 'level=' + encodeURIComponent(level) + '&';
    if (time) url += 'time=' + encodeURIComponent(time) + '&';
    if (sort) url += 'sort=' + encodeURIComponent(sort) + '&';
    
    // Remove trailing & if present
    url = url.replace(/&$/, '');
    
    window.location.href = url;
}

// Highlight current filters from URL parameters
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('level')) {
        document.getElementById('levelFilter').value = urlParams.get('level');
    }
    
    if (urlParams.has('time')) {
        document.getElementById('timeFilter').value = urlParams.get('time');
    }
    
    if (urlParams.has('sort')) {
        document.getElementById('sortFilter').value = urlParams.get('sort');
    }
});

// Animate table rows on load
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.results-table tbody tr');
    rows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            row.style.opacity = '1';
            row.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>

</body>
</html>