<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI for Climate - Climate Awareness</title>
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
        
        /* AI Intro Section */
        .ai-intro { padding: 4rem 2rem; background: white; text-align: center; }
        .ai-intro-content { max-width: 800px; margin: 0 auto; }
        .ai-intro-content h2 { font-size: 2rem; color: #8B0000; margin-bottom: 1rem; }
        .ai-intro-content p { color: #555; font-size: 1.1rem; line-height: 1.7; }
        
        /* AI Applications */
        .ai-applications { padding: 4rem 2rem; background: linear-gradient(135deg, #f5f5f5, #e0e0e0); text-align: center; }
        .ai-applications h2 { font-size: 2rem; color: #8B0000; margin-bottom: 2.5rem; }
        .ai-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto; }
        .ai-card { background: white; padding: 2rem; border-radius: 15px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: transform 0.3s; border-bottom: 4px solid #FFD700; }
        .ai-card:hover { transform: translateY(-5px); }
        .ai-card i { font-size: 3rem; background: linear-gradient(135deg, #DC143C, #8B0000); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 1rem; }
        .ai-card h3 { color: #8B0000; font-size: 1.3rem; margin-bottom: 0.8rem; }
        .ai-card p { color: #666; margin-bottom: 1rem; font-size: 0.95rem; }
        .ai-stats { display: inline-block; background: #FFF8E7; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: #8B0000; }
        
        /* AI Impact Section */
        .ai-impact { padding: 4rem 2rem; background: linear-gradient(135deg, #8B0000, #DC143C); color: white; text-align: center; }
        .ai-impact h2 { font-size: 2rem; margin-bottom: 2.5rem; }
        .impact-stats { display: flex; flex-wrap: wrap; justify-content: center; gap: 3rem; max-width: 1000px; margin: 0 auto; }
        .impact-stat { text-align: center; min-width: 200px; }
        .impact-number { font-size: 2.8rem; font-weight: 800; color: #FFD700; margin-bottom: 0.5rem; }
        .impact-stat p { font-size: 0.9rem; opacity: 0.95; }
        
        /* AI Future Section */
        .ai-future { padding: 4rem 2rem; background: white; text-align: center; }
        .ai-future h2 { font-size: 2rem; color: #8B0000; margin-bottom: 2.5rem; }
        .future-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; max-width: 1000px; margin: 0 auto; }
        .future-card { background: linear-gradient(135deg, #FFF8E7, #FFE4B5); padding: 2rem; border-radius: 15px; transition: transform 0.3s; border: 1px solid #FFD700; }
        .future-card:hover { transform: translateY(-5px); }
        .future-card i { font-size: 2.5rem; background: linear-gradient(135deg, #DC143C, #8B0000); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 1rem; }
        .future-card h3 { color: #8B0000; font-size: 1.2rem; margin-bottom: 0.5rem; }
        .future-card p { color: #555; font-size: 0.9rem; }
        
        /* AI Demo Section */
        .ai-demo { padding: 4rem 2rem; background: linear-gradient(135deg, #f5f5f5, #e0e0e0); text-align: center; }
        .ai-demo h2 { color: #8B0000; font-size: 2rem; margin-bottom: 1rem; }
        .ai-demo p { color: #666; margin-bottom: 2rem; }
        .demo-container { max-width: 600px; margin: 0 auto; background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: 1px solid #FFD700; }
        .demo-input { width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 10px; font-size: 1rem; margin-bottom: 1rem; font-family: inherit; }
        .demo-btn { background: linear-gradient(135deg, #DC143C, #8B0000); color: white; border: none; padding: 0.8rem 2rem; border-radius: 50px; font-weight: 700; cursor: pointer; transition: transform 0.3s; }
        .demo-btn:hover { transform: translateY(-2px); }
        .demo-result { margin-top: 1.5rem; padding: 1rem; background: #FFF8E7; border-radius: 10px; display: none; }
        .demo-result p { margin: 0; color: #8B0000; font-weight: 500; }
        
        /* CTA Section */
        .ai-cta { background: linear-gradient(135deg, #f5f5f5, #e0e0e0); text-align: center; padding: 4rem 2rem; }
        .ai-cta h2 { font-size: 2rem; color: #8B0000; margin-bottom: 0.5rem; }
        .ai-cta p { color: #555; margin-bottom: 1.5rem; }
        .btn { display: inline-block; padding: 1rem 2rem; text-decoration: none; border-radius: 50px; font-weight: 700; margin: 0 0.5rem; transition: transform 0.3s; }
        .btn-primary { background: linear-gradient(135deg, #DC143C, #8B0000); color: white; border: 1px solid #FFD700; }
        .btn-secondary { background: linear-gradient(135deg, #FFD700, #FFA500); color: #8B0000; }
        .btn:hover { transform: translateY(-3px); }
        
        /* Footer */
        footer { text-align: center; padding: 2rem; background: linear-gradient(135deg, #8B0000, #DC143C); color: white; }
        
        @media (max-width: 768px) {
            .nav-menu { display: none; width: 100%; position: absolute; top: 100%; left: 0; background: linear-gradient(135deg, #8B0000, #DC143C); padding: 1rem; }
            .nav-menu.active { display: block; }
            .nav-menu ul { flex-direction: column; gap: 1rem; }
            .nav-toggle { display: block; }
            .page-header h1 { font-size: 2rem; }
            .impact-stats { gap: 1.5rem; }
            .impact-number { font-size: 2rem; }
        }
        @media (min-width: 769px) { .nav-menu { display: flex !important; } }
    </style>
</head>
<body>

<?php include 'nav.php'; ?>

<section class="page-header" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <h1>AI for Climate Action</h1>
    <p>How Artificial Intelligence is helping fight climate change</p>
</section>

<section class="ai-intro">
    <div class="ai-intro-content">
        <h2>The Power of AI in Climate Solutions</h2>
        <p>Artificial Intelligence is revolutionizing how we understand, predict, and combat climate change. From optimizing renewable energy grids to monitoring deforestation in real-time, AI technologies are providing unprecedented tools for environmental protection.</p>
    </div>
</section>

<section class="ai-applications">
    <h2>AI Climate Applications</h2>
    <div class="ai-grid">
        <div class="ai-card">
            <i class="fas fa-cloud-sun-rain"></i>
            <h3>Climate Prediction</h3>
            <p>AI models analyze vast amounts of climate data to predict weather patterns, extreme events, and long-term climate trends with remarkable accuracy.</p>
            <div class="ai-stats">Accuracy: 94%</div>
        </div>
        <div class="ai-card">
            <i class="fas fa-solar-panel"></i>
            <h3>Energy Optimization</h3>
            <p>Machine learning algorithms optimize renewable energy production, grid distribution, and reduce energy waste in buildings and industries.</p>
            <div class="ai-stats">Energy Saved: 30%</div>
        </div>
        <div class="ai-card">
            <i class="fas fa-tree"></i>
            <h3>Forest Monitoring</h3>
            <p>Satellite imagery combined with AI detects illegal logging, monitors reforestation efforts, and tracks biodiversity changes in real-time.</p>
            <div class="ai-stats">Coverage: 98% of forests</div>
        </div>
        <div class="ai-card">
            <i class="fas fa-recycle"></i>
            <h3>Waste Management</h3>
            <p>AI-powered sorting systems improve recycling efficiency and reduce contamination in waste streams.</p>
            <div class="ai-stats">Efficiency: +45%</div>
        </div>
        <div class="ai-card">
            <i class="fas fa-car"></i>
            <h3>Smart Transportation</h3>
            <p>AI optimizes traffic flow, reduces emissions, and accelerates the transition to autonomous electric vehicles.</p>
            <div class="ai-stats">Emissions Cut: 25%</div>
        </div>
        <div class="ai-card">
            <i class="fas fa-tint"></i>
            <h3>Water Conservation</h3>
            <p>Intelligent systems detect leaks, optimize irrigation, and predict water scarcity risks using AI analytics.</p>
            <div class="ai-stats">Water Saved: 40%</div>
        </div>
    </div>
</section>

<section class="ai-impact">
    <h2>AI Impact Metrics</h2>
    <div class="impact-stats">
        <div class="impact-stat">
            <div class="impact-number">2.5B</div>
            <p>Metric tons of CO2 reduced through AI optimization</p>
        </div>
        <div class="impact-stat">
            <div class="impact-number">80%</div>
            <p>Faster climate disaster response times</p>
        </div>
        <div class="impact-stat">
            <div class="impact-number">15M</div>
            <p>Trees protected via AI monitoring systems</p>
        </div>
    </div>
</section>

<section class="ai-demo">
    <h2>Try Our AI Carbon Calculator</h2>
    <p>Enter your daily energy usage to get an estimated carbon footprint</p>
    <div class="demo-container">
        <input type="number" id="energyUsage" class="demo-input" placeholder="Enter daily electricity usage (kWh)" value="10">
        <button class="demo-btn" onclick="calculateCarbon()">Calculate Footprint</button>
        <div id="demoResult" class="demo-result">
            <p id="resultText"></p>
        </div>
    </div>
</section>

<section class="ai-future">
    <h2>The Future of AI in Climate Action</h2>
    <div class="future-grid">
        <div class="future-card">
            <i class="fas fa-microchip"></i>
            <h3>Carbon Capture AI</h3>
            <p>Developing AI systems to optimize direct air capture technology and accelerate carbon removal.</p>
        </div>
        <div class="future-card">
            <i class="fas fa-dna"></i>
            <h3>Climate-Resilient Crops</h3>
            <p>Using machine learning to breed crops that can withstand extreme weather conditions.</p>
        </div>
        <div class="future-card">
            <i class="fas fa-chart-line"></i>
            <h3>Real-Time Carbon Pricing</h3>
            <p>AI-driven markets that accurately price carbon emissions and incentivize reduction.</p>
        </div>
    </div>
</section>

<section class="ai-cta">
    <h2>Join the AI Climate Revolution</h2>
    <p>Be part of the solution. Learn how you can contribute to AI-powered climate initiatives.</p>
    <a href="contact.php" class="btn btn-primary">Get Involved</a>
    <a href="awareness.php" class="btn btn-secondary">Learn More</a>
</section>

<?php include 'footer.php'; ?>

<script>
    // Mobile menu toggle
    const toggleBtn = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    if (toggleBtn && navMenu) {
        toggleBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    }
    
    // AI Carbon Calculator Demo
    function calculateCarbon() {
        const energyUsage = document.getElementById('energyUsage').value;
        const resultDiv = document.getElementById('demoResult');
        const resultText = document.getElementById('resultText');
        
        if (energyUsage && energyUsage > 0) {
            // Simple calculation: 0.5 kg CO2 per kWh (average grid emission factor)
            const carbonKg = (energyUsage * 0.5).toFixed(2);
            const carbonLbs = (carbonKg * 2.20462).toFixed(2);
            
            resultText.innerHTML = `Your daily carbon footprint: ${carbonKg} kg (${carbonLbs} lbs) CO2<br>
                                   <small>AI suggests: Switch to renewable energy or reduce usage by 20% to save ${(carbonKg * 0.2).toFixed(2)} kg daily.</small>`;
            resultDiv.style.display = 'block';
        } else {
            resultText.innerHTML = 'Please enter a valid energy usage value.';
            resultDiv.style.display = 'block';
        }
    }
</script>
</body>
</html>