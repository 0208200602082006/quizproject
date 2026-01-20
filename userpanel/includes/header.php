<?php


$username = $_SESSION['username'] ?? 'User';
$profileImg = $_SESSION['image'] ?? '../assets/images/profile.jpg';
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body{
            background:#eef1f7;
            font-family:Arial, sans-serif;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            padding: 12px 25px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-btn {
            font-size: 22px;
            cursor: pointer;
            color: #6c4eff;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: #f4f2fa;
            padding: 8px 15px;
            border-radius: 30px;
            width: 350px;
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            margin: 0 10px;
            font-size: 14px;
        }

        .search-icon,
        .filter-icon {
            font-size: 16px;
            cursor: pointer;
            color: #777;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 18px;
            position: relative;
        }

        .icon {
            font-size: 18px;
            cursor: pointer;
            color: #555;
        }

        /* PROFILE */
        .profile {
            display: flex;
            align-items: center;
            cursor: pointer;
            position: relative;
            user-select:none;
        }

        .profile-img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 2px solid #6c4eff;
            object-fit: cover;
        }

        .profile-name {
            margin-left: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        /* DROPDOWN */
        .dropdown {
            position: absolute;
            top: 55px;
            right: 0;
            background: #fff;
            width: 170px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.12);
            display: none;
            overflow: hidden;
            z-index: 100;
        }

        .dropdown a {
            display: block;
            padding: 12px 15px;
            text-decoration: none;
            color: #333;
            font-size: 14px;
        }

        .dropdown a:hover {
            background: #f4f2fa;
            color: #6c4eff;
        }

        .dropdown.show {
            display: block;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div class="nav-left">
        <span class="menu-btn">&#9776;</span>

        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" placeholder="Search here..." />
            <span class="filter-icon">⚙️</span>
        </div>
    </div>

    <div class="nav-right">
        <span class="icon">🔔</span> 

        <!-- PROFILE -->
        <div class="profile" id="profileBtn">
            <img src="<?php echo $profileImg; ?>" class="profile-img">
            <span class="profile-name">
                Welcome, <?php echo htmlspecialchars($username); ?>
            </span>

            <div class="dropdown" id="profileDropdown">
                <a href="profile.php">My Profile</a>
                <a href="setting.php">Settings</a>
                <a href="../auth/logout.php">Logout</a>
            </div>
        </div>
    </div>
</div>

<script>
    const profileBtn = document.getElementById("profileBtn");
    const dropdown   = document.getElementById("profileDropdown");

    profileBtn.addEventListener("click", function(e){
        e.stopPropagation();
        dropdown.classList.toggle("show");
    });

    document.addEventListener("click", function(){
        dropdown.classList.remove("show");
    });
</script>

</body>
</html>
