<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Climate Quiz - Test Your Knowledge</title>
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

        /* Quiz Page */
        .quiz-container {
            max-width: 800px;
            margin: 4rem auto;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .quiz-question {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }

        .quiz-question h3 {
            color: #8B0000;
            font-size: 1.2rem;
            margin-bottom: 0.8rem;
        }

        .quiz-options {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .quiz-options label {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.4rem 0;
            font-size: 0.95rem;
            color: #333;
        }

        .quiz-options input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: #DC143C;
            cursor: pointer;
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

        #quiz-result {
            margin-top: 2rem;
            text-align: center;
            padding: 1rem;
            border-radius: 15px;
        }

        .result-card {
            background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
            padding: 1.5rem;
            border-radius: 15px;
        }

        .result-score {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #DC143C, #8B0000);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 0.5rem;
        }

        .result-feedback {
            font-size: 1rem;
            color: #333;
            margin-top: 0.5rem;
        }

        .reset-btn {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #8B0000;
            margin-top: 1rem;
            border: none;
        }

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
            
            .quiz-container {
                margin: 2rem 1rem;
                padding: 1.5rem;
            }
            
            .page-header h1 {
                font-size: 2rem;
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

<section class="page-header" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.pexels.com/photos/1162251/pexels-photo-1162251.jpeg?auto=compress&cs=tinysrgb&w=1600');">
    <h1>Climate Change Quiz</h1>
    <p>Test your knowledge and learn something new</p>
</section>

<section class="quiz-container">
    <div class="quiz-question">
        <h3>1. What percentage of global greenhouse gas emissions come from energy production?</h3>
        <div class="quiz-options">
            <label><input type="radio" name="q1" value="A"> A) 45%</label>
            <label><input type="radio" name="q1" value="B"> B) 60%</label>
            <label><input type="radio" name="q1" value="C"> C) 72%</label>
            <label><input type="radio" name="q1" value="D"> D) 85%</label>
        </div>
    </div>

    <div class="quiz-question">
        <h3>2. Which gas is the most abundant greenhouse gas in Earth's atmosphere?</h3>
        <div class="quiz-options">
            <label><input type="radio" name="q2" value="A"> A) Carbon Dioxide (CO₂)</label>
            <label><input type="radio" name="q2" value="B"> B) Methane (CH₄)</label>
            <label><input type="radio" name="q2" value="C"> C) Water Vapor (H₂O)</label>
            <label><input type="radio" name="q2" value="D"> D) Nitrous Oxide (N₂O)</label>
        </div>
    </div>

    <div class="quiz-question">
        <h3>3. How much has global sea level risen since 1880?</h3>
        <div class="quiz-options">
            <label><input type="radio" name="q3" value="A"> A) 4-5 inches (10-12 cm)</label>
            <label><input type="radio" name="q3" value="B"> B) 8-9 inches (20-23 cm)</label>
            <label><input type="radio" name="q3" value="C"> C) 12-15 inches (30-38 cm)</label>
            <label><input type="radio" name="q3" value="D"> D) 20+ inches (50+ cm)</label>
        </div>
    </div>

    <div class="quiz-question">
        <h3>4. What is the single most effective way to reduce your carbon footprint?</h3>
        <div class="quiz-options">
            <label><input type="radio" name="q4" value="A"> A) Recycling everything</label>
            <label><input type="radio" name="q4" value="B"> B) Going car-free or electric</label>
            <label><input type="radio" name="q4" value="C"> C) Planting trees</label>
            <label><input type="radio" name="q4" value="D"> D) Using LED bulbs</label>
        </div>
    </div>

    <div class="quiz-question">
        <h3>5. Which country is currently the largest emitter of CO₂?</h3>
        <div class="quiz-options">
            <label><input type="radio" name="q5" value="A"> A) United States</label>
            <label><input type="radio" name="q5" value="B"> B) India</label>
            <label><input type="radio" name="q5" value="C"> C) China</label>
            <label><input type="radio" name="q5" value="D"> D) Russia</label>
        </div>
    </div>

    <div style="text-align: center;">
        <button class="btn btn-primary" onclick="submitQuiz()">Submit Answers</button>
        <button class="btn reset-btn" onclick="resetQuiz()" style="display: none;" id="resetBtn">Take Quiz Again</button>
    </div>
    <div id="quiz-result"></div>
</section>

<footer>
    <p> 2024 Climate Awareness. All rights reserved. | Together for a sustainable future</p>
</footer>

<script>
    // Correct answers mapping
    const correctAnswers = {
        q1: 'C',    // 72%
        q2: 'C',    // Water Vapor
        q3: 'B',    // 8-9 inches (20-23 cm)
        q4: 'B',    // Going car-free or electric
        q5: 'C'     // China
    };

    // Educational feedback for each question
    const feedbackMessages = {
        q1: 'Energy production (electricity and heat) accounts for approximately 72% of global greenhouse gas emissions, making it the largest contributor.',
        q2: 'Water vapor is the most abundant greenhouse gas, but carbon dioxide is the primary driver of human-caused climate change due to its long atmospheric lifetime.',
        q3: 'Global sea level has risen about 8-9 inches (20-23 cm) since 1880, with the rate accelerating in recent decades due to ice melt and thermal expansion.',
        q4: 'Transportation is a major carbon source. Going car-free, using public transit, or switching to electric vehicles has the single largest individual impact on reducing your carbon footprint.',
        q5: 'China is currently the world\'s largest CO₂ emitter, though the United States and India are also significant contributors. Per capita emissions tell a different story.'
    };

    let quizSubmitted = false;

    function submitQuiz() {
        if (quizSubmitted) {
            alert("You have already taken the quiz. Click 'Take Quiz Again' to retry.");
            return;
        }

        let score = 0;
        let results = [];

        // Check each question
        for (let i = 1; i <= 5; i++) {
            const questionName = 'q' + i;
            const selectedOption = document.querySelector(`input[name="${questionName}"]:checked`);
            const isCorrect = selectedOption && selectedOption.value === correctAnswers[questionName];
            
            if (isCorrect) {
                score++;
                results.push({ question: i, correct: true, message: feedbackMessages[questionName] });
            } else {
                results.push({ question: i, correct: false, message: feedbackMessages[questionName] });
            }
        }

        // Calculate percentage
        const percentage = (score / 5) * 100;
        
        // Generate result HTML
        let resultHTML = `<div class="result-card">
                            <div class="result-score">Your Score: ${score}/5 (${percentage}%)</div>`;
        
        if (percentage === 100) {
            resultHTML += `<div class="result-feedback"> Perfect! You're a climate expert. Keep spreading awareness.</div>`;
        } else if (percentage >= 80) {
            resultHTML += `<div class="result-feedback"> Excellent! You have strong climate knowledge.</div>`;
        } else if (percentage >= 60) {
            resultHTML += `<div class="result-feedback"> Good job! A little more learning will make you an expert.</div>`;
        } else {
            resultHTML += `<div class="result-feedback"> Good attempt! Use the feedback below to learn more about climate change.</div>`;
        }
        
        resultHTML += `<div style="margin-top: 1rem; text-align: left; border-top: 1px solid #ddd; padding-top: 1rem;">
                        <h4 style="color: #8B0000; margin-bottom: 0.5rem;">Learning Corner</h4>`;
        
        // Add feedback for each question
        for (let i = 0; i < results.length; i++) {
            const res = results[i];
            const correctMark = res.correct ? '✓' : '✗';
            const color = res.correct ? '#2e7d32' : '#c62828';
            resultHTML += `<p style="margin: 0.8rem 0; border-left: 3px solid ${color}; padding-left: 0.8rem;">
                            <strong style="color: ${color};">Question ${res.question} ${correctMark}</strong><br>
                            <span style="font-size: 0.9rem; color: #555;">${res.message}</span>
                           </p>`;
        }
        
        resultHTML += `</div></div>`;
        
        const resultDiv = document.getElementById('quiz-result');
        resultDiv.innerHTML = resultHTML;
        
        // Disable all radio buttons after submission
        const allRadios = document.querySelectorAll('input[type="radio"]');
        allRadios.forEach(radio => {
            radio.disabled = true;
        });
        
        // Show reset button
        const resetBtn = document.getElementById('resetBtn');
        if (resetBtn) {
            resetBtn.style.display = 'inline-block';
        }
        
        quizSubmitted = true;
        
        // Scroll to results
        resultDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function resetQuiz() {
        // Clear all radio selections
        const allRadios = document.querySelectorAll('input[type="radio"]');
        allRadios.forEach(radio => {
            radio.checked = false;
            radio.disabled = false;
        });
        
        // Clear result div
        const resultDiv = document.getElementById('quiz-result');
        resultDiv.innerHTML = '';
        
        // Hide reset button
        const resetBtn = document.getElementById('resetBtn');
        if (resetBtn) {
            resetBtn.style.display = 'none';
        }
        
        quizSubmitted = false;
        
        // Scroll to top of quiz
        const quizContainer = document.querySelector('.quiz-container');
        if (quizContainer) {
            quizContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        
        // Show confirmation
        alert("Quiz reset. You can now take the quiz again!");
    }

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