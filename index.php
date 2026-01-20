<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillMastery Pro | Learning & Skill Development Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
    :root {
        --primary: #4F46E5;
        --primary-dark: #4338CA;
        --secondary: #10B981;
        --secondary-dark: #047857;
        --accent: #F59E0B;
        --accent-dark: #D97706;
        --dark: #111827;
        --light: #F9FAFB;
        --gray-100: #F3F4F6;
        --gray-200: #E5E7EB;
        --gray-300: #D1D5DB;
        --gray-600: #4B5563;
        --gray-700: #374151;
        --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gradient-secondary: linear-gradient(135deg, #10B981 0%, #047857 100%);
        --gradient-accent: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        --gradient-dark: linear-gradient(135deg, #111827 0%, #1F2937 100%);
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
        --shadow-lg: 0 10px 25px -5px rgba(0,0,0,0.15);
        --shadow-xl: 0 20px 40px -10px rgba(0,0,0,0.25);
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
        overflow-x: hidden;
    }

    /* Hero Section */
    .hero-section {
        position: relative;
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 20px;
        background: var(--gradient-primary);
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="%23ffffff"/><path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35,6.36,119.13-6.25,33.79-11.1,71.35-28.93,111.9-44,37.8-13.74,76.6-27.14,117.9-38.29,48.76-13.19,99.6-22.48,151.5-26.54,49.59-3.91,99.6-.38,149.2,5.75,48.93,6,97.84,16.32,146.8,26.83,42.51,9,85.67,17.41,128.1,24.81,44.85,7.77,90.58,14.89,136.1,20.61,44.23,5.61,88.65,10.41,133,13.91,43.54,3.45,87.41,5.41,131.2,6.75,53.74,1.64,107.51,1.64,161.26.34,54-1.31,108-4.18,162-7.96,53.8-3.78,107.7-8.65,161.6-13.51,52.8-4.75,105.6-9.41,158.4-14.86V0Z" opacity=".5" fill="%23ffffff"/></svg>');
        background-size: cover;
        opacity: 0.1;
    }

    .hero-content {
        max-width: 1200px;
        width: 100%;
        text-align: center;
        position: relative;
        z-index: 2;
        padding: 40px 0;
    }

    .hero-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        color: white;
        padding: 12px 28px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 30px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        letter-spacing: 0.05em;
    }

    .hero-title {
        font-size: 3.8rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 24px;
        color: white;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .hero-title span {
        background: linear-gradient(135deg, #FFD700 0%, #FACC15 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        color: rgba(255, 255, 255, 0.9);
        max-width: 700px;
        margin: 0 auto 40px;
        line-height: 1.7;
    }

    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin-top: 60px;
        flex-wrap: wrap;
    }

    .stat-item {
        text-align: center;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 25px;
        border-radius: var(--radius-lg);
        border: 1px solid rgba(255, 255, 255, 0.2);
        min-width: 180px;
        transition: var(--transition);
    }

    .stat-item:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.3);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        display: block;
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.8);
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    /* Carousel Section */
    .carousel-section {
        max-width: 1200px;
        margin: 0 auto;
        padding: 80px 20px;
        position: relative;
    }

    .section-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-badge {
        display: inline-block;
        background: rgba(79, 70, 229, 0.1);
        color: var(--primary);
        padding: 10px 24px;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 20px;
        border: 1px solid rgba(79, 70, 229, 0.2);
    }

    .section-title {
        font-size: 2.8rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 20px;
        color: var(--dark);
    }

    .section-subtitle {
        font-size: 1.125rem;
        color: var(--gray-600);
        max-width: 600px;
        margin: 0 auto;
    }

    .carousel-container {
        position: relative;
        max-width: 1000px;
        margin: 0 auto;
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }

    .carousel {
        position: relative;
        height: 500px;
        overflow: hidden;
    }

    .carousel-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 0.8s ease-in-out;
    }

    .carousel-slide.active {
        opacity: 1;
    }

    .carousel-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .slide-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
        padding: 60px 40px 40px;
        color: white;
    }

    .slide-title {
        font-size: 2.8rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: white;
    }

    .slide-subtitle {
        font-size: 1.25rem;
        color: var(--accent);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .carousel-controls {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 12px;
        z-index: 10;
    }

    .carousel-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255,255,255,0.4);
        cursor: pointer;
        transition: var(--transition);
        border: none;
        padding: 0;
    }

    .carousel-dot.active {
        background: white;
        transform: scale(1.2);
        box-shadow: 0 0 10px rgba(255,255,255,0.5);
    }

    .carousel-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
        z-index: 10;
        transition: var(--transition);
        font-size: 1.2rem;
    }

    .carousel-nav:hover {
        background: rgba(255,255,255,0.3);
        transform: translateY(-50%) scale(1.1);
    }

    .carousel-nav.prev {
        left: 20px;
    }

    .carousel-nav.next {
        right: 20px;
    }

    /* Features Section */
    .features-section {
        max-width: 1200px;
        margin: 0 auto;
        padding: 80px 20px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .feature-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 40px 30px;
        text-align: center;
        transition: var(--transition);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        position: relative;
        overflow: hidden;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        opacity: 0;
        transition: var(--transition);
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary);
    }

    .feature-card:hover::before {
        opacity: 1;
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        color: white;
        font-size: 2rem;
        transition: var(--transition);
    }

    .feature-card:hover .feature-icon {
        transform: scale(1.1) rotate(10deg);
    }

    .feature-card:nth-child(2) .feature-icon {
        background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
    }

    .feature-card:nth-child(3) .feature-icon {
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
    }

    .feature-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 15px;
    }

    .feature-description {
        color: var(--gray-600);
        margin-bottom: 25px;
        line-height: 1.6;
    }

    .feature-benefits {
        list-style: none;
        padding: 0;
        margin-bottom: 25px;
        text-align: left;
    }

    .feature-benefits li {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        color: var(--gray-600);
        font-size: 0.95rem;
    }

    .feature-benefits li i {
        color: var(--primary);
        font-size: 0.8rem;
    }

    .feature-btn {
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

    .feature-btn:hover {
        background: white;
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79, 70, 229, 0.2);
    }

    .feature-btn.secondary {
        background: var(--secondary);
        border-color: var(--secondary);
    }

    .feature-btn.secondary:hover {
        background: white;
        color: var(--secondary);
    }

    /* CTA Section */
    .cta-section {
        background: var(--gradient-dark);
        border-radius: var(--radius-xl);
        padding: 80px 40px;
        text-align: center;
        color: white;
        margin: 80px auto;
        max-width: 1200px;
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="white"/><path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35,6.36,119.13-6.25,33.79-11.1,71.35-28.93,111.9-44,37.8-13.74,76.6-27.14,117.9-38.29,48.76-13.19,99.6-22.48,151.5-26.54,49.59-3.91,99.6-.38,149.2,5.75,48.93,6,97.84,16.32,146.8,26.83,42.51,9,85.67,17.41,128.1,24.81,44.85,7.77,90.58,14.89,136.1,20.61,44.23,5.61,88.65,10.41,133,13.91,43.54,3.45,87.41,5.41,131.2,6.75,53.74,1.64,107.51,1.64,161.26.34,54-1.31,108-4.18,162-7.96,53.8-3.78,107.7-8.65,161.6-13.51,52.8-4.75,105.6-9.41,158.4-14.86V0Z" opacity=".5" fill="white"/></svg>');
        background-size: cover;
        opacity: 0.05;
    }

    .cta-content {
        position: relative;
        z-index: 1;
        max-width: 700px;
        margin: 0 auto;
    }

    .cta-title {
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 24px;
        line-height: 1.1;
    }

    .cta-description {
        font-size: 1.125rem;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 40px;
        line-height: 1.7;
    }

    .cta-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .cta-btn {
        padding: 16px 32px;
        border-radius: var(--radius-md);
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 12px;
        font-size: 1rem;
        min-width: 180px;
        justify-content: center;
    }

    .cta-btn.primary {
        background: var(--primary);
        color: white;
        border: 2px solid var(--primary);
    }

    .cta-btn.primary:hover {
        background: transparent;
        color: white;
        border-color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
    }

    .cta-btn.secondary {
        background: transparent;
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .cta-btn.secondary:hover {
        background: white;
        color: var(--dark);
        border-color: white;
        transform: translateY(-3px);
    }

    /* Testimonials */
    .testimonials-section {
        max-width: 1200px;
        margin: 0 auto;
        padding: 80px 20px;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .testimonial-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 30px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--gray-200);
        position: relative;
        transition: var(--transition);
    }

    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary);
    }

    .testimonial-content {
        font-style: italic;
        color: var(--gray-700);
        margin-bottom: 20px;
        line-height: 1.6;
        position: relative;
        padding-left: 20px;
    }

    .testimonial-content::before {
        content: '"';
        position: absolute;
        left: 0;
        top: -10px;
        font-size: 3rem;
        color: var(--gray-200);
        font-family: Georgia, serif;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .author-avatar {
        width: 50px;
        height: 50px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1.2rem;
    }

    .author-info h4 {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 4px;
    }

    .author-info p {
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    /* Footer */
    .home-footer {
        background: var(--dark);
        color: white;
        padding: 60px 20px 30px;
        margin-top: 80px;
    }

    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-bottom: 40px;
    }

    .footer-column h3 {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 20px;
        color: white;
    }

    .footer-links {
        list-style: none;
        padding: 0;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .footer-links a:hover {
        color: white;
        transform: translateX(5px);
    }

    .footer-bottom {
        text-align: center;
        padding-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.875rem;
    }

    /* Floating Elements */
    .floating-element {
        position: absolute;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .hero-title {
            font-size: 3rem;
        }
        
        .carousel {
            height: 400px;
        }
        
        .slide-title {
            font-size: 2.2rem;
        }
    }

    @media (max-width: 768px) {
        .hero-section {
            min-height: 70vh;
        }
        
        .hero-title {
            font-size: 2.2rem;
        }
        
        .hero-subtitle {
            font-size: 1.125rem;
            padding: 0 20px;
        }
        
        .hero-stats {
            gap: 20px;
        }
        
        .stat-item {
            min-width: 140px;
            padding: 20px;
        }
        
        .stat-number {
            font-size: 2rem;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .carousel {
            height: 300px;
        }
        
        .slide-overlay {
            padding: 40px 20px 30px;
        }
        
        .slide-title {
            font-size: 1.8rem;
        }
        
        .slide-subtitle {
            font-size: 1rem;
        }
        
        .features-grid {
            grid-template-columns: 1fr;
        }
        
        .feature-card {
            padding: 30px 20px;
        }
        
        .cta-section {
            padding: 60px 20px;
        }
        
        .cta-title {
            font-size: 2rem;
        }
        
        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        .cta-btn {
            width: 100%;
            max-width: 300px;
        }
        
        .testimonials-grid {
            grid-template-columns: 1fr;
        }
        
        .carousel-nav {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: 1.8rem;
        }
        
        .hero-badge {
            padding: 10px 20px;
            font-size: 0.8rem;
        }
        
        .stat-item {
            min-width: 100%;
        }
        
        .carousel {
            height: 250px;
        }
        
        .slide-title {
            font-size: 1.5rem;
        }
        
        .section-badge {
            padding: 8px 20px;
            font-size: 0.75rem;
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            font-size: 1.75rem;
        }
    }
    </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <span class="hero-badge">
            <i class="fas fa-bolt"></i> PREMIUM LEARNING PLATFORM
        </span>
        <h1 class="hero-title">
            Master Skills Through <br>
            <span>Interactive Learning</span>
        </h1>
        <p class="hero-subtitle">
            Elevate your knowledge with intelligent assessments and perfect your technical skills 
            with precision metrics - all in one professional platform designed for success.
        </p>
        
        <div class="hero-stats">
            <div class="stat-item">
                <span class="stat-number">10K+</span>
                <span class="stat-label">Active Learners</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-label">Learning Modules</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">98%</span>
                <span class="stat-label">Success Rate</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">50WPM</span>
                <span class="stat-label">Average Speed</span>
            </div>
        </div>
    </div>
</section>

<!-- Carousel Section -->
<section class="carousel-section">
    <div class="section-header">
        <span class="section-badge">
            <i class="fas fa-images"></i> Featured Learning Modules
        </span>
        <h2 class="section-title">Visualize Your Success Journey</h2>
        <p class="section-subtitle">
            Explore our comprehensive learning modules designed to enhance both cognitive 
            abilities and technical proficiency
        </p>
    </div>

    <div class="carousel-container">
        <div class="carousel">
            <div class="carousel-slide active">
                <img src="images/image.png" alt="Typing Speed Analysis">
                <div class="slide-overlay">
                    <h2 class="slide-title">PRECISION TYPING MASTERY</h2>
                    <p class="slide-subtitle">
                        <i class="fas fa-chart-line"></i>
                        Advanced WPM Tracking with Real-time Analytics
                    </p>
                </div>
            </div>
            
            <div class="carousel-slide">
                <img src="images/key.png" alt="Skill Enhancement">
                <div class="slide-overlay">
                    <h2 class="slide-title">SKILL OPTIMIZATION PLATFORM</h2>
                    <p class="slide-subtitle">
                        <i class="fas fa-trophy"></i>
                        Accuracy • Speed • Performance Metrics
                    </p>
                </div>
            </div>
            
            <button class="carousel-nav prev">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="carousel-nav next">
                <i class="fas fa-chevron-right"></i>
            </button>
            
            <div class="carousel-controls">
                <button class="carousel-dot active"></button>
                <button class="carousel-dot"></button>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="section-header">
        <span class="section-badge">
            <i class="fas fa-star"></i> Core Learning Features
        </span>
        <h2 class="section-title">Comprehensive Skill Development</h2>
        <p class="section-subtitle">
            Choose from our specialized modules designed to enhance cognitive abilities 
            and technical proficiency
        </p>
    </div>
    
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-brain"></i>
            </div>
            <h3 class="feature-title">Cognitive Assessment</h3>
            <p class="feature-description">
                Engage with intelligent MCQ quizzes across diverse academic categories. 
                Track progress with detailed analytics and performance insights.
            </p>
            
            <ul class="feature-benefits">
                <li><i class="fas fa-check-circle"></i> Comprehensive question bank</li>
                <li><i class="fas fa-check-circle"></i> Difficulty-based levels</li>
                <li><i class="fas fa-check-circle"></i> Detailed performance analytics</li>
                <li><i class="fas fa-check-circle"></i> Progress tracking dashboard</li>
            </ul>
            
            <a href="courses.php" class="feature-btn">
                <i class="fas fa-play-circle"></i> Launch Assessment
            </a>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-keyboard"></i>
            </div>
            <h3 class="feature-title">Typing Proficiency Suite</h3>
            <p class="feature-description">
                Master keyboard efficiency with real-time WPM tracking, 
                accuracy metrics, and personalized improvement recommendations.
            </p>
            
            <ul class="feature-benefits">
                <li><i class="fas fa-check-circle"></i> Real-time WPM tracking</li>
                <li><i class="fas fa-check-circle"></i> Accuracy analysis</li>
                <li><i class="fas fa-check-circle"></i> Personalized exercises</li>
                <li><i class="fas fa-check-circle"></i> Progress visualization</li>
            </ul>
            
            <a href="typing_test.php" class="feature-btn secondary">
                <i class="fas fa-chart-line"></i> Begin Typing Test
            </a>
        </div>
        
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-chart-bar"></i>
            </div>
            <h3 class="feature-title">Performance Analytics</h3>
            <p class="feature-description">
                Access comprehensive dashboards with historical data, 
                achievement tracking, and personalized learning paths.
            </p>
            
            <ul class="feature-benefits">
                <li><i class="fas fa-check-circle"></i> Detailed performance reports</li>
                <li><i class="fas fa-check-circle"></i> Achievement tracking</li>
                <li><i class="fas fa-check-circle"></i> Personalized recommendations</li>
                <li><i class="fas fa-check-circle"></i> Comparative analysis</li>
            </ul>
            
            <a href="history.php" class="feature-btn">
                <i class="fas fa-trophy"></i> View Analytics
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
    <div class="section-header">
        <span class="section-badge">
            <i class="fas fa-quote-left"></i> Success Stories
        </span>
        <h2 class="section-title">What Our Learners Say</h2>
        <p class="section-subtitle">
            Join thousands of students and professionals who have transformed their skills
        </p>
    </div>
    
    <div class="testimonials-grid">
        <div class="testimonial-card">
            <div class="testimonial-content">
                The assessment platform helped me identify my weak areas and improve significantly. 
                The detailed analytics were invaluable for my exam preparation.
            </div>
            <div class="testimonial-author">
                <div class="author-avatar">AS</div>
                <div class="author-info">
                    <h4>Rudra Modi</h4>
                    <p>Computer Science Student</p>
                </div>
            </div>
        </div>
        
        <div class="testimonial-card">
            <div class="testimonial-content">
                My typing speed improved from 35 to 65 WPM in just 30 days! The real-time 
                feedback and personalized exercises made all the difference.
            </div>
            <div class="testimonial-author">
                <div class="author-avatar">MJ</div>
                <div class="author-info">
                    <h4>Rudra Jariwala</h4>
                    <p>Data Entry Professional</p>
                </div>
            </div>
        </div>
        
        <div class="testimonial-card">
            <div class="testimonial-content">
                As a teacher, I recommend this platform to all my students. The structured 
                learning paths and comprehensive assessments are exceptional.
            </div>
            <div class="testimonial-author">
                <div class="author-avatar">RD</div>
                <div class="author-info">
                    <h4>Dr.Sujal Shivde</h4>
                    <p>University Professor</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2 class="cta-title">Ready to Transform Your Skills?</h2>
        <p class="cta-description">
            Join thousands of professionals and students who have enhanced their capabilities 
            through our platform. Start your learning journey today and unlock your potential.
        </p>
        
        <div class="cta-buttons">
            <a href="register.php" class="cta-btn primary">
                <i class="fas fa-user-plus"></i> Create Free Account
            </a>
            
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="home-footer">
    <div class="footer-content">
        <div class="footer-column">
            <h3>SkillMastery Pro</h3>
            <p style="color: rgba(255,255,255,0.7); margin-bottom: 20px;">
                Premium platform for skill development and assessment.
            </p>
            <div style="display: flex; gap: 15px;">
                <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-facebook"></i></a>
                <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-twitter"></i></a>
                <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-linkedin"></i></a>
                <a href="#" style="color: white; font-size: 1.2rem;"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        
        <div class="footer-column">
            <h3>Quick Links</h3>
            <ul class="footer-links">
                <li><a href="courses.php"><i class="fas fa-arrow-right"></i> Academic Programs</a></li>
                <li><a href="typing_test.php"><i class="fas fa-arrow-right"></i> Typing Test</a></li>
                <li><a href="history.php"><i class="fas fa-arrow-right"></i> Assessment History</a></li>
                <li><a href="about.php"><i class="fas fa-arrow-right"></i> About Us</a></li>
            </ul>
        </div>
        
        <div class="footer-column">
            <h3>Resources</h3>
            <ul class="footer-links">
                <li><a href="help.php"><i class="fas fa-arrow-right"></i> Help Center</a></li>
                <li><a href="privacy.php"><i class="fas fa-arrow-right"></i> Privacy Policy</a></li>
                <li><a href="terms.php"><i class="fas fa-arrow-right"></i> Terms of Service</a></li>
                <li><a href="contact.php"><i class="fas fa-arrow-right"></i> Contact Us</a></li>
            </ul>
        </div>
        
        <div class="footer-column">
            <h3>Contact Info</h3>
            <ul class="footer-links">
                <li><a href="mailto:support@skillmastery.pro"><i class="fas fa-envelope"></i> support@skillmastery.pro</a></li>
                <li><a href="tel:+11234567890"><i class="fas fa-phone"></i> +1 (123) 456-7890</a></li>
                <li><i class="fas fa-map-marker-alt"></i> 123 Learning Street, Education City</li>
            </ul>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> SkillMastery Pro. All rights reserved.</p>
        <p style="margin-top: 8px;">Designed for excellence in learning and skill development</p>
    </div>
</footer>

<!-- Carousel Script -->
<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-slide');
const dots = document.querySelectorAll('.carousel-dot');
const totalSlides = slides.length;
let slideInterval;

function showSlide(index) {
    // Hide all slides
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    // Show current slide
    slides[index].classList.add('active');
    dots[index].classList.add('active');
    currentSlide = index;
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    showSlide(currentSlide);
}

function startAutoSlide() {
    slideInterval = setInterval(nextSlide, 5000);
}

function stopAutoSlide() {
    clearInterval(slideInterval);
}

// Initialize carousel
document.addEventListener('DOMContentLoaded', function() {
    showSlide(0);
    startAutoSlide();
    
    // Event listeners
    document.querySelector('.carousel-nav.next').addEventListener('click', () => {
        nextSlide();
        stopAutoSlide();
        startAutoSlide();
    });
    
    document.querySelector('.carousel-nav.prev').addEventListener('click', () => {
        prevSlide();
        stopAutoSlide();
        startAutoSlide();
    });
    
    // Dot click events
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
            stopAutoSlide();
            startAutoSlide();
        });
    });
    
    // Pause on hover
    document.querySelector('.carousel').addEventListener('mouseenter', stopAutoSlide);
    document.querySelector('.carousel').addEventListener('mouseleave', startAutoSlide);
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') {
            nextSlide();
            stopAutoSlide();
            startAutoSlide();
        } else if (e.key === 'ArrowLeft') {
            prevSlide();
            stopAutoSlide();
            startAutoSlide();
        }
    });
    
    // Add floating animations
    for (let i = 0; i < 10; i++) {
        createFloatingElement();
    }
});

function createFloatingElement() {
    const element = document.createElement('div');
    element.className = 'floating-element';
    
    const size = Math.random() * 100 + 50;
    const left = Math.random() * 100;
    const top = Math.random() * 100;
    const delay = Math.random() * 5;
    
    element.style.width = `${size}px`;
    element.style.height = `${size}px`;
    element.style.left = `${left}%`;
    element.style.top = `${top}%`;
    element.style.animationDelay = `${delay}s`;
    element.style.opacity = Math.random() * 0.2 + 0.05;
    
    document.querySelector('.hero-section').appendChild(element);
}
</script>

</body>
</html>