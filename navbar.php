<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("config/db.php");

$username = $_SESSION['username'] ?? '';
$email    = $_SESSION['email'] ?? '';
$initials = strtoupper(substr($username, 0, 2));

// Check if theme is set in session, otherwise default to light
$theme = $_SESSION['theme'] ?? 'light';

// Toggle theme if requested
if (isset($_GET['toggle_theme'])) {
    $newTheme = ($theme === 'light') ? 'dark' : 'light';
    $_SESSION['theme'] = $newTheme;
    // Redirect to same page without the query parameter
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?php echo $theme; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizTyping</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', Arial, sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        :root {
            /* Light theme variables */
            --primary-bg: rgba(255, 255, 255, 0.95);
            --secondary-bg: #ffffff;
            --primary-text: #333333;
            --secondary-text: #666666;
            --accent-color: #4e4ef7;
            --accent-gradient: linear-gradient(135deg, #4e4ef7, #6a6aff);
            --hover-bg: #f1f5f9;
            --border-color: #e5e7eb;
            --shadow-color: rgba(0, 0, 0, 0.15);
            --card-bg: #ffffff;
            --logout-color: #ef4444;
            --success-color: #22c55e;
        }

        [data-theme="dark"] {
            /* Dark theme variables */
            --primary-bg: rgba(15, 23, 42, 0.95);
            --secondary-bg: #1e293b;
            --primary-text: #f1f5f9;
            --secondary-text: #cbd5e1;
            --accent-color: #818cf8;
            --accent-gradient: linear-gradient(135deg, #818cf8, #6366f1);
            --hover-bg: #334155;
            --border-color: #475569;
            --shadow-color: rgba(0, 0, 0, 0.4);
            --card-bg: #1e293b;
            --logout-color: #f87171;
            --success-color: #4ade80;
        }

        body {
            background-color: var(--secondary-bg);
            color: var(--primary-text);
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: var(--primary-bg);
            backdrop-filter: blur(10px);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 12px;
            box-shadow: 0 8px 25px var(--shadow-color);
            position: sticky;
            top: 10px;
            z-index: 1000;
            margin: 10px 20px;
            border: 1px solid var(--border-color);
        }

        /* Logo */
        .logo {
            font-size: 26px;
            font-weight: 700;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            font-size: 22px;
        }

        /* Links */
        .nav-links {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--primary-text);
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .nav-links a i {
            font-size: 14px;
        }

        .nav-links a:hover {
            background: var(--accent-gradient);
            color: #fff;
            transform: translateY(-2px);
        }

        /* Theme toggle */
        .theme-toggle {
            background: var(--hover-bg);
            border: 1px solid var(--border-color);
            border-radius: 50px;
            width: 60px;
            height: 30px;
            position: relative;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5px;
        }

        .theme-toggle i {
            font-size: 12px;
            z-index: 2;
        }

        .theme-toggle .fa-sun {
            color: #f59e0b;
        }

        .theme-toggle .fa-moon {
            color: #94a3b8;
        }

        .theme-toggle .toggle-thumb {
            position: absolute;
            width: 24px;
            height: 24px;
            background: var(--accent-gradient);
            border-radius: 50%;
            left: 3px;
            transition: transform 0.3s ease;
            z-index: 1;
        }

        [data-theme="dark"] .theme-toggle .toggle-thumb {
            transform: translateX(30px);
        }

        /* Profile Dropdown */
        .profile {
            position: relative;
            cursor: pointer;
        }

        .profile-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px;
            border-radius: 10px;
            background: var(--hover-bg);
            border: 1px solid var(--border-color);
            transition: all 0.2s ease;
        }

        .profile-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px var(--shadow-color);
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: var(--accent-gradient);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 600;
        }

        .profile-menu {
            position: absolute;
            top: 55px;
            right: 0;
            background: var(--card-bg);
            width: 220px;
            border-radius: 12px;
            box-shadow: 0 10px 25px var(--shadow-color);
            display: none;
            overflow: hidden;
            border: 1px solid var(--border-color);
            z-index: 1001;
        }

        .profile-menu.active {
            display: block;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .profile-header {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
            background: var(--hover-bg);
        }

        .profile-header h4 {
            font-size: 15px;
            margin-bottom: 3px;
            color: var(--primary-text);
        }

        .profile-header p {
            font-size: 13px;
            color: var(--secondary-text);
        }

        .profile-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            font-size: 14px;
            color: var(--primary-text);
            text-decoration: none;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.2s ease;
        }

        .profile-menu a:last-child {
            border-bottom: none;
        }

        .profile-menu a:hover {
            background: var(--hover-bg);
            padding-left: 20px;
        }

        .logout {
            color: var(--logout-color);
            font-weight: 600;
        }

        /* Buttons */
        .register {
            background: var(--success-color);
            color: #fff !important;
            border: none !important;
        }
        
        .login {
            border: 1px solid var(--border-color);
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
                margin: 10px;
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-links {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .profile-menu {
                position: fixed;
                top: auto;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100%;
                border-radius: 20px 20px 0 0;
            }
        }

        /* Notification badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Mobile menu toggle */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--primary-text);
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .mobile-toggle {
                display: block;
            }
            
            .nav-links {
                display: none;
                flex-direction: column;
                width: 100%;
                position: absolute;
                top: 100%;
                left: 0;
                background: var(--primary-bg);
                padding: 20px;
                border-radius: 0 0 12px 12px;
                box-shadow: 0 10px 25px var(--shadow-color);
                z-index: 999;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .navbar {
                position: relative;
            }
        }
    </style>
</head>

<body>

<div class="navbar">
    <div class="logo">
        <i class="fas fa-bolt"></i>
        <span>QuickQuiz</span>
    </div>

    <button class="mobile-toggle" id="mobileToggle">
        <i class="fas fa-bars"></i>
    </button>

    <ul class="nav-links" id="navLinks">
        <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="courses.php"><i class="fas fa-question-circle"></i> Quiz</a></li>
        <li><a href="typing_test.php"><i class="fas fa-keyboard"></i> Typing Test</a></li>
        <li><a href="view_courses.php"><i class="fas fa-sticky-note"></i> Notes</a></li>
        <li><a href="about.php"><i class="fas fa-award"></i> About Us</a></li>

        <?php if($username){ ?>
        <!-- Theme Toggle -->
        <li>
            <a href="?toggle_theme=1" class="theme-toggle-link" id="themeToggle">
                <div class="theme-toggle">
                    <i class="fas fa-sun"></i>
                    <i class="fas fa-moon"></i>
                    <div class="toggle-thumb"></div>
                </div>
            </a>
        </li>
        
        <!-- PROFILE -->
        <li class="profile">
            <div class="profile-btn" onclick="toggleMenu()">
                <div class="avatar"><?= $initials ?></div>
                <span><?= htmlspecialchars($username) ?></span>
                <div class="notification-badge">3</div>
            </div>

            <div class="profile-menu" id="profileMenu">
                <div class="profile-header">
                    <h4><?= htmlspecialchars($username) ?></h4>
                    <p><?= htmlspecialchars($email) ?></p>
                </div>
                <a href="userpanel/user/profile.php"><i class="fas fa-user"></i> My Profile</a>
                <a href="/quiz/userpanel/user/userdashbord.php"><i class="fas fa-columns"></i> User Panel</a>
                <a href="/quiz/userpanel/user/setting.php"><i class="fas fa-cog"></i> Settings</a>
                <a href="/quiz/userpanel/user/help_support.php"><i class="fas fa-question-circle"></i> Help & Support</a>
                <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </li>

        <?php } else { ?>
        <!-- Theme Toggle for logged out users -->
        <li>
            <a href="?toggle_theme=1" class="theme-toggle-link" id="themeToggle">
                <div class="theme-toggle">
                    <i class="fas fa-sun"></i>
                    <i class="fas fa-moon"></i>
                    <div class="toggle-thumb"></div>
                </div>
            </a>
        </li>
        
        <li><a href="register.php" class="register"><i class="fas fa-user-plus"></i> Register</a></li>
        <li><a href="login.php" class="login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
        <?php } ?>
    </ul>
</div>

<script>
    // Toggle profile menu
    function toggleMenu() {
        document.getElementById("profileMenu").classList.toggle("active");
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const profileMenu = document.getElementById('profileMenu');
        const profileBtn = document.querySelector('.profile-btn');
        
        if (profileMenu && profileBtn && !profileBtn.contains(event.target) && !profileMenu.contains(event.target)) {
            profileMenu.classList.remove('active');
        }
    });

    // Mobile menu toggle
    const mobileToggle = document.getElementById('mobileToggle');
    const navLinks = document.getElementById('navLinks');
    
    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
            // Change icon
            const icon = mobileToggle.querySelector('i');
            if (icon.classList.contains('fa-bars')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }

    // Theme toggle with smooth transition
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        // Remove default link behavior and toggle theme via JS for smoother experience
        themeToggle.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Add transition class to body for smooth theme change
            document.body.classList.add('theme-transition');
            
            // Redirect to toggle theme
            window.location.href = '?toggle_theme=1';
        });
    }

    // Add CSS for smooth theme transition
    const style = document.createElement('style');
    style.textContent = `
        .theme-transition * {
            transition: background-color 0.5s ease, color 0.5s ease, border-color 0.5s ease !important;
        }
    `;
    document.head.appendChild(style);

    // Check for system preference on first load
    window.addEventListener('DOMContentLoaded', function() {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        
        // If no theme is set in session, check system preference
        if (!currentTheme || currentTheme === 'null') {
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const defaultTheme = systemPrefersDark ? 'dark' : 'light';
            
            // Set the theme attribute
            document.documentElement.setAttribute('data-theme', defaultTheme);
            
            // Store in session via AJAX
            fetch(`?set_theme=${defaultTheme}`)
                .catch(err => console.log('Could not set theme:', err));
        }
    });
</script>

</body>
</html>