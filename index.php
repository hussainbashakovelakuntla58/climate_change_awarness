<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Climate Awareness - Home | Act for Our Planet</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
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

        /* Hero Section */
        .hero {
            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(139,0,0,0.3);
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 600px;
        }

        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            margin: 0 0.5rem;
            transition: transform 0.3s, box-shadow 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, #DC143C, #8B0000);
            color: white;
            border: 1px solid #FFD700;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #8B0000;
        }

        /* Stats Section */
        .stats-section {
            padding: 4rem 2rem;
            text-align: center;
            background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
        }

        .stats-section h2 {
            margin-bottom: 3rem;
            font-size: 2rem;
            color: #8B0000;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .stat-card {
            padding: 2rem;
            background: white;
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            border-bottom: 4px solid #FFD700;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #DC143C, #8B0000);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
        }

        /* Featured Topics */
        .featured-topics {
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #FFF8E7, #FFE4B5);
        }

        .featured-topics h2 {
            text-align: center;
            margin-bottom: 3rem;
            font-size: 2rem;
            color: #8B0000;
        }

        .topics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .topic-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            border-top: 3px solid #FFD700;
        }

        .topic-card:hover {
            transform: translateY(-5px);
        }

        .topic-card i {
            font-size: 3rem;
            background: linear-gradient(135deg, #DC143C, #8B0000);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
        }

        .topic-card h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #8B0000;
        }

        .topic-card p {
            color: #555;
            font-size: 0.9rem;
        }

        /* Gallery Section */
        .gallery-section {
            padding: 4rem 2rem;
            background: white;
            text-align: center;
        }

        .gallery-section h2 {
            font-size: 2rem;
            color: #8B0000;
            margin-bottom: 0.5rem;
        }

        .gallery-section > p {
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
            width: 300px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            border-bottom: 3px solid #FFD700;
        }

        .gallery-card:hover {
            transform: translateY(-5px);
        }

        .gallery-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .gallery-card h3 {
            font-size: 1.2rem;
            color: #8B0000;
            padding: 1rem 1rem 0.25rem;
        }

        .gallery-card p {
            font-size: 0.85rem;
            color: #666;
            padding: 0 1rem 1rem;
        }

        /* CTA Banner */
        .cta-banner {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            padding: 3rem 1.5rem;
            text-align: center;
            color: white;
        }

        .cta-banner h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .cta-banner p {
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }

        .cta-btn {
            display: inline-block;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #8B0000;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            transition: transform 0.3s;
        }

        .cta-btn:hover {
            transform: translateY(-2px);
        }

        /* Newsletter Section */
        .newsletter-section {
            padding: 3rem 2rem;
            background: linear-gradient(135deg, #FFF8E7, #FFE4B5);
            text-align: center;
        }

        .newsletter-section h3 {
            font-size: 1.8rem;
            color: #8B0000;
            margin-bottom: 0.5rem;
        }

        .newsletter-section p {
            color: #666;
            margin-bottom: 1.5rem;
        }

        .newsletter-form {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem;
            max-width: 500px;
            margin: 0 auto;
        }

        .newsletter-form input {
            flex: 1;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 50px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
        }

        .newsletter-form button {
            background: linear-gradient(135deg, #DC143C, #8B0000);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .newsletter-form button:hover {
            transform: translateY(-2px);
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
            
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .hero-content p {
                font-size: 1rem;
                padding: 0 1rem;
            }
            
            .btn {
                padding: 0.7rem 1.5rem;
                font-size: 0.9rem;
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

<!-- Hero Section with climate background image -->
<section class="hero" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/2387873/pexels-photo-2387873.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <div class="hero-content">
        <h1>Act Now for Our Planet's Future</h1>
        <p>Climate change is the defining crisis of our time. Every fraction of a degree matters, and every action counts.</p>
        <a href="#" class="btn btn-primary">Learn More</a>
        <a href="#" class="btn btn-secondary">Take Action</a>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <h2>Climate Crisis by the Numbers</h2>
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-number">1.2°C</div>
            <p>Global temperature rise since pre-industrial times</p>
        </div>
        <div class="stat-card">
            <div class="stat-number">390B</div>
            <p>Tons of ice lost from Greenland annually</p>
        </div>
        <div class="stat-card">
            <div class="stat-number">200+</div>
            <p>Species going extinct every day</p>
        </div>
        <div class="stat-card">
            <div class="stat-number">8M</div>
            <p>Tons of plastic entering oceans each year</p>
        </div>
    </div>
</section>

<!-- Featured Topics -->
<section class="featured-topics">
    <h2>Key Topics</h2>
    <div class="topics-grid">
        <div class="topic-card">
            <i class="fas fa-temperature-high"></i>
            <h3>Global Warming</h3>
            <p>Understanding the greenhouse effect and rising temperatures</p>
        </div>
        <div class="topic-card">
            <i class="fas fa-water"></i>
            <h3>Sea Level Rise</h3>
            <p>Coastal communities at risk from melting ice caps</p>
        </div>
        <div class="topic-card">
            <i class="fas fa-leaf"></i>
            <h3>Biodiversity Loss</h3>
            <p>Protecting ecosystems and endangered species</p>
        </div>
        <div class="topic-card">
            <i class="fas fa-wind"></i>
            <h3>Renewable Energy</h3>
            <p>Transitioning to clean, sustainable power sources</p>
        </div>
    </div>
</section>

<!-- Gallery Section - Visual Evidence -->
<section class="gallery-section">
    <h2>Visual Evidence of Change</h2>
    <p>Witness the impact of climate shifts across the globe</p>
    <div class="gallery-grid">
        <div class="gallery-card">
            <img src="https://images.pexels.com/photos/457882/pexels-photo-457882.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Melting glacier and icebergs">
            <h3>Retreating Glaciers</h3>
            <p>Glacier National Park has lost over 100 glaciers since 1910.</p>
        </div>
        <div class="gallery-card">
            <img src="https://images.pexels.com/photos/87452/forest-fire-burn-fire-tree-87452.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Forest fire due to drought">
            <h3>Wildfires Intensify</h3>
            <p>Higher temperatures and dry conditions increase fire seasons globally.</p>
        </div>
        <div class="gallery-card">
            <img src="https://images.pexels.com/photos/210019/pexels-photo-210019.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Solar panels renewable energy">
            <h3>Renewable Hope</h3>
            <p>Solar and wind capacity expanding, driving clean transition.</p>
        </div>
        <div class="gallery-card">
            <img src="https://images.pexels.com/photos/414174/pexels-photo-414174.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Dry cracked earth from drought">
            <h3>Drought Crisis</h3>
            <p>Extreme weather events increasing worldwide.</p>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="cta-banner">
    <h2>Be the Change</h2>
    <p>Small daily actions create ripple effects. Join a movement for a livable tomorrow.</p>
    <a href="#" class="cta-btn">Explore Climate Solutions</a>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <h3>Stay Informed, Stay Active</h3>
    <p>Receive climate insights and action guides directly.</p>
    <form class="newsletter-form">
        <input type="email" placeholder="Your email address" required>
        <button type="button">Subscribe</button>
    </form>
    <p style="font-size: 0.7rem; margin-top: 1rem;">Together for a sustainable future — no spam, only impact.</p>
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

    // Newsletter button alert
    const subscribeBtn = document.querySelector('.newsletter-form button');
    if (subscribeBtn) {
        subscribeBtn.addEventListener('click', function() {
            const emailInput = document.querySelector('.newsletter-form input');
            if (emailInput && emailInput.value.trim() !== "") {
                alert("Thank you for subscribing! Together we can make a difference.");
                emailInput.value = "";
            } else {
                alert("Please enter your email address to subscribe.");
            }
        });
    }
</script>

</body>
</html>

