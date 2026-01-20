<?php
session_start();
include("../../config/db.php");

/* LOGIN CHECK */
if (!isset($_SESSION['id'])) {
    die("User not logged in");
}

$user_id = $_SESSION['id'];
$msg = "";
$error = "";

/* FETCH USER DATA */
$res = mysqli_query($con, "SELECT username, email FROM users WHERE id='$user_id'");
if (mysqli_num_rows($res) == 0) {
    die("User data not found");
}
$user = mysqli_fetch_assoc($res);

/* UPDATE PROFILE */
if (isset($_POST['update_profile'])) {
    $username = mysqli_real_escape_string($con, trim($_POST['username']));
    $email    = mysqli_real_escape_string($con, trim($_POST['email']));

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $update = mysqli_query($con, "UPDATE users SET username='$username', email='$email' WHERE id='$user_id'");

        if ($update) {
            $msg = "Profile updated successfully";
            $user['username'] = $username;
            $user['email'] = $email;
        } else {
            $error = "Failed to update profile";
        }
    } else {
        $error = "Invalid email format";
    }
}

/* CHANGE PASSWORD USING ARGON2 */
if (isset($_POST['change_password'])) {
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($new !== $confirm) {
        $error = "New password and confirm password do not match";
    } elseif (strlen($new) < 6) {
        $error = "Password must be at least 6 characters long";
    } else {
        // Hash the password using Argon2id
        $new_hash = password_hash($new, PASSWORD_ARGON2ID);

        $update = mysqli_query($con, "UPDATE users SET password='$new_hash' WHERE id='$user_id'");
        if ($update) {
            $msg = "Password changed successfully";
        } else {
            $error = "Failed to update password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Management | SkillMastery Pro</title>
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
        --gray-300: #D1D5DB;
        --gray-600: #4B5563;
        --gray-700: #374151;
        --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gradient-card: linear-gradient(135deg, #FFFFFF 0%, #F8FAFC 100%);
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
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .profile-wrapper {
        max-width: 1000px;
        width: 100%;
    }

    /* Header */
    .profile-header {
        background: white;
        border-radius: var(--radius-xl);
        padding: 40px;
        margin-bottom: 30px;
        box-shadow: var(--shadow-xl);
        border: 1px solid var(--gray-200);
        position: relative;
        overflow: hidden;
    }

    .profile-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .header-content {
        display: flex;
        align-items: center;
        gap: 30px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(79, 70, 229, 0.3);
        flex-shrink: 0;
    }

    .profile-info h1 {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .profile-role {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(79, 70, 229, 0.1);
        color: var(--primary);
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
        border: 1px solid rgba(79, 70, 229, 0.2);
    }

    .profile-meta {
        display: flex;
        gap: 40px;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .meta-icon {
        width: 50px;
        height: 50px;
        background: var(--gray-100);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 1.2rem;
    }

    .meta-content h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
    }

    .meta-content p {
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    /* Messages */
    .message-container {
        margin-bottom: 30px;
    }

    .success-message {
        background: rgba(16, 185, 129, 0.1);
        color: #047857;
        padding: 16px 24px;
        border-radius: var(--radius-md);
        border: 1px solid rgba(16, 185, 129, 0.2);
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
        animation: slideIn 0.3s ease;
    }

    .error-message {
        background: rgba(239, 68, 68, 0.1);
        color: #DC2626;
        padding: 16px 24px;
        border-radius: var(--radius-md);
        border: 1px solid rgba(239, 68, 68, 0.2);
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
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

    /* Profile Content */
    .profile-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
        gap: 30px;
    }

    .profile-section {
        background: white;
        border-radius: var(--radius-lg);
        padding: 35px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        transition: var(--transition);
    }

    .profile-section:hover {
        box-shadow: var(--shadow-xl);
        border-color: var(--gray-300);
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--gray-100);
    }

    .section-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
    }

    .section-subtitle {
        font-size: 0.875rem;
        color: var(--gray-600);
        margin-top: 5px;
    }

    /* Info Cards */
    .info-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .info-card {
        background: var(--gray-100);
        padding: 25px;
        border-radius: var(--radius-md);
        transition: var(--transition);
    }

    .info-card:hover {
        background: var(--gray-200);
        transform: translateY(-5px);
    }

    .info-label {
        font-size: 0.875rem;
        color: var(--gray-600);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-value {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--dark);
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
        padding: 14px 18px;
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
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-500);
        font-size: 1.1rem;
    }

    .input-with-icon .form-input {
        padding-left: 50px;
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
        padding: 14px 28px;
        border-radius: var(--radius-md);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: 2px solid;
        font-size: 0.95rem;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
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

    .btn i {
        transition: transform 0.3s ease;
    }

    .btn:hover i {
        transform: translateX(5px);
    }

    /* Profile Actions */
    .profile-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 40px;
    }

    .action-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 25px;
        flex: 1;
        min-width: 200px;
        text-align: center;
        transition: var(--transition);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--gray-200);
    }

    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary);
    }

    .action-icon {
        width: 60px;
        height: 60px;
        background: rgba(79, 70, 229, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: var(--primary);
        font-size: 1.5rem;
    }

    .action-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .action-description {
        font-size: 0.875rem;
        color: var(--gray-600);
        margin-bottom: 20px;
    }

    /* Footer */
    .profile-footer {
        text-align: center;
        margin-top: 50px;
        padding-top: 30px;
        border-top: 1px solid var(--gray-200);
        color: var(--gray-600);
        font-size: 0.875rem;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .profile-content {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        body {
            padding: 15px;
        }
        
        .profile-header {
            padding: 30px 20px;
        }
        
        .header-content {
            flex-direction: column;
            text-align: center;
        }
        
        .profile-meta {
            justify-content: center;
        }
        
        .profile-section {
            padding: 25px 20px;
        }
        
        .section-header {
            flex-direction: column;
            text-align: center;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }
        
        .profile-actions {
            flex-direction: column;
        }
        
        .info-cards {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .profile-avatar {
            width: 100px;
            height: 100px;
            font-size: 2.5rem;
        }
        
        .profile-info h1 {
            font-size: 1.8rem;
        }
        
        .meta-content h3 {
            font-size: 1.2rem;
        }
        
        .section-title {
            font-size: 1.3rem;
        }
    }
    </style>
</head>
<body>

<div class="profile-wrapper">
    <!-- Header -->
    <div class="profile-header">
        <div class="header-content">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
            </div>
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($user['username']); ?></h1>
                <span class="profile-role">
                    <i class="fas fa-user-graduate"></i>
                    Learning Platform Member
                </span>
            </div>
        </div>
        
        <div class="profile-meta">
            <div class="meta-item">
                <div class="meta-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="meta-content">
                    <h3>Email Address</h3>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
            </div>
            
            <div class="meta-item">
                <div class="meta-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="meta-content">
                    <h3>Account Status</h3>
                    <p>Active & Verified</p>
                </div>
            </div>
            
            <div class="meta-item">
                <div class="meta-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="meta-content">
                    <h3>User ID</h3>
                    <p>#<?php echo $user_id; ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages -->
    <div class="message-container">
        <?php if($msg): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $msg; ?></span>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Profile Content -->
    <div class="profile-content">
        <!-- Profile Information Section -->
        <div class="profile-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div>
                    <h2 class="section-title">Personal Information</h2>
                    <p class="section-subtitle">Update your account details and preferences</p>
                </div>
            </div>

            <div class="info-cards">
                <div class="info-card">
                    <div class="info-label">
                        <i class="fas fa-user"></i>
                        Username
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($user['username']); ?></div>
                </div>
                
                <div class="info-card">
                    <div class="info-label">
                        <i class="fas fa-envelope"></i>
                        Email Address
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                </div>
                
                <div class="info-card">
                    <div class="info-label">
                        <i class="fas fa-key"></i>
                        Password
                    </div>
                    <div class="info-value">••••••••</div>
                </div>
                
                <div class="info-card">
                    <div class="info-label">
                        <i class="fas fa-id-badge"></i>
                        User ID
                    </div>
                    <div class="info-value">#<?php echo $user_id; ?></div>
                </div>
            </div>

            <form method="post">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user-edit"></i>
                        Edit Username
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" 
                               class="form-input" 
                               name="username" 
                               value="<?php echo htmlspecialchars($user['username']); ?>" 
                               required 
                               placeholder="Enter your new username">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope-open"></i>
                        Edit Email Address
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-at"></i>
                        <input type="email" 
                               class="form-input" 
                               name="email" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" 
                               required 
                               placeholder="Enter your new email address">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update_profile" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Update Profile
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm()">
                        <i class="fas fa-redo"></i>
                        Reset Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Password Management Section -->
        <div class="profile-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <div>
                    <h2 class="section-title">Password Management</h2>
                    <p class="section-subtitle">Update your password to keep your account secure</p>
                </div>
            </div>

            <div class="password-requirements">
                <h3 class="requirements-title">
                    <i class="fas fa-shield-alt"></i>
                    Password Requirements
                </h3>
                <ul class="requirements-list" id="passwordRequirements">
                    <li id="reqLength"><i class="fas fa-circle"></i> Minimum 8 characters</li>
                    <li id="reqUppercase"><i class="fas fa-circle"></i> At least one uppercase letter</li>
                    <li id="reqLowercase"><i class="fas fa-circle"></i> At least one lowercase letter</li>
                    <li id="reqNumber"><i class="fas fa-circle"></i> At least one number</li>
                </ul>
            </div>

            <form method="post" id="passwordForm">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-key"></i>
                        New Password
                    </label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" 
                               class="form-input" 
                               name="new_password" 
                               id="newPassword"
                               required 
                               placeholder="Enter your new password"
                               onkeyup="validatePassword()">
                    </div>
                    <div class="password-strength" id="passwordStrength" style="margin-top: 10px;">
                        <div style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 5px;">Password Strength:</div>
                        <div style="display: flex; gap: 5px; height: 8px;">
                            <div id="strength1" style="flex: 1; background: var(--gray-200); border-radius: 4px;"></div>
                            <div id="strength2" style="flex: 1; background: var(--gray-200); border-radius: 4px;"></div>
                            <div id="strength3" style="flex: 1; background: var(--gray-200); border-radius: 4px;"></div>
                            <div id="strength4" style="flex: 1; background: var(--gray-200); border-radius: 4px;"></div>
                        </div>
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
                               name="confirm_password" 
                               id="confirmPassword"
                               required 
                               placeholder="Confirm your new password"
                               onkeyup="checkPasswordMatch()">
                    </div>
                    <div id="passwordMatch" style="margin-top: 10px; font-size: 0.875rem; display: none;"></div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="change_password" class="btn btn-primary">
                        <i class="fas fa-key"></i>
                        Update Password
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="resetPasswordForm()">
                        <i class="fas fa-times"></i>
                        Clear
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Additional Actions -->
    <div class="profile-actions">
        <div class="action-card">
            <div class="action-icon">
                <i class="fas fa-history"></i>
            </div>
            <h3 class="action-title">Assessment History</h3>
            <p class="action-description">View your past assessments and track progress</p>
            <a href="history.php" class="btn btn-secondary" style="width: 100%;">
                <i class="fas fa-chart-bar"></i>
                View History
            </a>
        </div>
        
        <div class="action-card">
            <div class="action-icon">
                <i class="fas fa-cogs"></i>
            </div>
            <h3 class="action-title">Account Settings</h3>
            <p class="action-description">Manage notification and privacy settings</p>
            <button class="btn btn-secondary" style="width: 100%;" onclick="alert('Settings feature coming soon!')">
                <i class="fas fa-sliders-h"></i>
                Open Settings
            </button>
        </div>
        
        <div class="action-card">
            <div class="action-icon">
                <i class="fas fa-home"></i>
            </div>
            <h3 class="action-title">Back to Home</h3>
            <p class="action-description">Return to the main dashboard</p>
            <a href="../../index.php" class="btn btn-secondary" style="width: 100%;">
                <i class="fas fa-home"></i>
                Go Home
            </a>
        </div>
    </div>

    <!-- Footer -->
    <div class="profile-footer">
        <p>SkillMastery Pro Account Management &copy; <?php echo date('Y'); ?></p>
        <p style="margin-top: 8px; font-size: 0.75rem; opacity: 0.7;">
            Profile last updated: <?php echo date('F j, Y \a\t g:i A'); ?>
        </p>
    </div>
</div>

<script>
function resetForm() {
    if (confirm('Are you sure you want to reset all changes?')) {
        document.querySelector('input[name="username"]').value = '<?php echo htmlspecialchars($user['username']); ?>';
        document.querySelector('input[name="email"]').value = '<?php echo htmlspecialchars($user['email']); ?>';
    }
}

function resetPasswordForm() {
    if (confirm('Clear password fields?')) {
        document.getElementById('newPassword').value = '';
        document.getElementById('confirmPassword').value = '';
        resetPasswordValidation();
    }
}

function resetPasswordValidation() {
    const requirements = ['reqLength', 'reqUppercase', 'reqLowercase', 'reqNumber'];
    requirements.forEach(req => {
        const element = document.getElementById(req);
        element.innerHTML = '<i class="fas fa-circle"></i> ' + element.textContent.replace('✓', '').replace('✗', '');
        element.className = '';
    });
    
    for (let i = 1; i <= 4; i++) {
        document.getElementById(`strength${i}`).style.background = 'var(--gray-200)';
    }
    
    document.getElementById('passwordMatch').style.display = 'none';
}

function validatePassword() {
    const password = document.getElementById('newPassword').value;
    const strengthBars = [
        document.getElementById('strength1'),
        document.getElementById('strength2'),
        document.getElementById('strength3'),
        document.getElementById('strength4')
    ];
    
    // Reset requirements
    resetPasswordValidation();
    
    // Check requirements
    const hasLength = password.length >= 8;
    const hasUppercase = /[A-Z]/.test(password);
    const hasLowercase = /[a-z]/.test(password);
    const hasNumber = /\d/.test(password);
    
    // Update requirement indicators
    updateRequirement('reqLength', hasLength, 'Minimum 8 characters');
    updateRequirement('reqUppercase', hasUppercase, 'At least one uppercase letter');
    updateRequirement('reqLowercase', hasLowercase, 'At least one lowercase letter');
    updateRequirement('reqNumber', hasNumber, 'At least one number');
    
    // Calculate password strength
    let strength = 0;
    if (hasLength) strength++;
    if (hasUppercase) strength++;
    if (hasLowercase) strength++;
    if (hasNumber) strength++;
    
    // Update strength bars
    strengthBars.forEach((bar, index) => {
        if (index < strength) {
            let color;
            if (strength === 1) color = '#EF4444';
            else if (strength === 2) color = '#F59E0B';
            else if (strength === 3) color = '#3B82F6';
            else color = '#10B981';
            bar.style.background = color;
        } else {
            bar.style.background = 'var(--gray-200)';
        }
    });
}

function updateRequirement(elementId, isValid, text) {
    const element = document.getElementById(elementId);
    if (isValid) {
        element.innerHTML = '<i class="fas fa-check-circle"></i> ✓ ' + text;
        element.className = 'valid';
    } else {
        element.innerHTML = '<i class="fas fa-times-circle"></i> ✗ ' + text;
        element.className = '';
    }
}

function checkPasswordMatch() {
    const password = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const matchElement = document.getElementById('passwordMatch');
    
    if (confirmPassword.length === 0) {
        matchElement.style.display = 'none';
        return;
    }
    
    matchElement.style.display = 'block';
    
    if (password === confirmPassword) {
        matchElement.innerHTML = '<span style="color: #10B981;"><i class="fas fa-check-circle"></i> Passwords match</span>';
    } else {
        matchElement.innerHTML = '<span style="color: #EF4444;"><i class="fas fa-times-circle"></i> Passwords do not match</span>';
    }
}

// Initialize password validation on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add eye icons for password visibility toggle
    addPasswordToggle('newPassword');
    addPasswordToggle('confirmPassword');
});

function addPasswordToggle(inputId) {
    const input = document.getElementById(inputId);
    const container = input.parentElement;
    
    const toggleIcon = document.createElement('i');
    toggleIcon.className = 'fas fa-eye';
    toggleIcon.style.position = 'absolute';
    toggleIcon.style.right = '18px';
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
    
    container.style.position = 'relative';
    container.appendChild(toggleIcon);
    input.style.paddingRight = '45px';
}
</script>

</body>
</html>