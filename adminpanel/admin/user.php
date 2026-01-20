<?php
session_start();

/* DB CONNECTION */
$con = mysqli_connect("localhost", "root", "", "quiz_project");
if (!$con) {
    die("Database connection failed");
}

/* UPDATE ROLE */
if (isset($_POST['update_role'])) {
    $user_id = $_POST['user_id'];
    $role    = $_POST['role'];
    mysqli_query($con, "UPDATE users SET role='$role' WHERE id='$user_id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* FETCH USERS */
$query = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($con, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | Admin Dashboard</title>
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
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            padding: 25px 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid var(--primary-color);
        }

        .title-section h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 8px;
        }

        .title-section p {
            font-size: 14px;
            color: var(--gray-medium);
            font-weight: 500;
        }

        .dashboard-btn {
            padding: 12px 28px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            text-decoration: none;
            border-radius: var(--border-radius);
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.3);
        }

        .dashboard-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        }

        .dashboard-btn:active {
            transform: translateY(-1px);
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--shadow-lg);
            transition: all 0.3s ease;
            border-top: 4px solid var(--primary-color);
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg) 0px 15px 35px;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--gray-medium);
            font-weight: 500;
        }

        /* Table Container */
        .table-wrapper {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            margin-bottom: 40px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        thead {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        th {
            padding: 18px 20px;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
        }

        th:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 1px;
            height: 20px;
            background: rgba(255, 255, 255, 0.3);
        }

        tbody tr {
            border-bottom: 1px solid var(--gray-light);
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        td {
            padding: 18px 20px;
            color: var(--gray-dark);
            font-size: 14px;
        }

        /* User Info Cells */
        .user-id {
            font-weight: 600;
            color: var(--dark-color);
            font-family: 'Monaco', 'Courier New', monospace;
        }

        .user-name {
            font-weight: 600;
            color: var(--dark-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .user-email {
            color: var(--gray-dark);
            font-size: 13.5px;
        }

        /* Role Badge */
        .role-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .role-badge.user {
            background: rgba(6, 214, 160, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(6, 214, 160, 0.3);
        }

        .role-badge.admin {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
            border: 1px solid rgba(67, 97, 238, 0.3);
        }

        /* Role Select Form */
        .role-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .role-select {
            padding: 10px 14px;
            border: 2px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-size: 14px;
            font-weight: 500;
            color: var(--dark-color);
            background: white;
            cursor: pointer;
            transition: all 0.2s ease;
            min-width: 120px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .role-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .role-select option {
            padding: 10px;
            font-size: 14px;
        }

        /* Update Button */
        .update-btn {
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .update-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        }

        .update-btn:active {
            transform: translateY(0);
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

        /* Success Message */
        .success-message {
            background: rgba(6, 214, 160, 0.1);
            color: var(--success-color);
            padding: 15px 20px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid var(--success-color);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .success-message i {
            font-size: 20px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .container {
                padding: 0 15px;
            }
            
            .top-bar {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .title-section h1 {
                font-size: 24px;
            }
            
            .dashboard-btn {
                width: 100%;
                justify-content: center;
            }
            
            .table-wrapper {
                margin: 0 -15px;
                border-radius: 0;
            }
        }

        @media (max-width: 576px) {
            .role-form {
                flex-direction: column;
                align-items: stretch;
            }
            
            .update-btn {
                justify-content: center;
            }
            
            th, td {
                padding: 14px 12px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="title-section">
                <h1>User Management</h1>
                <p>Manage all registered users and their permissions</p>
            </div>
            <a href="admindashboard.php" class="dashboard-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Dashboard</span>
            </a>
        </div>

        <?php
        // Count users
        $count_query = "SELECT COUNT(*) as total_users FROM users";
        $count_result = mysqli_query($con, $count_query);
        $count_data = mysqli_fetch_assoc($count_result);
        $total_users = $count_data['total_users'];
        
        // Count admins
        $admin_query = "SELECT COUNT(*) as total_admins FROM users WHERE role = 'admin'";
        $admin_result = mysqli_query($con, $admin_query);
        $admin_data = mysqli_fetch_assoc($admin_result);
        $total_admins = $admin_data['total_admins'];
        
        // Count regular users
        $regular_query = "SELECT COUNT(*) as total_regular FROM users WHERE role = 'user'";
        $regular_result = mysqli_query($con, $regular_query);
        $regular_data = mysqli_fetch_assoc($regular_result);
        $total_regular = $regular_data['total_regular'];
        ?>

        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $total_users; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, var(--success-color), #05b989);">
                    <i class="fas fa-user"></i>
                </div>
                <div class="stat-number"><?php echo $total_regular; ?></div>
                <div class="stat-label">Regular Users</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-number"><?php echo $total_admins; ?></div>
                <div class="stat-label">Administrators</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, var(--warning-color), #e6b800);">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number">100%</div>
                <div class="stat-label">Active Rate</div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="table-wrapper">
            <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): 
                        $initials = strtoupper(substr($row['username'], 0, 2));
                        $role_class = $row['role'] == 'admin' ? 'admin' : 'user';
                    ?>
                    <tr>
                        <td class="user-id">#<?php echo $row['id']; ?></td>
                        <td>
                            <div class="user-name">
                                <div class="user-avatar"><?php echo $initials; ?></div>
                                <span><?php echo htmlspecialchars($row['username']); ?></span>
                            </div>
                        </td>
                        <td class="user-email"><?php echo htmlspecialchars($row['email']); ?></td>
                        <td>
                            <span class="role-badge <?php echo $role_class; ?>">
                                <?php echo ucfirst($row['role']); ?>
                            </span>
                        </td>
                        <td>
                            <form method="post" class="role-form">
                                <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                                <select name="role" class="role-select">
                                    <option value="user" <?php echo ($row['role']=='user')?'selected':''; ?>>User</option>
                                    <option value="admin" <?php echo ($row['role']=='admin')?'selected':''; ?>>Admin</option>
                                </select>
                                <button type="submit" name="update_role" class="update-btn">
                                    <i class="fas fa-sync-alt"></i>
                                    <span>Update</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-users-slash"></i>
                </div>
                <h3>No Users Found</h3>
                <p>There are no registered users in the system yet.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Add animation to table rows
        document.addEventListener('DOMContentLoaded', function() {
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    row.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, index * 50);
            });
        });

        // Confirm before updating role (optional enhancement)
        document.querySelectorAll('.role-form').forEach(form => {
            const select = form.querySelector('.role-select');
            const originalValue = select.value;
            
            select.addEventListener('change', function() {
                const newRole = this.value;
                const userId = form.querySelector('[name="user_id"]').value;
                const userName = this.closest('tr').querySelector('.user-name span').textContent;
                
                if (confirm(`Change ${userName}'s role to ${newRole}?`)) {
                    form.submit();
                } else {
                    this.value = originalValue;
                }
            });
        });

        // Add hover effect to stat cards
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(-5px)';
            });
        });
    </script>
</body>
</html>