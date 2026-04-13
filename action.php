<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Action - Climate Awareness</title>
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

        /* Action Page */
        .action-categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        .action-category {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .action-category:hover {
            transform: translateY(-5px);
        }

        .action-category i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #DC143C, #8B0000);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
        }

        .action-category h3 {
            color: #8B0000;
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }

        .action-category ul {
            margin: 1rem 0 1rem 1.5rem;
            color: #444;
        }

        .action-category li {
            margin: 0.5rem 0;
        }

        .impact-meter {
            margin-top: 1rem;
            color: #FFD700;
            font-weight: bold;
            background: #FFF8E7;
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .pledge-section {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: white;
            text-align: center;
            padding: 4rem 2rem;
        }

        .pledge-section h2 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .pledge-section p {
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }

        .pledge-form {
            max-width: 500px;
            margin: 2rem auto 0;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .pledge-form input, .pledge-form select {
            padding: 1rem;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #8B0000;
            border: none;
            padding: 1rem;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 50px;
            cursor: pointer;
            transition: transform 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #FFEA00, #FFB300);
        }

        /* Gallery Section - Impact Stories */
        .impact-gallery {
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
            text-align: center;
        }

        .impact-gallery h2 {
            color: #8B0000;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .impact-gallery > p {
            color: #666;
            margin-bottom: 2rem;
        }

        .gallery-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .gallery-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            width: 280px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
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
            font-size: 1.1rem;
            color: #8B0000;
            padding: 1rem 1rem 0.25rem;
        }

        .gallery-card p {
            font-size: 0.85rem;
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
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .action-categories {
                margin: 2rem auto;
                gap: 1.5rem;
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

<section class="page-header" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/4101555/pexels-photo-4101555.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <h1>Take Climate Action Today</h1>
    <p>Every choice matters. Here's how you can make a difference</p>
</section>

<section class="action-categories">
    <div class="action-category">
        <i class="fas fa-home"></i>
        <h3>At Home</h3>
        <ul>
            <li>Switch to LED bulbs (save 75% energy)</li>
            <li>Reduce, reuse, recycle properly</li>
            <li>Install a programmable thermostat</li>
            <li>Compost food waste</li>
            <li>Use energy-efficient appliances</li>
        </ul>
        <div class="impact-meter">Impact: Strong</div>
    </div>

    <div class="action-category">
        <i class="fas fa-car"></i>
        <h3>Transportation</h3>
        <ul>
            <li>Walk, bike, or use public transit</li>
            <li>Switch to electric or hybrid vehicle</li>
            <li>Carpool for daily commute</li>
            <li>Reduce air travel (offset when you fly)</li>
            <li>Maintain proper tire pressure</li>
        </ul>
        <div class="impact-meter">Impact: Very Strong</div>
    </div>

    <div class="action-category">
        <i class="fas fa-utensils"></i>
        <h3>Food Choices</h3>
        <ul>
            <li>Adopt plant-based meals 3+ times/week</li>
            <li>Buy local and seasonal produce</li>
            <li>Reduce food waste significantly</li>
            <li>Avoid single-use plastics</li>
            <li>Start a home vegetable garden</li>
        </ul>
        <div class="impact-meter">Impact: Strong</div>
    </div>

    <div class="action-category">
        <i class="fas fa-users"></i>
        <h3>Community & Advocacy</h3>
        <ul>
            <li>Join local climate groups</li>
            <li>Contact representatives about climate policy</li>
            <li>Participate in community cleanups</li>
            <li>Support climate-friendly businesses</li>
            <li>Educate friends and family</li>
        </ul>
        <div class="impact-meter">Impact: Very Strong</div>
    </div>
</section>

<!-- Impact Stories Gallery -->
<section class="impact-gallery">
    <h2>Real Impact, Real Change</h2>
    <p>See how our community is making a difference worldwide</p>
    <div class="gallery-grid">
        <div class="gallery-card">
            <img src="https://images.pexels.com/photos/3184292/pexels-photo-3184292.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Community tree planting">
            <h4>Tree Planting Drive</h4>
            <p>10,000+ trees planted globally this year</p>
        </div>
        <div class="gallery-card">
            <img src="https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Solar panel installation">
            <h4>Solar for Schools</h4>
            <p>50 schools switched to renewable energy</p>
        </div>
        <div class="gallery-card">
            <img src="https://images.pexels.com/photos/1108572/pexels-photo-1108572.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Beach cleanup">
            <h4>Ocean Cleanup</h4>
            <p>5 tons of plastic removed from beaches</p>
        </div>
        <div class="gallery-card">
            <img src="https://images.pexels.com/photos/2387873/pexels-photo-2387873.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Climate workshop">
            <h4>Climate Education</h4>
            <p>10,000+ students reached with workshops</p>
        </div>
    </div>
</section>

<section class="pledge-section">
    <h2>Take the Climate Pledge</h2>
    <p>Join thousands of others committed to reducing their carbon footprint</p>
    <form class="pledge-form" id="pledgeForm">
        <input type="text" id="pledgeName" placeholder="Your Name" required>
        <input type="email" id="pledgeEmail" placeholder="Email Address" required>
        <select id="pledgeAction">
            <option value="reduce energy">I will reduce my energy use</option>
            <option value="sustainable transport">I will adopt sustainable transportation</option>
            <option value="change diet">I will change my diet</option>
            <option value="advocate">I will advocate for climate action</option>
        </select>
        <button type="submit" class="btn-primary">Take the Pledge</button>
    </form>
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

    // Pledge form submission
    const pledgeForm = document.getElementById('pledgeForm');
    if (pledgeForm) {
        pledgeForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('pledgeName').value.trim();
            const email = document.getElementById('pledgeEmail').value.trim();
            const action = document.getElementById('pledgeAction').options[document.getElementById('pledgeAction').selectedIndex].text;
            
            if (!name) {
                alert("Please enter your name.");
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
            
            alert("Thank you " + name + "! You have taken the pledge to " + action + ". Together we are building a sustainable future.");
            
            pledgeForm.reset();
        });
    }
</script>

</body>
</html>