<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Climate Awareness</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            background: #fafafa;
        }

        /* Navbar Styles - Metallic Glossy Red & Gold Theme - HORIZONTAL */
        .navbar {
            background: linear-gradient(135deg, #8B0000 0%, #DC143C 50%, #8B0000 100%);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            border-bottom: 2px solid #FFD700;
            width: 100%;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-logo a {
            color: #FFD700;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            white-space: nowrap;
        }

        .nav-menu {
            display: flex;
            align-items: center;
        }

        .nav-menu ul {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        .nav-menu li {
            display: inline-block;
        }

        .nav-menu a {
            color: #FFD700;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .nav-menu a:hover {
            color: #FFFFFF;
            text-shadow: 0 0 8px rgba(255,215,0,0.8);
        }

        .auth-links {
            display: flex;
            gap: 1rem;
            margin-left: 0.5rem;
        }

        .login-btn, .signup-btn {
            padding: 0.5rem 1.2rem;
            border-radius: 25px;
            font-weight: 700;
            transition: all 0.3s;
        }

        .login-btn {
            background: transparent;
            border: 1px solid #FFD700;
            color: #FFD700;
        }

        .login-btn:hover {
            background: rgba(255,215,0,0.1);
            color: #FFFFFF;
            border-color: #FFFFFF;
        }

        .signup-btn {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            border: none;
            color: #8B0000;
        }

        .signup-btn:hover {
            background: linear-gradient(135deg, #FFEA00, #FFB300);
            transform: translateY(-2px);
        }

        .nav-toggle {
            display: none;
            color: #FFD700;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Page Header */
        .page-header {
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 6rem 2rem;
            position: relative;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(139,0,0,0.4);
        }

        .page-header h1, .page-header p {
            position: relative;
            z-index: 1;
        }

        .page-header h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        /* About Page */
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        .about-text h2 {
            margin: 1.5rem 0 1rem;
            color: #8B0000;
        }

        .about-text h2:first-of-type {
            margin-top: 0;
        }

        .about-text ul {
            list-style: none;
        }

        .about-text li {
            margin: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .about-text i {
            color: #FFD700;
            font-size: 1.1rem;
            width: 24px;
        }

        .about-image img {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .team-section {
            background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
            padding: 4rem 2rem;
            text-align: center;
        }

        .team-section h2 {
            color: #8B0000;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 2rem auto 0;
        }

        .team-member {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            transition: transform 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-bottom: 3px solid #FFD700;
        }

        .team-member:hover {
            transform: translateY(-5px);
        }

        .team-member i {
            font-size: 4rem;
            background: linear-gradient(135deg, #DC143C, #8B0000);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
        }

        .team-member h3 {
            color: #8B0000;
            font-size: 1.2rem;
            margin-bottom: 0.3rem;
        }

        .team-member p {
            color: #666;
            font-size: 0.9rem;
        }

        /* Stats Banner */
        .stats-banner {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            padding: 3rem 2rem;
            text-align: center;
            color: white;
        }

        .stats-banner-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 3rem;
        }

        .stat-banner-item {
            text-align: center;
            min-width: 180px;
        }

        .stat-banner-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #FFD700;
            margin-bottom: 0.3rem;
        }

        .stat-banner-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
                width: 100%;
                position: absolute;
                top: 100%;
                left: 0;
                background: linear-gradient(135deg, #8B0000, #DC143C);
                padding: 1rem;
            }
            
            .nav-menu.active {
                display: block;
            }
            
            .nav-menu ul {
                flex-direction: column;
                gap: 1rem;
                width: 100%;
            }
            
            .nav-menu li {
                width: 100%;
                text-align: center;
            }
            
            .auth-links {
                justify-content: center;
                margin-left: 0;
            }
            
            .nav-toggle {
                display: block;
            }
            
            .about-content {
                grid-template-columns: 1fr;
                gap: 2rem;
                margin: 2rem auto;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .stats-banner-container {
                gap: 1.5rem;
            }
            
            .team-grid {
                gap: 1rem;
            }
        }

        @media (min-width: 769px) {
            .nav-menu {
                display: flex !important;
            }
            
            .nav-menu ul {
                flex-direction: row;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <div class="nav-logo">
            <a href="index.html">Climate Awareness</a>
        </div>
        <div class="nav-menu" id="navMenu">
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="awareness.html">Awareness</a></li>
                <li><a href="action.html">Take Action</a></li>
                <li><a href="ai.html">AI Solutions</a></li>
                <li><a href="quiz.html">Quiz</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li class="auth-links">
                    <a href="login.html" class="login-btn">Login</a>
                    <a href="signup.html" class="signup-btn">Sign Up</a>
                </li>
            </ul>
        </div>
        <div class="nav-toggle" id="navToggle">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</nav>

<section class="page-header" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <h1>About Our Mission</h1>
    <p>Empowering individuals to combat climate change through education and action</p>
</section>

<section class="about-content">
    <div class="about-text">
        <h2>Who We Are</h2>
        <p>We are a global community of climate activists, scientists, educators, and concerned citizens united by a common goal: to raise awareness about climate change and inspire meaningful action. Founded in 2020, our platform has reached over 1 million people worldwide.</p>
        
        <h2>Our Vision</h2>
        <p>A sustainable, carbon-neutral world where communities thrive in harmony with nature. We envision a future where clean energy powers our cities, forests are protected, and every individual understands their role in preserving our planet.</p>
        
        <h2>What We Do</h2>
        <ul>
            <li><i class="fas fa-chalkboard-user"></i> Educational resources and workshops</li>
            <li><i class="fas fa-hand-holding-heart"></i> Community action programs</li>
            <li><i class="fas fa-chart-line"></i> Policy advocacy and research</li>
            <li><i class="fas fa-tree"></i> Reforestation and conservation projects</li>
        </ul>
    </div>
    <div class="about-image">
        <img src="https://images.pexels.com/photos/3184292/pexels-photo-3184292.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Climate action community working together">
    </div>
</section>

<!-- Stats Banner -->
<section class="stats-banner">
    <div class="stats-banner-container">
        <div class="stat-banner-item">
            <div class="stat-banner-number">1M+</div>
            <div class="stat-banner-label">People Reached</div>
        </div>
        <div class="stat-banner-item">
            <div class="stat-banner-number">50+</div>
            <div class="stat-banner-label">Countries</div>
        </div>
        <div class="stat-banner-item">
            <div class="stat-banner-number">200+</div>
            <div class="stat-banner-label">Community Projects</div>
        </div>
        <div class="stat-banner-item">
            <div class="stat-banner-number">100K+</div>
            <div class="stat-banner-label">Trees Planted</div>
        </div>
    </div>
</section>

<section class="team-section">
    <h2>Our Core Team</h2>
    <div class="team-grid">
        <div class="team-member">
            <i class="fas fa-user-circle"></i>
            <h3>Dr. Sarah Johnson</h3>
            <p>Climate Scientist & Director</p>
        </div>
        <div class="team-member">
            <i class="fas fa-user-circle"></i>
            <h3>Michael Chen</h3>
            <p>Policy Advisor</p>
        </div>
        <div class="team-member">
            <i class="fas fa-user-circle"></i>
            <h3>Elena Rodriguez</h3>
            <p>Community Outreach Lead</p>
        </div>
        <div class="team-member">
            <i class="fas fa-user-circle"></i>
            <h3>David Kim</h3>
            <p>Education Coordinator</p>
        </div>
    </div>
</section>

<footer>
    <p> 2024 Climate Awareness. All rights reserved. | Together for a sustainable future</p>
</footer>

<script>
    // Mobile menu toggle
    const toggleBtn = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    if (toggleBtn && navMenu) {
        toggleBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    }
</script>

</body>
</html>