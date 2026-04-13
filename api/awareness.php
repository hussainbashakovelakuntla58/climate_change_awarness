<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Climate Awareness - Educational Resources</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #fafafa; }
        
        /* Navbar Styles */
        .navbar { background: linear-gradient(135deg, #8B0000 0%, #DC143C 50%, #8B0000 100%); padding: 1rem 0; position: sticky; top: 0; z-index: 1000; border-bottom: 2px solid #FFD700; }
        .nav-container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .nav-logo a { color: #FFD700; text-decoration: none; font-size: 1.5rem; font-weight: 800; text-transform: uppercase; }
        .nav-menu ul { display: flex; list-style: none; gap: 2rem; align-items: center; }
        .nav-menu a { color: #FFD700; text-decoration: none; font-weight: 600; text-transform: uppercase; font-size: 0.9rem; }
        .nav-menu a:hover { color: #FFFFFF; text-shadow: 0 0 8px rgba(255,215,0,0.8); }
        .auth-links { display: flex; gap: 1rem; }
        .login-btn, .signup-btn { padding: 0.5rem 1.2rem; border-radius: 25px; font-weight: 700; }
        .login-btn { background: transparent; border: 1px solid #FFD700; color: #FFD700; }
        .signup-btn { background: linear-gradient(135deg, #FFD700, #FFA500); border: none; color: #8B0000; }
        .nav-toggle { display: none; color: #FFD700; font-size: 1.5rem; cursor: pointer; }
        
        /* Page Header */
        .page-header { background-size: cover; background-position: center; color: white; text-align: center; padding: 6rem 2rem; position: relative; }
        .page-header::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(139,0,0,0.4); }
        .page-header h1, .page-header p { position: relative; z-index: 1; }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 1rem; }
        
        /* Awareness Grid */
        .awareness-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; max-width: 1200px; margin: 4rem auto; padding: 0 2rem; }
        .awareness-card { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: transform 0.3s; border-bottom: 4px solid #FFD700; }
        .awareness-card:hover { transform: translateY(-5px); }
        .awareness-card i { font-size: 2.5rem; background: linear-gradient(135deg, #DC143C, #8B0000); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 1rem; }
        .awareness-card h3 { color: #8B0000; font-size: 1.3rem; margin-bottom: 1rem; }
        .awareness-card p { color: #555; margin-bottom: 1rem; line-height: 1.6; }
        .awareness-card ul { margin-left: 1.5rem; color: #555; }
        .awareness-card li { margin: 0.5rem 0; }
        .key-fact { background: #FFF8E7; padding: 0.8rem; margin-top: 1rem; border-left: 3px solid #FFD700; border-radius: 8px; font-size: 0.9rem; color: #8B0000; font-weight: 500; }
        
        /* Video Section */
        .video-section { text-align: center; padding: 4rem 2rem; background: linear-gradient(135deg, #f5f5f5, #e0e0e0); }
        .video-section h2 { color: #8B0000; font-size: 2rem; margin-bottom: 2rem; }
        .video-container { max-width: 800px; margin: 0 auto; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2); border: 3px solid #FFD700; }
        .video-container iframe { width: 100%; height: 450px; display: block; }
        
        /* Resources Section */
        .resources-section { padding: 4rem 2rem; background: white; text-align: center; }
        .resources-section h2 { color: #8B0000; font-size: 2rem; margin-bottom: 2rem; }
        .resources-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; max-width: 1000px; margin: 0 auto; }
        .resource-card { background: linear-gradient(135deg, #FFF8E7, #FFE4B5); padding: 2rem; border-radius: 15px; transition: transform 0.3s; border: 1px solid #FFD700; }
        .resource-card:hover { transform: translateY(-5px); }
        .resource-card i { font-size: 2rem; background: linear-gradient(135deg, #DC143C, #8B0000); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 1rem; }
        .resource-card h3 { color: #8B0000; margin-bottom: 0.5rem; }
        .resource-card p { color: #666; font-size: 0.9rem; margin-bottom: 1rem; }
        .btn-download { display: inline-block; padding: 0.5rem 1.5rem; background: linear-gradient(135deg, #DC143C, #8B0000); color: white; text-decoration: none; border-radius: 25px; font-size: 0.8rem; font-weight: 600; transition: transform 0.3s; border: none; cursor: pointer; }
        .btn-download:hover { transform: translateY(-2px); }
        
        /* Footer */
        footer { text-align: center; padding: 2rem; background: linear-gradient(135deg, #8B0000, #DC143C); color: white; margin-top: 0; }
        
        @media (max-width: 768px) {
            .nav-menu { display: none; width: 100%; position: absolute; top: 100%; left: 0; background: linear-gradient(135deg, #8B0000, #DC143C); padding: 1rem; }
            .nav-menu.active { display: block; }
            .nav-menu ul { flex-direction: column; gap: 1rem; }
            .nav-toggle { display: block; }
            .page-header h1 { font-size: 2rem; }
            .video-container iframe { height: 250px; }
            .awareness-grid { margin: 2rem auto; }
        }
        @media (min-width: 769px) { .nav-menu { display: flex !important; } }
    </style>
</head>
<body>

<?php include 'nav.php'; ?>

<section class="page-header" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/2387873/pexels-photo-2387873.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <h1>Climate Change Awareness</h1>
    <p>Understanding the science behind the crisis</p>
</section>

<section class="awareness-grid">
    <div class="awareness-card">
        <i class="fas fa-chart-line"></i>
        <h3>The Science of Climate Change</h3>
        <p>Human activities have increased CO2 levels by 48% since the Industrial Revolution. The greenhouse effect traps heat, causing global temperatures to rise at unprecedented rates.</p>
        <div class="key-fact">Key Fact: 2016-2024 were the warmest years on record</div>
    </div>

    <div class="awareness-card">
        <i class="fas fa-industry"></i>
        <h3>Carbon Emissions Sources</h3>
        <ul>
            <li>Energy production: 72% of global emissions</li>
            <li>Agriculture: 11% (methane from livestock)</li>
            <li>Transportation: 14% (road, air, shipping)</li>
            <li>Industrial processes: 6% (cement, chemicals)</li>
        </ul>
    </div>

    <div class="awareness-card">
        <i class="fas fa-globe-americas"></i>
        <h3>Impacts We're Already Seeing</h3>
        <ul>
            <li>More frequent and intense wildfires</li>
            <li>Stronger hurricanes and cyclones</li>
            <li>Prolonged droughts in many regions</li>
            <li>Coral reef bleaching (50% of Great Barrier Reef affected)</li>
            <li>Sea level rise threatening coastal cities</li>
        </ul>
    </div>

    <div class="awareness-card">
        <i class="fas fa-chart-pie"></i>
        <h3>Solutions That Work</h3>
        <ul>
            <li>Renewable energy (solar, wind, hydro)</li>
            <li>Electric vehicles and public transit</li>
            <li>Reforestation and afforestation</li>
            <li>Circular economy and waste reduction</li>
            <li>Carbon capture technologies</li>
        </ul>
    </div>

    <div class="awareness-card">
        <i class="fas fa-temperature-low"></i>
        <h3>Global Temperature Rise</h3>
        <p>The Earth's average temperature has risen by 1.2°C since pre-industrial times. The Paris Agreement aims to limit warming to 1.5°C to avoid catastrophic impacts.</p>
        <div class="key-fact">Key Fact: 2023 was the hottest year on record globally</div>
    </div>

    <div class="awareness-card">
        <i class="fas fa-water"></i>
        <h3>Ocean Acidification</h3>
        <p>The ocean has absorbed about 30% of the CO2 released by humans, causing ocean acidification. This harms marine life, especially shellfish and coral reefs.</p>
        <div class="key-fact">Key Fact: Ocean acidity has increased by 30% since Industrial Revolution</div>
    </div>
</section>

<section class="video-section">
    <h2>Watch: Understanding Climate Change in 5 Minutes</h2>
    <div class="video-container">
        <iframe src="https://www.youtube.com/embed/G4H1N_yXBiA" title="Climate Change Explained" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
</section>

<section class="resources-section">
    <h2>Free Educational Resources</h2>
    <div class="resources-grid">
        <div class="resource-card">
            <i class="fas fa-file-pdf"></i>
            <h3>Climate Science Guide</h3>
            <p>Complete PDF guide covering climate science basics, causes, and solutions.</p>
            <button class="btn-download" onclick="alert('Download started: Climate Science Guide')">Download PDF</button>
        </div>
        <div class="resource-card">
            <i class="fas fa-chalkboard-user"></i>
            <h3>Lesson Plans</h3>
            <p>Ready-to-use materials for educators teaching climate change to students.</p>
            <button class="btn-download" onclick="alert('Download started: Lesson Plans')">Download Now</button>
        </div>
        <div class="resource-card">
            <i class="fas fa-chart-simple"></i>
            <h3>Infographic Pack</h3>
            <p>Visual data on climate impacts, emissions, and solutions in easy-to-share format.</p>
            <button class="btn-download" onclick="alert('Download started: Infographic Pack')">Download Now</button>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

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