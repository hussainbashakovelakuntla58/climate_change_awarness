<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Climate Awareness - Home | Act for Our Planet</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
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
        .nav-menu ul {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
            margin: 0;
            padding: 0;
        }
        .nav-menu a {
            color: #FFD700;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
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
        .signup-btn {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            border: none;
            color: #8B0000;
        }
        .nav-toggle {
            display: none;
            color: #FFD700;
            font-size: 1.5rem;
            cursor: pointer;
        }
        .hero {
            background-size: cover;
            background-position: center;
            min-height: 85vh;
            display: flex;
            align-items: center;
            text-align: center;
            position: relative;
        }
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
            color: white;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .hero-content h1 {
            font-size: 3.2rem;
            font-weight: 800;
            margin-bottom: 1.2rem;
        }
        .btn {
            display: inline-block;
            padding: 0.9rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            margin: 0.5rem 0.8rem;
            transition: all 0.25s ease;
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
            border-bottom: 4px solid #FFD700;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #DC143C, #8B0000);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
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
            border-top: 3px solid #FFD700;
        }
        .topic-card i {
            font-size: 3rem;
            background: linear-gradient(135deg, #DC143C, #8B0000);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        footer {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: white;
        }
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
            }
            .nav-toggle {
                display: block;
            }
            .hero-content h1 {
                font-size: 2rem;
            }
        }
        @media (min-width: 769px) {
            .nav-menu {
                display: flex !important;
            }
        }
    </style>
</head>
<body>

<?php include 'nav.php'; ?>

<section class="hero" style="background-image: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.6)), url('https://images.pexels.com/photos/2387873/pexels-photo-2387873.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <div class="hero-content">
        <h1>Act Now for Our Planet's Future</h1>
        <p>Climate change is the defining crisis of our time. Every fraction of a degree matters, and every action counts.</p>
        <a href="awareness.php" class="btn btn-primary">Learn More</a>
        <a href="action.php" class="btn btn-secondary">Take Action</a>
    </div>
</section>

<section class="stats-section">
    <h2>Climate Crisis by the Numbers</h2>
    <div class="stats-container">
        <div class="stat-card"><div class="stat-number">1.2°C</div><p>Global temperature rise since pre-industrial times</p></div>
        <div class="stat-card"><div class="stat-number">390B</div><p>Tons of ice lost from Greenland annually</p></div>
        <div class="stat-card"><div class="stat-number">200+</div><p>Species going extinct every day</p></div>
        <div class="stat-card"><div class="stat-number">8M</div><p>Tons of plastic entering oceans each year</p></div>
    </div>
</section>

<section class="featured-topics">
    <h2>Key Topics</h2>
    <div class="topics-grid">
        <div class="topic-card"><i class="fas fa-temperature-high"></i><h3>Global Warming</h3><p>Understanding the greenhouse effect and rising temperatures</p></div>
        <div class="topic-card"><i class="fas fa-water"></i><h3>Sea Level Rise</h3><p>Coastal communities at risk from melting ice caps</p></div>
        <div class="topic-card"><i class="fas fa-leaf"></i><h3>Biodiversity Loss</h3><p>Protecting ecosystems and endangered species</p></div>
        <div class="topic-card"><i class="fas fa-wind"></i><h3>Renewable Energy</h3><p>Transitioning to clean, sustainable power sources</p></div>
    </div>
</section>

<footer>
    <p> 2024 Climate Awareness. All rights reserved. | Together for a sustainable future</p>
</footer>

<script>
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