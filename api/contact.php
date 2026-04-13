<?php require_once 'config.php';

$message_sent = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (!empty($name) && !empty($email) && !empty($message)) {
        $conn = getConnection();
        $user_id = $_SESSION['user_id'] ?? null;
        
        $stmt = $conn->prepare("INSERT INTO contact_messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $user_id, $name, $email, $subject, $message);
        
        if ($stmt->execute()) {
            $message_sent = true;
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Climate Awareness</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        .contact-container { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 1200px; margin: 4rem auto; padding: 0 2rem; }
        .contact-info h2, .contact-form h2 { color: #8B0000; margin-bottom: 1.5rem; }
        .contact-detail { display: flex; gap: 1rem; margin-bottom: 1.5rem; align-items: flex-start; }
        .contact-detail i { font-size: 1.5rem; color: #DC143C; }
        .social-links { margin-top: 2rem; display: flex; gap: 1rem; }
        .social-links a { color: #8B0000; font-size: 1.5rem; transition: color 0.3s; }
        .social-links a:hover { color: #DC143C; }
        .contact-form input, .contact-form textarea { width: 100%; padding: 1rem; margin-bottom: 1rem; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; }
        .btn-primary { background: linear-gradient(135deg, #DC143C, #8B0000); color: white; border: 1px solid #FFD700; padding: 1rem 2rem; border-radius: 50px; font-weight: 700; cursor: pointer; width: 100%; }
        .success-msg { background: #e8f5e9; color: #2e7d32; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center; }
        footer { text-align: center; padding: 2rem; background: linear-gradient(135deg, #8B0000, #DC143C); color: white; }
        @media (max-width: 768px) {
            .nav-menu { display: none; width: 100%; position: absolute; top: 100%; left: 0; background: linear-gradient(135deg, #8B0000, #DC143C); padding: 1rem; }
            .nav-menu.active { display: block; }
            .nav-menu ul { flex-direction: column; gap: 1rem; }
            .nav-toggle { display: block; }
            .contact-container { grid-template-columns: 1fr; }
        }
        @media (min-width: 769px) { .nav-menu { display: flex !important; } }
    </style>
</head>
<body>

<?php include 'nav.php'; ?>

<section class="page-header" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/3184298/pexels-photo-3184298.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <h1>Get in Touch</h1>
    <p>We'd love to hear from you! Join our climate action community</p>
</section>

<section class="contact-container">
    <div class="contact-info">
        <h2>Contact Information</h2>
        <div class="contact-detail"><i class="fas fa-envelope"></i><div><h3>Email</h3><p>info@climateawareness.org</p><p>support@climateawareness.org</p></div></div>
        <div class="contact-detail"><i class="fas fa-phone"></i><div><h3>Phone</h3><p>+1 (555) 123-4567</p><p>Mon-Fri, 9am-5pm EST</p></div></div>
        <div class="contact-detail"><i class="fas fa-map-marker-alt"></i><div><h3>Address</h3><p>123 Climate Action St.<br>Eco City, CA 94105<br>United States</p></div></div>
        <div class="social-links"><a href="#"><i class="fab fa-facebook"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-linkedin"></i></a></div>
    </div>
    <div class="contact-form">
        <h2>Send Us a Message</h2>
        <?php if ($message_sent): ?>
            <div class="success-msg">Thank you! Your message has been sent successfully.</div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="subject" placeholder="Subject">
            <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
            <button type="submit" class="btn-primary">Send Message</button>
        </form>
    </div>
</section>

<footer><p> 2024 Climate Awareness. All rights reserved. | Together for a sustainable future</p></footer>

<script>
    const toggleBtn = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    if (toggleBtn && navMenu) {
        toggleBtn.addEventListener('click', () => { navMenu.classList.toggle('active'); });
    }
</script>
</body>
</html>