<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', Arial, sans-serif;
}

/* Navbar */
.navbar{
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    position: sticky;
    top: 0;
    z-index: 1000;
    margin: 10px 20px;
}

/* Logo */
.logo{
    font-size: 26px;
    font-weight: 700;
    letter-spacing: 1px;
    background: linear-gradient(135deg,#4e4ef7,#6a6aff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Nav Links */
.nav-links{
    list-style: none;
    display: flex;
    gap: 18px;
    align-items: center;
}

.nav-links li a{
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    color: #333;
    padding: 8px 14px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.nav-links li a:hover{
    background: linear-gradient(135deg,#4e4ef7,#6a6aff);
    color: #fff;
}

/* Buttons */
.register{
    background: linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff !important;
}

.login{
    border:1px solid #333;
}

.username{
    background: linear-gradient(135deg,#0ea5e9,#0284c7);
    color:#fff !important;
    font-weight:600;
    cursor: default;
}

.logout{
    background: linear-gradient(135deg,#ef4444,#dc2626);
    color:#fff !important;
}

/* Responsive */
@media(max-width:768px){
    .navbar{
        flex-direction: column;
        gap: 15px;
    }
    .nav-links{
        flex-direction: column;
    }
}
/* === VIEW PROFILE BUTTON === */
.profile-btn{
    border: none;
    background: linear-gradient(135deg, #3d3bc1ff, #22c55e);
    padding: 14px 26px;
    border-radius: 10px;
    cursor: pointer;
    transition: transform 0.2s ease, opacity 0.3s ease;
}

.profile-btn a{
    text-decoration: none;
    color: #ffffff;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.profile-btn:hover{
    opacity: 0.9;
    transform: translateY(-2px);
}

</style>
</head>

<body>

<div class="navbar">
    <div class="logo">QuizTyping</div>

    <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
        <li><a href="category.php">Quiz</a></li>
        <li><a href="typing_test.php">Typing Test</a></li>
        <button class="profile-btn">
    <a href="../quiz/userpanel/user/userdashbord.php">VIEW PROFILE</a>
</button>


        <?php if(isset($_SESSION['username'])){ ?>
            <!-- AFTER LOGIN -->
            <li>
                <a class="username">
                    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </a>
            </li>
            <li><a href="logout.php" class="logout">Logout</a></li>

        <?php } else { ?>
            <!-- BEFORE LOGIN -->
            <li><a href="register.php" class="register">Register</a></li>
            <li><a href="login.php" class="login">Login</a></li>
        <?php } ?>
    </ul>
</div>

</body>
</html>
