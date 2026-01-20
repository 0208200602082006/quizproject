<?php
session_start();
include("../config/db.php");

$error = "";
$success = "";

/* USER OPTIONAL */
$user_id = $_SESSION['id'] ?? null;
$user = null;

/* FETCH USER ONLY IF LOGGED IN */
if ($user_id) {
    $stmt = $con->prepare("SELECT username,email,password FROM users WHERE id=?");
    $stmt->bind_param("i",$user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
}

/* UPDATE PROFILE */
if(isset($_POST['update_profile']) && $user_id){
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);

    if($username=="" || $email==""){
        $error="All fields are required";
    } else {
        $q = $con->prepare("UPDATE users SET username=?,email=? WHERE id=?");
        $q->bind_param("ssi",$username,$email,$user_id);
        $q->execute();
        $success="Profile updated successfully";
    }
}

/* CHANGE PASSWORD */
if(isset($_POST['change_password']) && $user_id){
    if(!password_verify($_POST['current'],$user['password'])){
        $error="Incorrect current password";
    } elseif($_POST['new']!=$_POST['confirm']){
        $error="New passwords do not match";
    } elseif(strlen($_POST['new']) < 6) {
        $error="Password must be at least 6 characters long";
    } else {
        $hash=password_hash($_POST['new'],PASSWORD_ARGON2ID);
        $q=$con->prepare("UPDATE users SET password=? WHERE id=?");
        $q->bind_param("si",$hash,$user_id);
        $q->execute();
        $success="Password changed successfully";
    }
}

/* LOGOUT */
if(isset($_POST['logout']) && $user_id){
    session_destroy();
    header("Location: logout.php");
    exit;
}

/* DELETE ACCOUNT */
if(isset($_POST['delete']) && $user_id){
    $q=$con->prepare("DELETE FROM users WHERE id=?");
    $q->bind_param("i",$user_id);
    $q->execute();
    session_destroy();
    header("Location: register.php");
    exit;
}

$tab = $_GET['tab'] ?? 'account';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | SkillMastery Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
    :root {
        --primary: #4F46E5;
        --primary-dark: #4338CA;
        --secondary: #10B981;
        --danger: #EF4444;
        --warning: #F59E0B;
        --dark: #111827;
        --light: #F9FAFB;
        --gray-100: #F3F4F6;
        --gray-200: #E5E7EB;
        --gray-300: #D1D5DB;
        --gray-600: #4B5563;
        --gray-700: #374151;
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
    }

    .settings-wrapper {
        display: flex;
        min-height: 100vh;
    }

    /* Sidebar */
    .settings-sidebar {
        width: 280px;
        background: white;
        padding: 30px 0;
        border-right: 1px solid var(--gray-200);
        box-shadow: var(--shadow-md);
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
    }

    .sidebar-header {
        padding: 0 30px 30px;
        border-bottom: 1px solid var(--gray-200);
        margin-bottom: 30px;
    }

    .sidebar-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sidebar-header h2 i {
        color: var(--primary);
    }

    .settings-nav {
        padding: 0 20px;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 16px 20px;
        text-decoration: none;
        color: var(--gray-600);
        border-radius: var(--radius-md);
        transition: var(--transition);
        margin-bottom: 8px;
        font-weight: 500;
    }

    .nav-item:hover {
        background: var(--gray-100);
        color: var(--primary);
        transform: translateX(5px);
    }

    .nav-item.active {
        background: var(--primary);
        color: white;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }

    .nav-item.active i {
        color: white;
    }

    .nav-item i {
        width: 24px;
        text-align: center;
        font-size: 1.1rem;
        color: var(--gray-500);
    }

    .nav-item.active:hover {
        background: var(--primary-dark);
    }

    /* Main Content */
    .settings-content {
        flex: 1;
        padding: 40px;
        overflow-y: auto;
    }

    .settings-header {
        margin-bottom: 40px;
    }

    .settings-title {
        font-size: 2rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .settings-subtitle {
        color: var(--gray-600);
        font-size: 1rem;
    }

    /* Alerts */
    .alert-container {
        margin-bottom: 30px;
    }

    .alert {
        padding: 18px 24px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-error {
        background: rgba(239, 68, 68, 0.1);
        color: #DC2626;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: #047857;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .alert-warning {
        background: rgba(245, 158, 11, 0.1);
        color: #92400E;
        border: 1px solid rgba(245, 158, 11, 0.2);
    }

    .alert i {
        font-size: 1.2rem;
    }

    /* Settings Cards */
    .settings-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 40px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        max-width: 600px;
        margin: 0 auto;
    }

    .card-header {
        margin-bottom: 35px;
    }

    .card-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 10px;
    }

    .card-description {
        color: var(--gray-600);
        font-size: 0.95rem;
        line-height: 1.5;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-input {
        width: 100%;
        padding: 16px 20px;
        border: 2px solid var(--gray-200);
        border-radius: var(--radius-md);
        font-size: 1rem;
        font-family: 'Inter', sans-serif;
        color: var(--dark);
        transition: var(--transition);
        background: white;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .form-input::placeholder {
        color: var(--gray-400);
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-500);
        font-size: 1.1rem;
    }

    .input-with-icon .form-input {
        padding-left: 50px;
    }

    /* Button Styles */
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 16px 32px;
        border-radius: var(--radius-md);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: 2px solid;
        font-size: 0.95rem;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        justify-content: center;
        min-width: 160px;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
    }

    .btn-secondary {
        background: white;
        color: var(--gray-700);
        border-color: var(--gray-300);
    }

    .btn-secondary:hover {
        background: var(--gray-100);
        border-color: var(--gray-400);
        transform: translateY(-2px);
    }

    .btn-danger {
        background: var(--danger);
        color: white;
        border-color: var(--danger);
    }

    .btn-danger:hover {
        background: #DC2626;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
    }

    .btn-warning {
        background: var(--warning);
        color: white;
        border-color: var(--warning);
    }

    .btn-warning:hover {
        background: #D97706;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
    }

    .btn i {
        transition: transform 0.3s ease;
    }

    .btn:hover i {
        transform: translateX(5px);
    }

    .btn-full {
        width: 100%;
    }

    /* Password Requirements */
    .password-requirements {
        background: var(--gray-100);
        padding: 20px;
        border-radius: var(--radius-md);
        margin-bottom: 25px;
    }

    .requirements-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .requirements-list {
        list-style: none;
        padding: 0;
    }

    .requirements-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        font-size: 0.85rem;
        color: var(--gray-600);
    }

    .requirements-list li i {
        font-size: 0.8rem;
    }

    .requirements-list li.valid {
        color: var(--secondary);
    }

    .requirements-list li.valid i {
        color: var(--secondary);
    }

    /* Danger Zone */
    .danger-zone {
        background: rgba(239, 68, 68, 0.05);
        border: 2px solid rgba(239, 68, 68, 0.1);
        border-radius: var(--radius-lg);
        padding: 30px;
        margin-top: 40px;
    }

    .danger-zone-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .danger-zone-header i {
        color: var(--danger);
        font-size: 1.5rem;
    }

    .danger-zone-header h3 {
        color: var(--danger);
        font-weight: 700;
    }

    .danger-zone-description {
        color: var(--gray-600);
        margin-bottom: 25px;
        line-height: 1.5;
    }

    /* User Info */
    .user-info {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        padding-bottom: 30px;
        border-bottom: 1px solid var(--gray-200);
    }

    .user-avatar {
        width: 80px;
        height: 80px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
        font-weight: 700;
        box-shadow: 0 8px 25px rgba(79, 70, 229, 0.2);
    }

    .user-details h3 {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 5px;
    }

    .user-details p {
        color: var(--gray-600);
        font-size: 0.95rem;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .settings-sidebar {
            width: 240px;
        }
    }

    @media (max-width: 768px) {
        .settings-wrapper {
            flex-direction: column;
        }
        
        .settings-sidebar {
            width: 100%;
            height: auto;
            position: static;
            padding: 20px;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
        }
        
        .settings-content {
            padding: 30px 20px;
        }
        
        .settings-card {
            padding: 30px 25px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
        
        .settings-nav {
            display: flex;
            overflow-x: auto;
            padding: 10px 0;
        }
        
        .nav-item {
            white-space: nowrap;
            flex-shrink: 0;
            margin-bottom: 0;
            margin-right: 10px;
        }
        
        .nav-item:hover {
            transform: translateY(-2px);
        }
    }

    @media (max-width: 480px) {
        .settings-card {
            padding: 25px 20px;
        }
        
        .card-title {
            font-size: 1.3rem;
        }
        
        .settings-title {
            font-size: 1.5rem;
        }
        
        .user-info {
            flex-direction: column;
            text-align: center;
        }
        
        .form-input {
            padding: 14px 16px;
        }
    }

    /* Disabled State */
    .disabled {
        opacity: 0.6;
        pointer-events: none;
    }

    .disabled .form-input {
        background: var(--gray-100);
    }

    .disabled .btn {
        background: var(--gray-300);
        border-color: var(--gray-300);
        color: var(--gray-500);
    }
    </style>
</head>
<body>

<div class="settings-wrapper">
    <!-- Sidebar -->
    <div class="settings-sidebar">
        <div class="sidebar-header">
            <h2>
                <i class="fas fa-cog"></i>
                Settings
            </h2>
        </div>
        
        <nav class="settings-nav">
            <a href="?tab=account" class="nav-item <?= $tab == 'account' ? 'active' : '' ?>">
                <i class="fas fa-user-circle"></i>
                <span>You & Account</span>
            </a>
            
            <a href="?tab=password" class="nav-item <?= $tab == 'password' ? 'active' : '' ?>">
                <i class="fas fa-lock"></i>
                <span>Password & Security</span>
            </a>
            
            <a href="?tab=logout" class="nav-item <?= $tab == 'logout' ? 'active' : '' ?>">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
            
            <a href="?tab=delete" class="nav-item <?= $tab == 'delete' ? 'active' : '' ?>">
                <i class="fas fa-trash-alt"></i>
                <span>Delete Account</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="settings-content">
        <div class="settings-header">
            <h1 class="settings-title">
                <?= $tab == 'account' ? 'Account Settings' : 
                   ($tab == 'password' ? 'Password & Security' : 
                   ($tab == 'logout' ? 'Logout Settings' : 'Account Deletion')) ?>
            </h1>
            <p class="settings-subtitle">
                <?= $tab == 'account' ? 'Manage your account information and preferences' : 
                   ($tab == 'password' ? 'Update your password and security settings' : 
                   ($tab == 'logout' ? 'Manage your session and logout settings' : 'Permanently delete your account')) ?>
            </p>
        </div>

        <!-- Alerts -->
        <div class="alert-container">
            <?php if(!$user_id): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>You are not logged in. Please login to manage your settings.</span>
                </div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo $success; ?></span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Settings Card -->
        <div class="settings-card">
            <?php if($tab == 'account'): ?>
                <!-- Account Settings -->
                <?php if($user_id): ?>
                    <div class="user-info">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                        </div>
                        <div class="user-details">
                            <h3><?php echo htmlspecialchars($user['username']); ?></h3>
                            <p><?php echo htmlspecialchars($user['email']); ?></p>
                            <p style="font-size: 0.85rem; color: var(--gray-500); margin-top: 5px;">User ID: #<?php echo $user_id; ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form method="post" class="<?= !$user_id ? 'disabled' : '' ?>">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-user-edit"></i>
                            Edit Account Information
                        </h2>
                        <p class="card-description">
                            Update your username and email address. These details are used for authentication and communication.
                        </p>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            Username
                        </label>
                        <input type="text" 
                               class="form-input" 
                               name="username" 
                               value="<?= htmlspecialchars($user['username'] ?? '') ?>" 
                               placeholder="Enter your username"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            Email Address
                        </label>
                        <input type="email" 
                               class="form-input" 
                               name="email" 
                               value="<?= htmlspecialchars($user['email'] ?? '') ?>" 
                               placeholder="Enter your email address"
                               required>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="update_profile" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Save Changes
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-redo"></i>
                            Reset
                        </button>
                    </div>
                </form>
                
            <?php elseif($tab == 'password'): ?>
                <!-- Password Settings -->
                <form method="post" class="<?= !$user_id ? 'disabled' : '' ?>">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-shield-alt"></i>
                            Change Password
                        </h2>
                        <p class="card-description">
                            Update your password to enhance account security. Make sure to choose a strong, unique password.
                        </p>
                    </div>
                    
                    <div class="password-requirements">
                        <h3 class="requirements-title">
                            <i class="fas fa-info-circle"></i>
                            Password Requirements
                        </h3>
                        <ul class="requirements-list">
                            <li><i class="fas fa-check-circle"></i> Minimum 6 characters</li>
                            <li><i class="fas fa-check-circle"></i> Include letters and numbers</li>
                            <li><i class="fas fa-check-circle"></i> Avoid common passwords</li>
                        </ul>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-key"></i>
                            Current Password
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" 
                                   class="form-input" 
                                   name="current" 
                                   placeholder="Enter your current password"
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-key"></i>
                            New Password
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" 
                                   class="form-input" 
                                   name="new" 
                                   placeholder="Enter your new password"
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-key"></i>
                            Confirm New Password
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" 
                                   class="form-input" 
                                   name="confirm" 
                                   placeholder="Confirm your new password"
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="change_password" class="btn btn-primary">
                            <i class="fas fa-sync-alt"></i>
                            Update Password
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-times"></i>
                            Clear Fields
                        </button>
                    </div>
                </form>
                
            <?php elseif($tab == 'logout'): ?>
                <!-- Logout Settings -->
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-sign-out-alt"></i>
                        Session Management
                    </h2>
                    <p class="card-description">
                        Manage your active sessions and logout from all devices. This will terminate your current session.
                    </p>
                </div>
                
                <?php if($user_id): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i>
                        <span>You are currently logged in as <strong><?php echo htmlspecialchars($user['username']); ?></strong>. Logging out will end your session.</span>
                    </div>
                    
                    <form method="post">
                        <div class="form-actions">
                            <button type="submit" name="logout" class="btn btn-warning btn-full">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout from All Devices
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-user-slash"></i>
                        <span>You are not currently logged in. Please login first to access logout options.</span>
                    </div>
                <?php endif; ?>
                
            <?php elseif($tab == 'delete'): ?>
                <!-- Delete Account -->
                <div class="danger-zone">
                    <div class="danger-zone-header">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Danger Zone</h3>
                    </div>
                    
                    <p class="danger-zone-description">
                        <strong>Warning:</strong> This action is permanent and cannot be undone. 
                        All your data, including assessment history, profile information, and account details will be permanently deleted.
                    </p>
                    
                    <?php if($user_id): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-radiation"></i>
                            <span>You are about to delete your account. This action cannot be reversed.</span>
                        </div>
                        
                        <form method="post" id="deleteForm">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user-check"></i>
                                    Confirm Account Deletion
                                </label>
                                <input type="text" 
                                       class="form-input" 
                                       placeholder="Type 'DELETE' to confirm"
                                       id="deleteConfirmation"
                                       required>
                                <small style="color: var(--gray-600); margin-top: 8px; display: block;">
                                    To confirm, type DELETE in the field above.
                                </small>
                            </div>
                            
                            <div class="form-actions">
                                <button type="button" 
                                        class="btn btn-danger btn-full" 
                                        onclick="confirmDeletion()"
                                        id="deleteBtn">
                                    <i class="fas fa-trash-alt"></i>
                                    Permanently Delete Account
                                </button>
                            </div>
                        </form>
                        
                        <script>
                        function confirmDeletion() {
                            const confirmation = document.getElementById('deleteConfirmation').value;
                            if (confirmation.toUpperCase() === 'DELETE') {
                                if (confirm('⚠️ FINAL WARNING: This will permanently delete your account and all associated data. This action cannot be undone.\n\nAre you absolutely sure?')) {
                                    document.getElementById('deleteForm').submit();
                                }
                            } else {
                                alert('Please type DELETE exactly as shown to confirm account deletion.');
                                document.getElementById('deleteConfirmation').focus();
                            }
                        }
                        </script>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-user-slash"></i>
                            <span>You must be logged in to delete your account.</span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Add password visibility toggle
document.addEventListener('DOMContentLoaded', function() {
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    
    passwordInputs.forEach(input => {
        const container = input.parentElement;
        const toggleIcon = document.createElement('i');
        toggleIcon.className = 'fas fa-eye';
        toggleIcon.style.position = 'absolute';
        toggleIcon.style.right = '20px';
        toggleIcon.style.top = '50%';
        toggleIcon.style.transform = 'translateY(-50%)';
        toggleIcon.style.color = 'var(--gray-500)';
        toggleIcon.style.cursor = 'pointer';
        toggleIcon.style.zIndex = '2';
        
        toggleIcon.addEventListener('click', function() {
            if (input.type === 'password') {
                input.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        });
        
        if (container.classList.contains('input-with-icon')) {
            container.style.position = 'relative';
            container.appendChild(toggleIcon);
            input.style.paddingRight = '45px';
        }
    });
});

// Disable double submission
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            }
        });
    });
});
</script>

</body>
</html>