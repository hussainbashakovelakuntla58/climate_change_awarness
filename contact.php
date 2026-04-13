<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Climate Awareness</title>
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

        /* Contact Page */
        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        .contact-info h2, .contact-form h2 {
            color: #8B0000;
            margin-bottom: 1.5rem;
        }

        .contact-detail {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            align-items: flex-start;
        }

        .contact-detail i {
            font-size: 1.5rem;
            color: #DC143C;
            margin-top: 0.2rem;
        }

        .contact-detail h3 {
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 0.2rem;
        }

        .contact-detail p {
            color: #666;
            font-size: 0.9rem;
        }

        .social-links {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
        }

        .social-links a {
            color: #8B0000;
            font-size: 1.5rem;
            transition: color 0.3s;
        }

        .social-links a:hover {
            color: #DC143C;
        }

        .contact-form input, .contact-form textarea {
            width: 100%;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95rem;
        }

        .contact-form input:focus, .contact-form textarea:focus {
            outline: none;
            border-color: #DC143C;
            box-shadow: 0 0 0 3px rgba(220,20,60,0.1);
        }

        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            transition: transform 0.3s, box-shadow 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #DC143C, #8B0000);
            color: white;
            border: 1px solid #FFD700;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #8B0000;
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        .newsletter {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #FFF8E7, #FFE4B5);
        }

        .newsletter h2 {
            color: #8B0000;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .newsletter p {
            color: #666;
            margin-bottom: 1.5rem;
        }

        .newsletter-form {
            max-width: 500px;
            margin: 2rem auto 0;
            display: flex;
            gap: 1rem;
        }

        .newsletter-form input {
            flex: 1;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 25px;
            font-size: 1rem;
        }

        .newsletter-form input:focus {
            outline: none;
            border-color: #DC143C;
        }

        /* Map Section */
        .map-section {
            padding: 2rem 2rem 4rem;
            text-align: center;
        }

        .map-section h2 {
            color: #8B0000;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .map-container {
            max-width: 1000px;
            margin: 0 auto;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border: 3px solid #FFD700;
        }

        .map-container iframe {
            width: 100%;
            height: 350px;
            display: block;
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
            
            .contact-container {
                grid-template-columns: 1fr;
                gap: 2rem;
                margin: 2rem auto;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .newsletter-form {
                flex-direction: column;
            }
            
            .map-container iframe {
                height: 250px;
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

<section class="page-header" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/3184298/pexels-photo-3184298.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <h1>Get in Touch</h1>
    <p>We'd love to hear from you! Join our climate action community</p>
</section>

<section class="contact-container">
    <div class="contact-info">
        <h2>Contact Information</h2>
        <div class="contact-detail">
            <i class="fas fa-envelope"></i>
            <div>
                <h3>Email</h3>
                <p>info@climateawareness.org</p>
                <p>support@climateawareness.org</p>
            </div>
        </div>
        <div class="contact-detail">
            <i class="fas fa-phone"></i>
            <div>
                <h3>Phone</h3>
                <p>+1 (555) 123-4567</p>
                <p>Mon-Fri, 9am-5pm EST</p>
            </div>
        </div>
        <div class="contact-detail">
            <i class="fas fa-map-marker-alt"></i>
            <div>
                <h3>Address</h3>
                <p>123 Climate Action St.<br>Eco City, CA 94105<br>United States</p>
            </div>
        </div>
        <div class="social-links">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
    </div>

    <div class="contact-form">
        <h2>Send Us a Message</h2>
        <form id="contactForm">
            <input type="text" id="contactName" placeholder="Your Name" required>
            <input type="email" id="contactEmail" placeholder="Email Address" required>
            <input type="text" id="contactSubject" placeholder="Subject">
            <textarea id="contactMessage" rows="5" placeholder="Your Message" required></textarea>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>
</section>

<!-- Location Map Section -->
<section class="map-section">
    <h2>Find Us Here</h2>
    <div class="map-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.019854325456!2d-122.41941848468157!3d37.77492977975884!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085809c6b8d5c6b%3A0x4b7c7f9c8c6d5c6b!2sSan%20Francisco%2C%20CA!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>

<section class="newsletter">
    <h2>Subscribe to Our Newsletter</h2>
    <p>Get weekly climate updates, action tips, and event notifications</p>
    <form class="newsletter-form" id="newsletterForm">
        <input type="email" id="newsletterEmail" placeholder="Your Email" required>
        <button type="submit" class="btn btn-secondary">Subscribe</button>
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

    // Contact form submission
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('contactName').value.trim();
            const email = document.getElementById('contactEmail').value.trim();
            const subject = document.getElementById('contactSubject').value.trim() || "No subject";
            const message = document.getElementById('contactMessage').value.trim();
            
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
            
            if (!message) {
                alert("Please enter your message.");
                return;
            }
            
            alert("Thank you " + name + "! Your message has been sent successfully. Our team will respond within 48 hours.");
            
            contactForm.reset();
        });
    }

    // Newsletter form submission
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('newsletterEmail').value.trim();
            
            if (!email) {
                alert("Please enter your email address.");
                return;
            }
            
            if (!email.includes('@') || !email.includes('.')) {
                alert("Please enter a valid email address.");
                return;
            }
            
            alert("Successfully subscribed! You'll receive weekly climate updates.");
            
            newsletterForm.reset();
        });
    }
</script>

</body>
</html>