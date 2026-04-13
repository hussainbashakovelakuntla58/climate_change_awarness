<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Climate Awareness | Join the Movement</title>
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

        /* Auth Container with background image */
        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4rem 1.5rem;
            background: linear-gradient(135deg, rgba(139,0,0,0.85), rgba(220,20,60,0.8)), url('https://images.pexels.com/photos/3184298/pexels-photo-3184298.jpeg?auto=compress&cs=tinysrgb&w=1600');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .auth-container {
            max-width: 480px;
            width: 100%;
            margin: 0 auto;
        }

        .auth-box {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(2px);
            border-radius: 32px;
            padding: 2.5rem 2rem;
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 215, 0, 0.4);
        }

        .auth-box h2 {
            font-size: 2rem;
            font-weight: 800;
            color: #8B0000;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .auth-box > p {
            text-align: center;
            color: #666;
            margin-bottom: 1.8rem;
            font-size: 0.9rem;
        }

        .input-group {
            display: flex;
            align-items: center;
            background: #f8f8f8;
            border-radius: 60px;
            margin-bottom: 1.2rem;
            padding: 0.2rem 1rem;
            border: 1px solid #ddd;
            transition: all 0.2s;
        }

        .input-group:focus-within {
            border-color: #DC143C;
            box-shadow: 0 0 0 3px rgba(220,20,60,0.2);
        }

        .input-group i {
            color: #DC143C;
            font-size: 1.1rem;
            margin-right: 0.8rem;
            width: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 0.9rem 0;
            border: none;
            background: transparent;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            outline: none;
            color: #333;
        }

        .input-group input::placeholder {
            color: #aaa;
            font-weight: 400;
        }

        .auth-options {
            margin: 1rem 0 1.6rem;
            font-size: 0.85rem;
        }

        .auth-options label {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            color: #555;
            cursor: pointer;
            flex-wrap: wrap;
        }

        .auth-options input {
            width: 16px;
            height: 16px;
            accent-color: #DC143C;
            cursor: pointer;
        }

        .auth-options a {
            color: #DC143C;
            text-decoration: none;
            font-weight: 500;
        }

        .auth-options a:hover {
            text-decoration: underline;
        }

        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, #DC143C, #8B0000);
            color: white;
            border: none;
            padding: 0.9rem;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 60px;
            cursor: pointer;
            transition: all 0.25s;
            font-family: 'Inter', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
        }

        .auth-link {
            text-align: center;
            margin-top: 1.8rem;
            font-size: 0.9rem;
            color: #555;
        }

        .auth-link a {
            color: #DC143C;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-link a:hover {
            text-decoration: underline;
        }

        /* Climate info panel */
        .climate-fact {
            background: #FFF8E7;
            border-radius: 24px;
            padding: 1rem 1.2rem;
            margin-top: 1.8rem;
            text-align: center;
            border-left: 4px solid #FFD700;
        }

        .climate-fact p {
            font-size: 0.8rem;
            color: #8B0000;
            font-weight: 500;
        }

        .climate-fact i {
            color: #FFD700;
            margin-right: 6px;
        }

        /* Image gallery section */
        .gallery-section {
            background: linear-gradient(135deg, #FFF8E7, #FFE4B5);
            padding: 3rem 1.5rem;
        }

        .gallery-container {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .gallery-container h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #8B0000;
            margin-bottom: 0.5rem;
        }

        .gallery-container > p {
            color: #666;
            margin-bottom: 2rem;
        }

        .gallery-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.8rem;
        }

        .gallery-card {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            width: 280px;
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            border-bottom: 3px solid #FFD700;
        }

        .gallery-card:hover {
            transform: translateY(-5px);
        }

        .gallery-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .gallery-card h4 {
            font-weight: 700;
            color: #8B0000;
            padding: 1rem 1rem 0.25rem;
        }

        .gallery-card p {
            font-size: 0.8rem;
            color: #666;
            padding: 0 1rem 1rem;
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
            
            .auth-box {
                padding: 1.8rem;
            }
            
            .auth-box h2 {
                font-size: 1.7rem;
            }
            
            .gallery-grid {
                gap: 1.2rem;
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

        @media (max-width: 500px) {
            .auth-wrapper {
                padding: 2rem 1rem;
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

<div class="auth-wrapper">
    <div class="auth-container">
        <div class="auth-box">
            <h2>Create Account</h2>
            <p>Join our climate action community today</p>
            <form id="signupForm" action="#" method="post">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" id="fullname" placeholder="Full Name" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" placeholder="Email Address" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" placeholder="Password (min. 8 characters)" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-check-circle"></i>
                    <input type="password" id="confirmPassword" placeholder="Confirm Password" required>
                </div>
                <div class="auth-options">
                    <label>
                        <input type="checkbox" id="termsCheckbox" required> I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                    </label>
                </div>
                <button type="submit" class="btn-primary">Sign Up</button>
            </form>
            <p class="auth-link">Already have an account? <a href="login.html">Login here</a></p>

            <div class="climate-fact">
                <i class="fas fa-globe-americas"></i>
                <p>Join 100,000+ climate advocates taking action daily. Your journey starts here.</p>
            </div>
        </div>
    </div>
</div>

<!-- Image gallery section -->
<section class="gallery-section">
    <div class="gallery-container">
        <h3>Join a Global Movement</h3>
        <p>Be part of the solution for a sustainable future</p>
        <div class="gallery-grid">
            <div class="gallery-card">
                <img src="https://images.pexels.com/photos/3184292/pexels-photo-3184292.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Community tree planting event">
                <h4>Community Action</h4>
                <p>Join local events and make a real difference.</p>
            </div>
            <div class="gallery-card">
                <img src="https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Solar panels on rooftop">
                <h4>Clean Energy</h4>
                <p>Learn how renewable energy transforms communities.</p>
            </div>
            <div class="gallery-card">
                <img src="https://images.pexels.com/photos/2387873/pexels-photo-2387873.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Climate awareness event">
                <h4>Education Hub</h4>
                <p>Access free resources and climate workshops.</p>
            </div>
            <div class="gallery-card">
                <img src="https://images.pexels.com/photos/1108572/pexels-photo-1108572.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Volunteers cleaning beach">
                <h4>Volunteer Programs</h4>
                <p>Hands-on opportunities to protect our planet.</p>
            </div>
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

    // Signup form validation
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const fullname = document.getElementById('fullname').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const termsChecked = document.getElementById('termsCheckbox').checked;
            
            // Validation
            if (!fullname) {
                alert("Please enter your full name.");
                return;
            }
            
            if (!email) {
                alert("Please enter your email address.");
                return;
            }
            
            if (!email.includes('@') || !email.includes('.')) {
                alert("Please enter a valid email address.");
                return;
            }
            
            if (!password) {
                alert("Please enter a password.");
                return;
            }
            
            if (password.length < 8) {
                alert("Password must be at least 8 characters long.");
                return;
            }
            
            if (password !== confirmPassword) {
                alert("Passwords do not match. Please try again.");
                return;
            }
            
            if (!termsChecked) {
                alert("Please agree to the Terms of Service and Privacy Policy.");
                return;
            }
            
            // Success message
            alert("Welcome to Climate Awareness " + fullname + "! Your account has been created successfully. Together we can make a difference for our planet.");
            
            // Reset form
            signupForm.reset();
        });
    }
</script>

</body>
</html>