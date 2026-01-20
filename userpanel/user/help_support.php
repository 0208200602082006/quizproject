<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'] ?? null;
$success = "";
$error = "";

// Fetch user info if logged in
$user_info = [];
if ($user_id) {
    $stmt = $con->prepare("SELECT username, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_info = $result->fetch_assoc() ?? [];
}

/* SUBMIT SUPPORT FORM */
if (isset($_POST['send'])) {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if ($name=="" || $email=="" || $subject=="" || $message=="") {
        $error = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } else {
        $stmt = $con->prepare(
            "INSERT INTO support_tickets (user_id, name, email, subject, message, status, created_at)
             VALUES (?, ?, ?, ?, ?, 'pending', NOW())"
        );
        $stmt->bind_param(
            "issss",
            $user_id,
            $name,
            $email,
            $subject,
            $message
        );
        
        if ($stmt->execute()) {
            $ticket_id = $con->insert_id;
            $success = "Your support ticket #$ticket_id has been submitted successfully. We'll respond within 24 hours.";
        } else {
            $error = "Failed to submit your request. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & Support Center | SkillMastery Pro</title>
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

    .support-wrapper {
        display: flex;
        min-height: 100vh;
    }

    /* Sidebar */
    .support-sidebar {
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

    .support-nav {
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
    .support-content {
        flex: 1;
        padding: 40px;
        overflow-y: auto;
    }

    .support-header {
        margin-bottom: 40px;
    }

    .support-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .support-subtitle {
        color: var(--gray-600);
        font-size: 1.1rem;
    }

    /* Hero Section */
    .support-hero {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin-bottom: 40px;
    }

    .contact-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 35px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
    }

    .card-header {
        margin-bottom: 30px;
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

    textarea.form-input {
        min-height: 140px;
        resize: vertical;
        line-height: 1.5;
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

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: #047857;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .alert-error {
        background: rgba(239, 68, 68, 0.1);
        color: #DC2626;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .alert i {
        font-size: 1.2rem;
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

    .btn-full {
        width: 100%;
    }

    .btn i {
        transition: transform 0.3s ease;
    }

    .btn:hover i {
        transform: translateX(5px);
    }

    /* FAQ Section */
    .faq-section {
        background: white;
        border-radius: var(--radius-lg);
        padding: 35px;
        margin-top: 40px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
    }

    .faq-header {
        margin-bottom: 30px;
    }

    .faq-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .faq-list {
        display: grid;
        gap: 20px;
    }

    .faq-item {
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: var(--transition);
    }

    .faq-item:hover {
        border-color: var(--primary);
        box-shadow: var(--shadow-sm);
    }

    .faq-question {
        padding: 20px;
        background: var(--gray-100);
        font-weight: 600;
        color: var(--dark);
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .faq-question i {
        transition: transform 0.3s ease;
        color: var(--primary);
    }

    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }

    .faq-answer {
        padding: 0 20px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease, padding 0.3s ease;
    }

    .faq-item.active .faq-answer {
        padding: 20px;
        max-height: 500px;
    }

    /* Contact Info */
    .contact-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .contact-method {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 20px;
        background: var(--gray-100);
        border-radius: var(--radius-md);
        transition: var(--transition);
    }

    .contact-method:hover {
        background: var(--gray-200);
        transform: translateY(-5px);
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .contact-details h4 {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 5px;
    }

    .contact-details p {
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    /* Response Time */
    .response-time {
        background: linear-gradient(135deg, #FEF3C7 0%, #FFFBEB 100%);
        border-radius: var(--radius-lg);
        padding: 25px;
        margin-top: 30px;
        border: 1px solid #FCD34D;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .response-icon {
        color: #F59E0B;
        font-size: 2rem;
    }

    .response-content h4 {
        color: #92400E;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .response-content p {
        color: #92400E;
        font-size: 0.95rem;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .support-hero {
            grid-template-columns: 1fr;
        }
        
        .support-sidebar {
            width: 240px;
        }
    }

    @media (max-width: 768px) {
        .support-wrapper {
            flex-direction: column;
        }
        
        .support-sidebar {
            width: 100%;
            height: auto;
            position: static;
            padding: 20px;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
        }
        
        .support-content {
            padding: 30px 20px;
        }
        
        .contact-card {
            padding: 25px 20px;
        }
        
        .faq-section {
            padding: 25px 20px;
        }
        
        .support-nav {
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
        
        .support-title {
            font-size: 1.8rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
        
        .contact-info {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .support-title {
            font-size: 1.5rem;
        }
        
        .card-title {
            font-size: 1.3rem;
        }
        
        .faq-title {
            font-size: 1.3rem;
        }
        
        .form-input {
            padding: 14px 16px;
        }
        
        .response-time {
            flex-direction: column;
            text-align: center;
        }
    }
    </style>
</head>
<body>

<div class="support-wrapper">
    <!-- Sidebar -->
    <div class="support-sidebar">
        <div class="sidebar-header">
            <h2>
                <i class="fas fa-life-ring"></i>
                Support Center
            </h2>
        </div>
        
        <nav class="support-nav">
            <a href="setting.php" class="nav-item">
                <i class="fas fa-user-cog"></i>
                <span>Account Settings</span>
            </a>
            
            <a href="help_support.php" class="nav-item active">
                <i class="fas fa-headset"></i>
                <span>Help & Support</span>
            </a>
            
            <a href="#" class="nav-item">
                <i class="fas fa-shield-alt"></i>
                <span>Privacy & Security</span>
            </a>
            
            <a href="history.php" class="nav-item">
                <i class="fas fa-history"></i>
                <span>Assessment History</span>
            </a>
            
            <a href="profile.php" class="nav-item">
                <i class="fas fa-user-circle"></i>
                <span>My Profile</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="support-content">
        <div class="support-header">
            <h1 class="support-title">Help & Support Center</h1>
            <p class="support-subtitle">Get assistance with your account, assessments, or any technical issues</p>
        </div>

        <!-- Alerts -->
        <div class="alert-container">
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

        <div class="support-hero">
            <!-- Contact Form -->
            <div class="contact-card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-envelope"></i>
                        Contact Support
                    </h2>
                    <p class="card-description">
                        Fill out the form below and our support team will get back to you as soon as possible.
                    </p>
                </div>

                <form method="post">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            Full Name
                        </label>
                        <input type="text" 
                               class="form-input" 
                               name="name" 
                               value="<?= htmlspecialchars($user_info['username'] ?? $_SESSION['username'] ?? '') ?>" 
                               placeholder="Enter your full name"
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
                               value="<?= htmlspecialchars($user_info['email'] ?? $_SESSION['email'] ?? '') ?>" 
                               placeholder="Enter your email address"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag"></i>
                            Subject
                        </label>
                        <input type="text" 
                               class="form-input" 
                               name="subject" 
                               placeholder="Brief description of your issue"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment-dots"></i>
                            Message
                        </label>
                        <textarea 
                            class="form-input" 
                            name="message" 
                            placeholder="Please provide detailed information about your issue or question"
                            required></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="send" class="btn btn-primary btn-full">
                            <i class="fas fa-paper-plane"></i>
                            Send Message
                        </button>
                    </div>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="contact-card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-info-circle"></i>
                        Support Information
                    </h2>
                    <p class="card-description">
                        Find quick answers to common questions or reach out through alternative channels.
                    </p>
                </div>

                <div class="contact-info">
                    <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Email Support</h4>
                            <p>support@skillmastery.pro</p>
                        </div>
                    </div>
                    
                    <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Phone Support</h4>
                            <p>+1 (555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Support Hours</h4>
                            <p>Mon-Fri: 9AM-6PM EST</p>
                        </div>
                    </div>
                    
                    <div class="contact-method">
                        <div class="contact-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Knowledge Base</h4>
                            <p>Browse help articles</p>
                        </div>
                    </div>
                </div>

                <div class="response-time">
                    <div class="response-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div class="response-content">
                        <h4>Quick Response Time</h4>
                        <p>Average response time: <strong>2-4 hours</strong> during business hours</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="faq-section">
            <div class="faq-header">
                <h2 class="faq-title">
                    <i class="fas fa-question-circle"></i>
                    Frequently Asked Questions
                </h2>
            </div>

            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How do I reset my password?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Go to the login page and click "Forgot Password". Enter your email address, and we'll send you a password reset link. You can also reset your password from your account settings if you're already logged in.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Why can't I start a quiz?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Make sure you have a stable internet connection and that your browser is up to date. Clear your browser cache and cookies, then try again. If the issue persists, it might be a temporary server issue - please try again in a few minutes.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How do I view my assessment history?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Navigate to your dashboard and click on "Assessment History" in the sidebar. You can filter your results by date, course, or difficulty level. All your completed assessments with scores and analytics are stored there.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Can I delete my account?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, you can delete your account from the Account Settings page. Go to Settings → Delete Account. Please note that this action is permanent and cannot be undone. All your data will be permanently removed from our system.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How are my quiz scores calculated?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Your score is calculated based on the number of correct answers divided by the total questions, expressed as a percentage. Difficulty level and time taken may also factor into certain assessment types. Detailed scoring breakdowns are available in your assessment history.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// FAQ Toggle Functionality
function toggleFaq(element) {
    const faqItem = element.parentElement;
    faqItem.classList.toggle('active');
    
    // Close other open FAQs
    const allFaqs = document.querySelectorAll('.faq-item');
    allFaqs.forEach(item => {
        if (item !== faqItem && item.classList.contains('active')) {
            item.classList.remove('active');
        }
    });
}

// Form Character Counter
document.addEventListener('DOMContentLoaded', function() {
    const messageTextarea = document.querySelector('textarea[name="message"]');
    const charCounter = document.createElement('div');
    charCounter.className = 'char-counter';
    charCounter.style.fontSize = '0.75rem';
    charCounter.style.color = 'var(--gray-500)';
    charCounter.style.marginTop = '5px';
    charCounter.style.textAlign = 'right';
    charCounter.textContent = '0/2000 characters';
    
    messageTextarea.parentElement.appendChild(charCounter);
    
    messageTextarea.addEventListener('input', function() {
        const length = this.value.length;
        charCounter.textContent = `${length}/2000 characters`;
        
        if (length > 1900) {
            charCounter.style.color = 'var(--danger)';
        } else if (length > 1500) {
            charCounter.style.color = 'var(--warning)';
        } else {
            charCounter.style.color = 'var(--gray-500)';
        }
    });
    
    // Initialize character count
    messageTextarea.dispatchEvent(new Event('input'));
    
    // Form submission prevention
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
                
                // Re-enable after 5 seconds in case of error
                setTimeout(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
                }, 5000);
            }
        });
    });
    
    // Auto-focus first empty required field
    const requiredFields = document.querySelectorAll('input[required], textarea[required]');
    for (let field of requiredFields) {
        if (!field.value.trim()) {
            field.focus();
            break;
        }
    }
});
</script>

</body>
</html>