<?php
$con = mysqli_connect('localhost','root','','quiz_project');
session_start();

// Get user info if available
$id = $_SESSION['id'] ?? 0;
$username = $_SESSION['username'] ?? 'User';

$qry = "SELECT * FROM users WHERE id='$id'";
$res = mysqli_query($con,$qry);
$row = mysqli_fetch_assoc($res);

// FETCH DATA FOR THE CHART (Last 5 quiz scores)
$chart_query = mysqli_query($con, "SELECT course_name, score FROM results WHERE user_id='$id' ORDER BY created_at DESC LIMIT 5");
$course_names = [];
$scores = [];

while($data = mysqli_fetch_assoc($chart_query)){
    $course_names[] = $data['course_name'];
    $scores[] = (int)$data['score'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | QuizMaster User</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-dark: #3a56d4;
            --secondary-color: #7209b7;
            --success-color: #06d6a0;
            --warning-color: #ffd166;
            --danger-color: #ef476f;
            --info-color: #118ab2;
            --dark-color: #1a1a2e;
            --light-color: #f8f9fa;
            --gray-light: #e2e8f0;
            --gray-medium: #94a3b8;
            --gray-dark: #475569;
            --sidebar-width: 280px;
            --header-height: 80px;
            --card-radius: 16px;
            --transition: all 0.3s ease;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 30px rgba(0,0,0,0.1);
            --shadow-xl: 0 20px 40px rgba(0,0,0,0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fb 0%, #eef2f7 100%);
            color: var(--dark-color);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--dark-color) 0%, #252a42 100%);
            color: white;
            padding: 30px 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-xl);
            transition: var(--transition);
        }

        .sidebar-logo {
            padding: 0 25px 30px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: white;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
        }

        .logo-text {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            flex: 1;
            padding: 0 20px;
            overflow-y: auto;
        }

        .menu-section {
            margin-bottom: 30px;
        }

        .menu-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 15px;
            padding-left: 10px;
            font-weight: 600;
        }

        .menu-list {
            list-style: none;
        }

        .menu-item {
            margin-bottom: 8px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 18px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 12px;
            transition: var(--transition);
            font-size: 15px;
            font-weight: 500;
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(8px);
        }

        .menu-link.active {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .menu-link i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 30px 40px;
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            animation: fadeInDown 0.5s ease;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .welcome-section h1 {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 8px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .welcome-section p {
            font-size: 15px;
            color: var(--gray-medium);
            font-weight: 500;
        }

        /* User Menu */
        .user-menu {
            position: relative;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 20px;
            background: white;
            border-radius: var(--card-radius);
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-md);
            border: 2px solid transparent;
        }

        .user-profile:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-lg);
            transform: translateY(-3px);
        }

        .user-avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            font-weight: 700;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-sm);
        }

        .user-details .user-name {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 4px;
        }

        .user-details .user-role {
            font-size: 13px;
            color: var(--gray-medium);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .user-role i {
            color: var(--primary-color);
        }

        /* Dropdown */
        .dropdown-menu {
            position: absolute;
            top: 75px;
            right: 0;
            width: 220px;
            background: white;
            border-radius: var(--card-radius);
            box-shadow: var(--shadow-xl);
            display: none;
            overflow: hidden;
            z-index: 99;
            animation: slideIn 0.2s ease;
            border: 1px solid var(--gray-light);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            color: var(--gray-dark);
            text-decoration: none;
            transition: var(--transition);
            border-bottom: 1px solid var(--gray-light);
            font-size: 14px;
            font-weight: 500;
        }

        .dropdown-item:hover {
            background: #f8fafc;
            color: var(--primary-color);
            padding-left: 25px;
        }

        .dropdown-item i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .dropdown-item.logout {
            color: var(--danger-color);
            font-weight: 600;
            border-bottom: none;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .stat-card {
            background: white;
            border-radius: var(--card-radius);
            padding: 30px;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-color);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
        }

        .stat-card:nth-child(1)::before { background: linear-gradient(to bottom, #4361ee, #3a56d4); }
        .stat-card:nth-child(2)::before { background: linear-gradient(to bottom, #06d6a0, #05b989); }
        .stat-card:nth-child(3)::before { background: linear-gradient(to bottom, #ffd166, #e6b800); }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 25px;
        }

        .stat-title {
            font-size: 14px;
            color: var(--gray-medium);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-card:nth-child(1) .stat-icon { background: linear-gradient(135deg, #4361ee, #3a56d4); }
        .stat-card:nth-child(2) .stat-icon { background: linear-gradient(135deg, #06d6a0, #05b989); }
        .stat-card:nth-child(3) .stat-icon { background: linear-gradient(135deg, #ffd166, #e6b800); }

        .stat-value {
            font-size: 42px;
            font-weight: 800;
            color: var(--dark-color);
            margin-bottom: 15px;
            line-height: 1;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .trend-up { color: var(--success-color); }
        .trend-down { color: var(--danger-color); }

        .stat-footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px dashed var(--gray-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-label {
            font-size: 13px;
            color: var(--gray-medium);
        }

        .stat-link {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .stat-link:hover {
            gap: 10px;
        }

        /* Chart Section */
        .chart-section {
            background: white;
            border-radius: var(--card-radius);
            padding: 35px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 40px;
            animation: fadeIn 0.8s ease;
            border: 1px solid var(--gray-light);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .chart-title h3 {
            font-size: 22px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 8px;
        }

        .chart-title p {
            font-size: 14px;
            color: var(--gray-medium);
        }

        .chart-container {
            height: 300px;
            position: relative;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .action-card {
            background: white;
            border-radius: var(--card-radius);
            padding: 25px;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
            text-align: center;
            text-decoration: none;
            color: var(--dark-color);
            border: 2px solid transparent;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 20px;
            transition: var(--transition);
        }

        .action-card:hover .action-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .action-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .action-desc {
            font-size: 13px;
            color: var(--gray-medium);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 90px;
                padding: 30px 0;
            }
            
            .logo-text,
            .menu-title,
            .menu-link span {
                display: none;
            }
            
            .logo {
                justify-content: center;
            }
            
            .logo-icon {
                margin: 0;
            }
            
            .menu-link {
                justify-content: center;
                padding: 15px 0;
            }
            
            .menu-link i {
                font-size: 20px;
                margin: 0;
            }
            
            .main-content {
                margin-left: 90px;
                padding: 25px 30px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 20px;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .chart-section {
                padding: 25px;
            }
            
            .user-profile {
                width: 100%;
                justify-content: center;
            }
            
            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 0;
                padding: 0;
                overflow: hidden;
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            
            .quick-actions {
                grid-template-columns: 1fr;
            }
            
            .stat-value {
                font-size: 36px;
            }
            
            .chart-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

        /* Custom Scrollbar */
        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        /* Notification Badge */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            background: var(--danger-color);
            color: white;
            font-size: 11px;
            font-weight: 600;
            border-radius: 20px;
            margin-left: auto;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-logo">
            <a href="#" class="logo">
                <div class="logo-icon">Q</div>
                <div class="logo-text">QuizMaster</div>
            </a>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-title">Dashboard</div>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="#" class="menu-link active">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Overview</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="menu-section">
                <div class="menu-title">Quiz</div>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="/quiz/courses.php" class="menu-link">
                            <i class="fas fa-play-circle"></i>
                            <span>Start Quiz</span>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="history.php" class="menu-link">
                            <i class="fas fa-history"></i>
                            <span>History</span>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="result.php" class="menu-link">
                            <i class="fas fa-chart-line"></i>
                            <span>Results</span>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="show_notes.php" class="menu-link">
                            <i class="fas fa-book"></i>
                            <span>Notes</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="menu-section">
                <div class="menu-title">Account</div>
                <ul class="menu-list">
                    <li class="menu-item">
                        <a href="profile.php" class="menu-link">
                            <i class="fas fa-user"></i>
                            <span>Profile</span>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="logout.php" class="menu-link">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="welcome-section">
                <h1>Welcome, <?= htmlspecialchars($username) ?></h1>
                <p>Track your learning progress and performance</p>
            </div>
            
            <!-- User Menu -->
            <div class="user-menu" id="userMenu">
                <div class="user-profile" onclick="toggleUserMenu()">
                    <div class="user-avatar">
                        <?= strtoupper(substr($row['name'] ?? 'US', 0, 2)) ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?= htmlspecialchars($username) ?></div>
                        <div class="user-role">
                            <i class="fas fa-user-circle"></i>
                            <span>User Panel</span>
                        </div>
                    </div>
                    <i class="fas fa-chevron-down"></i>
                </div>
                
                <div class="dropdown-menu" id="userDropdown">
                    <a href="profile.php" class="dropdown-item">
                        <i class="fas fa-user"></i>
                        <span>My Profile</span>
                    </a>
                    <a href="settings.php" class="dropdown-item">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                    <a href="logout.php" class="dropdown-item logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <!-- Card 1: Total Quizzes History -->
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Total Quizzes History</div>
                    <div class="stat-icon">
                        <i class="fas fa-history"></i>
                    </div>
                </div>
                <?php
                $q = mysqli_query($con, "SELECT COUNT(*) AS t FROM results WHERE user_id='$id'");
                $qr = mysqli_fetch_assoc($q);
                ?>
                <div class="stat-value"><?= $qr['t'] ?? 0 ?></div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i>
                    <span>From last month</span>
                </div>
                <div class="stat-footer">
                    <span class="stat-label">All attempts</span>
                    <a href="history.php" class="stat-link">
                        View History
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Card 2: Total Score -->
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Total Score</div>
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <?php
                $s = mysqli_query($con, "SELECT SUM(score) AS ts FROM results WHERE user_id='$id'");
                $sr = mysqli_fetch_assoc($s);
                ?>
                <div class="stat-value"><?= $sr['ts'] ?? 0 ?></div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-chart-line"></i>
                    <span>Growing</span>
                </div>
                <div class="stat-footer">
                    <span class="stat-label">Total points</span>
                    <a href="result.php" class="stat-link">
                        View Results
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Card 3: Available Categories -->
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">Available Categories</div>
                    <div class="stat-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                </div>
                <?php
                $c = mysqli_query($con, "SELECT COUNT(*) AS tc FROM category");
                $cr = mysqli_fetch_assoc($c);
                ?>
                <div class="stat-value"><?= $cr['tc'] ?? 0 ?></div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-plus"></i>
                    <span>More added</span>
                </div>
                <div class="stat-footer">
                    <span class="stat-label">Quiz categories</span>
                    <a href="/quiz/courses.php" class="stat-link">
                        Explore All
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="chart-section">
            <div class="chart-header">
                <div class="chart-title">
                    <h3>Recent Quiz Performance</h3>
                    <p>Your last 5 quiz attempts visualized</p>
                </div>
                <div class="chart-actions">
                    <button class="stat-link" onclick="refreshChart()">
                        <i class="fas fa-sync-alt"></i>
                        Refresh
                    </button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="/quiz/courses.php" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-play"></i>
                </div>
                <div class="action-title">Start New Quiz</div>
                <div class="action-desc">Test your knowledge now</div>
            </a>
            
            <a href="show_notes.php" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="action-title">Study Notes</div>
                <div class="action-desc">Access learning materials</div>
            </a>
            
            <a href="result.php" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="action-title">View Results</div>
                <div class="action-desc">Check your performance</div>
            </a>
            
            <a href="profile.php" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div class="action-title">Edit Profile</div>
                <div class="action-desc">Update your information</div>
            </a>
        </div>
    </div>

    <script>
        // User menu toggle
        function toggleUserMenu() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const userMenu = document.getElementById('userMenu');
            const dropdown = document.getElementById('userDropdown');
            
            if (!userMenu.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Chart data from PHP
        const courseLabels = <?php echo json_encode(array_reverse($course_names)); ?>;
        const scoreData = <?php echo json_encode(array_reverse($scores)); ?>;

        // Initialize chart
        let performanceChart;
        function initializeChart() {
            const ctx = document.getElementById('performanceChart').getContext('2d');
            
            performanceChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: courseLabels,
                    datasets: [{
                        label: 'Score',
                        data: scoreData,
                        backgroundColor: [
                            'rgba(67, 97, 238, 0.9)',
                            'rgba(114, 9, 183, 0.9)',
                            'rgba(6, 214, 160, 0.9)',
                            'rgba(255, 209, 102, 0.9)',
                            'rgba(239, 71, 111, 0.9)'
                        ],
                        borderRadius: 10,
                        borderWidth: 0,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleFont: { size: 14 },
                            bodyFont: { size: 14 },
                            padding: 12,
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                font: { size: 12 },
                                stepSize: 1
                            },
                            title: {
                                display: true,
                                text: 'Score',
                                font: { size: 14, weight: '600' }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: { size: 12 }
                            },
                            title: {
                                display: true,
                                text: 'Course Name',
                                font: { size: 14, weight: '600' }
                            }
                        }
                    },
                    animation: {
                        duration: 1000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        }

        // Refresh chart function
        function refreshChart() {
            if (performanceChart) {
                performanceChart.destroy();
            }
            initializeChart();
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            initializeChart();
            
            // Add animation to cards
            const cards = document.querySelectorAll('.stat-card, .action-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });

        // Auto-refresh chart every 30 seconds
        setInterval(refreshChart, 30000);
    </script>
</body>
</html>