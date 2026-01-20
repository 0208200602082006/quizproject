<?php 
$con = mysqli_connect('localhost','root','','quiz_project');
session_start();
$username = $_SESSION['username'] ?? 'User';

$id = $_SESSION['userId'] ?? 0;
$qry = "SELECT * FROM users WHERE id='$id'";
$res = mysqli_query($con , $qry);
$row = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Quiz Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-dark: #3a56d4;
            --secondary-color: #7209b7;
            --success-color: #06d6a0;
            --info-color: #118ab2;
            --warning-color: #ffd166;
            --danger-color: #ef476f;
            --dark-color: #0f172a;
            --light-color: #f8f9fa;
            --gray-light: #e2e8f0;
            --gray-medium: #94a3b8;
            --gray-dark: #475569;
            --sidebar-width: 260px;
            --sidebar-collapsed: 80px;
            --header-height: 80px;
            --card-radius: 16px;
            --transition-speed: 0.3s;
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.07);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.12);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            color: #333;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--dark-color) 0%, #1e293b 100%);
            color: #fff;
            padding: 25px 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-xl);
            transition: width var(--transition-speed);
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }
        
        .sidebar.collapsed .logo-text,
        .sidebar.collapsed .menu-title,
        .sidebar.collapsed .menu-item-text {
            display: none;
        }
        
        .sidebar.collapsed .logo {
            justify-content: center;
        }
        
        .sidebar.collapsed .menu-item {
            justify-content: center;
            padding: 15px 0;
        }
        
        .sidebar.collapsed .menu-item i {
            margin-right: 0;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            padding: 0 20px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
            font-size: 24px;
            font-weight: 800;
            transition: transform var(--transition-speed);
        }
        
        .logo:hover {
            transform: scale(1.05);
        }
        
        .logo-icon {
            background: var(--primary-color);
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 20px;
        }
        
        .logo-text {
            font-size: 22px;
        }
        
        .toggle-sidebar {
            position: absolute;
            right: -12px;
            top: 30px;
            background: white;
            color: var(--dark-color);
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow-md);
            z-index: 101;
        }
        
        .menu {
            flex: 1;
            overflow-y: auto;
            padding: 0 15px;
        }
        
        .menu::-webkit-scrollbar {
            width: 5px;
        }
        
        .menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        
        .menu-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.5);
            margin: 25px 15px 10px;
            font-weight: 600;
        }
        
        .menu-list {
            list-style: none;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 12px;
            color: #cbd5e1;
            text-decoration: none;
            transition: all var(--transition-speed);
            cursor: pointer;
        }
        
        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .menu-item.active {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }
        
        .menu-item i {
            font-size: 18px;
            margin-right: 12px;
            width: 24px;
            text-align: center;
        }
        
        .menu-item-text {
            font-size: 14px;
            font-weight: 500;
        }
        
        .menu-badge {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 50px;
            margin-left: auto;
        }
        
        /* Main Content */
        .main {
            flex: 1;
            padding: 25px 30px;
            margin-left: var(--sidebar-width);
            transition: margin-left var(--transition-speed);
            width: calc(100% - var(--sidebar-width));
        }
        
        .sidebar.collapsed ~ .main {
            margin-left: var(--sidebar-collapsed);
            width: calc(100% - var(--sidebar-collapsed));
        }
        
        /* Header */
        .header {
            background: #ffffff;
            padding: 20px 30px;
            border-radius: var(--card-radius);
            box-shadow: var(--shadow-lg);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-left: 5px solid var(--primary-color);
        }
        
        .page-title h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }
        
        .page-title p {
            font-size: 14px;
            color: var(--gray-medium);
            font-weight: 500;
        }
        
        /* User Menu */
        .user-menu {
            position: relative;
            cursor: pointer;
        }
        
        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            border-radius: 12px;
            transition: background var(--transition-speed);
        }
        
        .admin-info:hover {
            background: var(--gray-light);
        }
        
        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #fff;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: var(--shadow-md);
        }
        
        .user-details .user-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .user-details .user-role {
            font-size: 12px;
            color: var(--gray-medium);
            font-weight: 500;
        }
        
        .dropdown {
            position: absolute;
            top: 65px;
            right: 0;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: var(--shadow-xl);
            width: 200px;
            display: none;
            overflow: hidden;
            z-index: 99;
            animation: fadeIn 0.2s ease;
            border: 1px solid var(--gray-light);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            text-decoration: none;
            color: var(--dark-color);
            font-size: 14px;
            border-bottom: 1px solid var(--gray-light);
            transition: background var(--transition-speed);
        }
        
        .dropdown-item:hover {
            background: #f8f9fa;
            color: var(--primary-color);
        }
        
        .dropdown-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            font-size: 16px;
        }
        
        .dropdown-item.logout {
            color: var(--danger-color);
            font-weight: 600;
        }
        
        /* Cards Section */
        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 20px;
        }
        
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .card-box {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border-radius: var(--card-radius);
            padding: 25px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--shadow-lg);
            transition: all var(--transition-speed);
            position: relative;
            overflow: hidden;
        }
        
        .card-box:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }
        
        .card-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--primary-color);
        }
        
        .card-box.users::before {
            background: var(--info-color);
        }
        
        .card-box.quizzes::before {
            background: var(--success-color);
        }
        
        .card-box.categories::before {
            background: var(--warning-color);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
        }
        
        .users .card-icon {
            background: linear-gradient(135deg, var(--info-color), #0d96c2);
        }
        
        .quizzes .card-icon {
            background: linear-gradient(135deg, var(--success-color), #05b989);
        }
        
        .categories .card-icon {
            background: linear-gradient(135deg, var(--warning-color), #e6b800);
        }
        
        .card-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .card-number {
            font-size: 42px;
            font-weight: 800;
            margin: 10px 0;
            color: var(--dark-color);
        }
        
        .card-trend {
            display: flex;
            align-items: center;
            font-size: 13px;
            font-weight: 600;
            margin-top: 8px;
        }
        
        .trend-up {
            color: var(--success-color);
        }
        
        .trend-down {
            color: var(--danger-color);
        }
        
        .card-footer {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed var(--gray-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-link {
            font-size: 13px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .card-link i {
            margin-left: 5px;
            transition: transform var(--transition-speed);
        }
        
        .card-link:hover i {
            transform: translateX(5px);
        }
        
        /* Stats Overview */
        .stats-container {
            background: white;
            border-radius: var(--card-radius);
            padding: 25px;
            box-shadow: var(--shadow-lg);
            margin-top: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .stat-item {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #f8fafc;
            border-radius: 12px;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 22px;
            color: white;
        }
        
        .stat-icon.courses {
            background: linear-gradient(135deg, #7209b7, #9d4edd);
        }
        
        .stat-icon.notes {
            background: linear-gradient(135deg, #f3722c, #f8961e);
        }
        
        .stat-icon.semesters {
            background: linear-gradient(135deg, #277da1, #4d908e);
        }
        
        .stat-info h4 {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
        }
        
        .stat-info p {
            font-size: 13px;
            color: var(--gray-medium);
        }
        
        /* Footer */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-light);
            text-align: center;
            color: var(--gray-medium);
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 992px) {
            .sidebar {
                width: var(--sidebar-collapsed);
            }
            
            .sidebar .logo-text,
            .sidebar .menu-title,
            .sidebar .menu-item-text {
                display: none;
            }
            
            .sidebar .logo {
                justify-content: center;
            }
            
            .sidebar .menu-item {
                justify-content: center;
                padding: 15px 0;
            }
            
            .sidebar .menu-item i {
                margin-right: 0;
            }
            
            .main {
                margin-left: var(--sidebar-collapsed);
                width: calc(100% - var(--sidebar-collapsed));
            }
        }
        
        @media (max-width: 768px) {
            .cards {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .user-menu {
                align-self: flex-end;
            }
            
            .main {
                padding: 20px 15px;
            }
        }
        
        @media (max-width: 576px) {
            .sidebar {
                width: 0;
                padding: 0;
                overflow: hidden;
            }
            
            .main {
                margin-left: 0;
                width: 100%;
            }
            
            .toggle-sidebar {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo-container">
            <a href="#" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-brain"></i>
                </div>
                <div class="logo-text">QuizAdmin</div>
            </a>
            <div class="toggle-sidebar" id="toggleSidebar">
                <i class="fas fa-chevron-left"></i>
            </div>
        </div>
        
        <div class="menu">
            <div class="menu-title">Dashboard</div>
            <ul class="menu-list">
                <li>
                    <a href="#" class="menu-item active">
                        <i class="fas fa-tachometer-alt"></i>
                        <span class="menu-item-text">Overview</span>
                    </a>
                </li>
            </ul>
            
            <div class="menu-title">Management</div>
            <ul class="menu-list">
                <li>
                    <a href="user.php" class="menu-item">
                        <i class="fas fa-users"></i>
                        <span class="menu-item-text">Users</span>
                        <span class="menu-badge"></span>
                    </a>
                </li>
                <li>
                    <a href="quiz.php" class="menu-item">
                        <i class="fas fa-question-circle"></i>
                        <span class="menu-item-text">Quizzes</span>
                        <span class="menu-badge"></span>
                    </a>
                </li>
                <li>
                    <a href="category.php" class="menu-item">
                        <i class="fas fa-tags"></i>
                        <span class="menu-item-text">Categories</span>
                        <span class="menu-badge"></span>
                    </a>
                </li>
                <li>
                    <a href="courses.php" class="menu-item">
                        <i class="fas fa-book"></i>
                        <span class="menu-item-text">Courses</span>
                    </a>
                </li>
                <li>
                    <a href="semesters.php" class="menu-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="menu-item-text">Semesters</span>
                    </a>
                </li>
                <li>
                    <a href="add_note.php" class="menu-item">
                        <i class="fas fa-sticky-note"></i>
                        <span class="menu-item-text">Add Notes</span>
                    </a>
                </li>
                <li>
                    <a href="view_notes.php" class="menu-item">
                        <i class="fas fa-eye"></i>
                        <span class="menu-item-text">View Notes</span>
                    </a>
                </li>
            </ul>
            
            <div class="menu-title">Settings</div>
            <ul class="menu-list">
                <li>
                    <a href="logout.php" class="menu-item">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="menu-item-text">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main">
        <!-- Header -->
        <div class="header">
            <div class="page-title">
                <h1>Dashboard Overview</h1>
                <p>Welcome back, <?php echo htmlspecialchars($username); ?>! Here's what's happening with your quiz system.</p>
            </div>
            
            <!-- User Dropdown -->
            <div class="user-menu" id="menuBox">
                <div class="admin-info" onclick="toggleMenu()">
                    <div class="avatar">
                        <?php echo strtoupper(substr($row['name'] ?? 'AD',0,2)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo htmlspecialchars($username); ?></div>
                        <div class="user-role">Administrator</div>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 14px; margin-left: 5px;"></i>
                </div>
                
                <div class="dropdown" id="userDropdown">
                    <a href="profile.php" class="dropdown-item">
                        <i class="fas fa-user"></i> My Profile
                    </a>
                    <a href="settings.php" class="dropdown-item">
                        <i class="fas fa-cog"></i> Settings
                    </a>
                    <a href="logout.php" class="dropdown-item logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Cards -->
        <h2 class="section-title">System Statistics</h2>
        <div class="cards">
            <div class="card-box users">
                <div class="card-header">
                    <div class="card-title">Registered Users</div>
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <?php
                    $qry = "SELECT id FROM users";
                    $query_run = mysqli_query($con,$qry);
                    $totalUsers = mysqli_num_rows($query_run);
                ?>
                <div class="card-number"><?php echo $totalUsers; ?></div>
                <div class="card-trend trend-up">
                    <i class="fas fa-arrow-up"></i> 12% from last month
                </div>
                <div class="card-footer">
                    <span>Total registered users</span>
                    <a href="user.php" class="card-link">View All <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <div class="card-box quizzes">
                <div class="card-header">
                    <div class="card-title">Active Quizzes</div>
                    <div class="card-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                </div>
                <?php
                    $quiz_qry = "SELECT id FROM quiz";
                    $quiz_run = mysqli_query($con,$quiz_qry);
                    $totalQuizzes = mysqli_num_rows($quiz_run);
                ?>
                <div class="card-number"><?php echo $totalQuizzes; ?></div>
                <div class="card-trend trend-up">
                    <i class="fas fa-arrow-up"></i> 8% from last month
                </div>
                <div class="card-footer">
                    <span>Quizzes available</span>
                    <a href="quiz.php" class="card-link">Manage <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <div class="card-box categories">
                <div class="card-header">
                    <div class="card-title">Categories</div>
                    <div class="card-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                </div>
                <?php
                    $cat_qry = "SELECT id FROM category";
                    $cat_run = mysqli_query($con,$cat_qry);
                    $totalCategories = mysqli_num_rows($cat_run);
                ?>
                <div class="card-number"><?php echo $totalCategories; ?></div>
                <div class="card-trend trend-up">
                    <i class="fas fa-arrow-up"></i> 5% from last month
                </div>
                <div class="card-footer">
                    <span>Quiz categories</span>
                    <a href="category.php" class="card-link">Browse <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Additional Stats -->
        <div class="stats-container">
            <h2 class="section-title">System Overview</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon courses">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-info">
                        <h4>15</h4>
                        <p>Active Courses</p>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon notes">
                        <i class="fas fa-sticky-note"></i>
                    </div>
                    <div class="stat-info">
                        <h4>47</h4>
                        <p>Study Notes</p>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon semesters">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h4>8</h4>
                        <p>Semesters</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Quiz Management System &copy; <?php echo date('Y'); ?>. All rights reserved.</p>
            <p>Version 2.1.0 | Last updated: <?php echo date('F j, Y'); ?></p>
        </div>
    </div>

    <script>
        // Toggle sidebar
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        const toggleIcon = toggleBtn.querySelector('i');
        
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            if (sidebar.classList.contains('collapsed')) {
                toggleIcon.className = 'fas fa-chevron-right';
            } else {
                toggleIcon.className = 'fas fa-chevron-left';
            }
        });
        
        // Toggle user dropdown
        function toggleMenu() {
            const menu = document.getElementById("userDropdown");
            menu.style.display = (menu.style.display === "block") ? "none" : "block";
        }
        
        // Close dropdown when clicking outside
        document.addEventListener("click", function(e) {
            const menuBox = document.getElementById("menuBox");
            const dropdown = document.getElementById("userDropdown");
            
            if (!menuBox.contains(e.target)) {
                dropdown.style.display = "none";
            }
        });
        
        // Close sidebar on mobile when clicking a menu item
        const menuItems = document.querySelectorAll('.menu-item');
        menuItems.forEach(item => {
            item.addEventListener('click', function() {
                if (window.innerWidth <= 576) {
                    sidebar.style.width = '0';
                    sidebar.style.padding = '0';
                }
            });
        });
        
        // Initialize with sidebar open on desktop
        window.addEventListener('load', function() {
            if (window.innerWidth <= 992) {
                sidebar.classList.add('collapsed');
                toggleIcon.className = 'fas fa-chevron-right';
            }
        });
        
        // Update on resize
        window.addEventListener('resize', function() {
            if (window.innerWidth <= 992 && !sidebar.classList.contains('collapsed')) {
                sidebar.classList.add('collapsed');
                toggleIcon.className = 'fas fa-chevron-right';
            } else if (window.innerWidth > 992 && sidebar.classList.contains('collapsed')) {
                sidebar.classList.remove('collapsed');
                toggleIcon.className = 'fas fa-chevron-left';
            }
        });
    </script>
</body>
</html>