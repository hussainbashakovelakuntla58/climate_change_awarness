<?php require_once 'config.php';

// Handle pledge submission
$pledge_success = false;
$pledge_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pledge_submit'])) {
    $pledge_name = trim($_POST['pledge_name'] ?? '');
    $pledge_email = trim($_POST['pledge_email'] ?? '');
    $pledge_action = $_POST['pledge_action'] ?? '';
    
    if (empty($pledge_name) || empty($pledge_email) || empty($pledge_action)) {
        $pledge_error = "Please fill in all fields to take the pledge";
    } elseif (!filter_var($pledge_email, FILTER_VALIDATE_EMAIL)) {
        $pledge_error = "Please enter a valid email address";
    } else {
        $conn = getConnection();
        $user_id = $_SESSION['user_id'] ?? null;
        
        // Get the pledge text
        $pledge_text = "";
        switch($pledge_action) {
            case 'reduce_energy':
                $pledge_text = "I will reduce my energy consumption by 20%";
                break;
            case 'sustainable_transport':
                $pledge_text = "I will adopt sustainable transportation (walk, bike, public transit)";
                break;
            case 'plant_based':
                $pledge_text = "I will adopt plant-based meals and reduce meat consumption";
                break;
            case 'advocate':
                $pledge_text = "I will advocate for climate action in my community";
                break;
            default:
                $pledge_text = "I will take action against climate change";
        }
        
        $stmt = $conn->prepare("INSERT INTO climate_pledges (user_id, pledge_type, pledge_text) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $pledge_action, $pledge_text);
        
        if ($stmt->execute()) {
            $pledge_success = true;
        } else {
            $pledge_error = "Failed to save pledge. Please try again.";
        }
        $stmt->close();
        $conn->close();
    }
}

// Get total pledge count from database
$total_pledges = 0;
$conn = getConnection();
$result = $conn->query("SELECT COUNT(*) as count FROM climate_pledges");
if ($result) {
    $row = $result->fetch_assoc();
    $total_pledges = $row['count'];
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Action - Climate Awareness</title>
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
        
        /* Pledge Counter */
        .pledge-counter { background: linear-gradient(135deg, #FFF8E7, #FFE4B5); padding: 2rem; text-align: center; border-bottom: 2px solid #FFD700; }
        .counter-number { font-size: 3rem; font-weight: 800; background: linear-gradient(135deg, #DC143C, #8B0000); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .counter-label { color: #8B0000; font-size: 1.1rem; margin-top: 0.5rem; }
        
        /* Action Categories */
        .action-categories { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; max-width: 1200px; margin: 4rem auto; padding: 0 2rem; }
        .action-category { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: transform 0.3s; border-bottom: 4px solid #FFD700; }
        .action-category:hover { transform: translateY(-5px); }
        .action-category i { font-size: 2.5rem; background: linear-gradient(135deg, #DC143C, #8B0000); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 1rem; }
        .action-category h3 { color: #8B0000; font-size: 1.3rem; margin-bottom: 1rem; }
        .action-category ul { margin: 1rem 0 1rem 1.5rem; color: #555; }
        .action-category li { margin: 0.5rem 0; }
        .impact-meter { margin-top: 1rem; background: #FFF8E7; display: inline-block; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: bold; color: #8B0000; }
        
        /* Pledge Section */
        .pledge-section { background: linear-gradient(135deg, #8B0000, #DC143C); color: white; text-align: center; padding: 4rem 2rem; }
        .pledge-section h2 { font-size: 2rem; margin-bottom: 0.5rem; }
        .pledge-section p { margin-bottom: 1.5rem; opacity: 0.9; }
        .pledge-form { max-width: 500px; margin: 2rem auto 0; display: flex; flex-direction: column; gap: 1rem; }
        .pledge-form input, .pledge-form select { padding: 1rem; border: none; border-radius: 25px; font-size: 1rem; font-family: 'Inter', sans-serif; }
        .pledge-form input:focus, .pledge-form select:focus { outline: none; box-shadow: 0 0 0 3px rgba(255,215,0,0.5); }
        .btn-primary { background: linear-gradient(135deg, #FFD700, #FFA500); color: #8B0000; border: none; padding: 1rem; font-size: 1rem; font-weight: 700; border-radius: 50px; cursor: pointer; transition: transform 0.3s; text-transform: uppercase; letter-spacing: 1px; }
        .btn-primary:hover { transform: translateY(-2px); background: linear-gradient(135deg, #FFEA00, #FFB300); }
        .success-msg { background: #e8f5e9; color: #2e7d32; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center; }
        .error-msg { background: #ffebee; color: #c62828; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center; }
        
        /* Tips Section */
        .tips-section { padding: 4rem 2rem; background: white; text-align: center; }
        .tips-section h2 { color: #8B0000; font-size: 2rem; margin-bottom: 2rem; }
        .tips-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; max-width: 1000px; margin: 0 auto; }
        .tip-card { background: linear-gradient(135deg, #f5f5f5, #e0e0e0); padding: 2rem; border-radius: 15px; transition: transform 0.3s; border: 1px solid #FFD700; }
        .tip-card:hover { transform: translateY(-5px); }
        .tip-card i { font-size: 2rem; background: linear-gradient(135deg, #DC143C, #8B0000); -webkit-background-clip: text; background-clip: text; color: transparent; margin-bottom: 1rem; }
        .tip-card h3 { color: #8B0000; margin-bottom: 0.5rem; }
        .tip-card p { color: #666; font-size: 0.9rem; }
        
        /* Footer */
        footer { text-align: center; padding: 2rem; background: linear-gradient(135deg, #8B0000, #DC143C); color: white; }
        
        @media (max-width: 768px) {
            .nav-menu { display: none; width: 100%; position: absolute; top: 100%; left: 0; background: linear-gradient(135deg, #8B0000, #DC143C); padding: 1rem; }
            .nav-menu.active { display: block; }
            .nav-menu ul { flex-direction: column; gap: 1rem; }
            .nav-toggle { display: block; }
            .page-header h1 { font-size: 2rem; }
            .counter-number { font-size: 2rem; }
        }
        @media (min-width: 769px) { .nav-menu { display: flex !important; } }
    </style>
</head>
<body>

<?php include 'nav.php'; ?>

<section class="page-header" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/4101555/pexels-photo-4101555.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <h1>Take Climate Action Today</h1>
    <p>Every choice matters. Here's how you can make a difference</p>
</section>

<!-- Pledge Counter -->
<section class="pledge-counter">
    <div class="counter-number"><?php echo number_format($total_pledges); ?>+</div>
    <div class="counter-label">Climate Pledges Taken by Our Community</div>
</section>

<!-- Action Categories -->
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

<!-- Tips Section -->
<section class="tips-section">
    <h2>Daily Action Tips</h2>
    <div class="tips-grid">
        <div class="tip-card">
            <i class="fas fa-lightbulb"></i>
            <h3>Energy Saving</h3>
            <p>Unplug electronics when not in use. Standby power can account for 10% of your electricity bill.</p>
        </div>
        <div class="tip-card">
            <i class="fas fa-water"></i>
            <h3>Water Conservation</h3>
            <p>Take shorter showers and fix leaks. A dripping tap can waste 15 liters of water per day.</p>
        </div>
        <div class="tip-card">
            <i class="fas fa-shopping-bag"></i>
            <h3>Shopping Wisely</h3>
            <p>Bring reusable bags, buy second-hand, and choose products with minimal packaging.</p>
        </div>
        <div class="tip-card">
            <i class="fas fa-leaf"></i>
            <h3>Plant Trees</h3>
            <p>A single tree can absorb up to 22 kg of CO2 per year. Join local tree-planting events.</p>
        </div>
    </div>
</section>

<!-- Pledge Section -->
<section class="pledge-section">
    <h2>Take the Climate Pledge</h2>
    <p>Join <?php echo number_format($total_pledges); ?>+ others committed to reducing their carbon footprint</p>
    
    <?php if ($pledge_success): ?>
        <div class="success-msg">Thank you for taking the pledge! Together we can make a difference.</div>
    <?php endif; ?>
    <?php if ($pledge_error): ?>
        <div class="error-msg"><?php echo $pledge_error; ?></div>
    <?php endif; ?>
    
    <form class="pledge-form" method="POST" action="">
        <input type="text" name="pledge_name" placeholder="Your Name" required>
        <input type="email" name="pledge_email" placeholder="Email Address" required>
        <select name="pledge_action" required>
            <option value="">Select Your Pledge</option>
            <option value="reduce_energy">I will reduce my energy use</option>
            <option value="sustainable_transport">I will adopt sustainable transportation</option>
            <option value="plant_based">I will change my diet (plant-based meals)</option>
            <option value="advocate">I will advocate for climate action</option>
        </select>
        <button type="submit" name="pledge_submit" class="btn-primary">Take the Pledge</button>
    </form>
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
</script>
</body>
</html>