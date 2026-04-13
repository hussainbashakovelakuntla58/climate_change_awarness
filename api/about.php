<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Climate Awareness</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #fafafa; }
        .navbar { background: linear-gradient(135deg, #8B0000 0%, #DC143C 50%, #8B0000 100%); padding: 1rem 0; position: sticky; top: 0; z-index: 1000; border-bottom: 2px solid #FFD700; }
        .nav-container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .nav-logo a { color: #FFD700; text-decoration: none; font-size: 1.5rem; font-weight: 800; text-transform: uppercase; }
        .nav-menu ul { display: flex; list-style: none; gap: 2rem; align-items: center; }
        .nav-menu a { color: #FFD700; text-decoration: none; font-weight: 600; text-transform: uppercase; font-size: 0.9rem; }
        .auth-links { display: flex; gap: 1rem; }
        .login-btn, .signup-btn { padding: 0.5rem 1.2rem; border-radius: 25px; font-weight: 700; }
        .login-btn { background: transparent; border: 1px solid #FFD700; color: #FFD700; }
        .signup-btn { background: linear-gradient(135deg, #FFD700, #FFA500); border: none; color: #8B0000; }
        .nav-toggle { display: none; color: #FFD700; font-size: 1.5rem; cursor: pointer; }
        .page-header { background-size: cover; background-position: center; color: white; text-align: center; padding: 6rem 2rem; position: relative; }
        .page-header::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(139,0,0,0.4); }
        .page-header h1, .page-header p { position: relative; z-index: 1; }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 1rem; }
        .about-content { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 1200px; margin: 4rem auto; padding: 0 2rem; }
        .about-text h2 { margin: 1.5rem 0 1rem; color: #8B0000; }
        .about-text ul { list-style: none; }
        .about-text li { margin: 0.5rem 0; display: flex; align-items: center; gap: 0.6rem; }
        .about-text i { color: #FFD700; }
        .about-image img { width: 100%; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.2); }
        .team-section { background: linear-gradient(135deg, #f5f5f5, #e0e0e0); padding: 4rem 2rem; text-align: center; }
        .team-section h2 { color: #8B0000; font-size: 2rem; margin-bottom: 2rem; }
        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto; }
        .team-member { background: white; padding: 2rem; border-radius: 15px; border-bottom: 3px solid #FFD700; }
        .team-member i { font-size: 4rem; background: linear-gradient(135deg, #DC143C, #8B0000); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .team-member h3 { color: #8B0000; margin-top: 1rem; }
        footer { text-align: center; padding: 2rem; background: linear-gradient(135deg, #8B0000, #DC143C); color: white; }
        @media (max-width: 768px) {
            .nav-menu { display: none; width: 100%; position: absolute; top: 100%; left: 0; background: linear-gradient(135deg, #8B0000, #DC143C); padding: 1rem; }
            .nav-menu.active { display: block; }
            .nav-menu ul { flex-direction: column; gap: 1rem; }
            .nav-toggle { display: block; }
            .about-content { grid-template-columns: 1fr; }
        }
        @media (min-width: 769px) { .nav-menu { display: flex !important; } }
    </style>
</head>
<body>

<?php include 'nav.php'; ?>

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
        <img src="https://images.pexels.com/photos/3184292/pexels-photo-3184292.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Climate action community">
    </div>
</section>

<section class="team-section">
    <h2>Our Core Team</h2>
    <div class="team-grid">
        <div class="team-member"><i class="fas fa-user-circle"></i><h3>Dr. Sarah Johnson</h3><p>Climate Scientist & Director</p></div>
        <div class="team-member"><i class="fas fa-user-circle"></i><h3>Michael Chen</h3><p>Policy Advisor</p></div>
        <div class="team-member"><i class="fas fa-user-circle"></i><h3>Elena Rodriguez</h3><p>Community Outreach Lead</p></div>
        <div class="team-member"><i class="fas fa-user-circle"></i><h3>David Kim</h3><p>Education Coordinator</p></div>
    </div>
</section>

<?php include 'footer.php'; ?>