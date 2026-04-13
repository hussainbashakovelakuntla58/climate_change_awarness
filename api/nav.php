<?php
// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['full_name'] ?? '';
?>
<nav class="navbar">
    <div class="nav-container">
        <div class="nav-logo">
            <a href="index.php">Climate Awareness</a>
        </div>
        <div class="nav-menu" id="navMenu">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="awareness.php">Awareness</a></li>
                <li><a href="action.php">Take Action</a></li>
                <li><a href="ai.php">AI Solutions</a></li>
                <li><a href="quiz.php">Quiz</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li class="auth-links">
                    <?php if ($isLoggedIn): ?>
                        <span style="color: #FFD700; margin-right: 1rem;">Welcome, <?php echo htmlspecialchars($userName); ?></span>
                        <a href="logout.php" class="login-btn">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="login-btn">Login</a>
                        <a href="signup.php" class="signup-btn">Sign Up</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
        <div class="nav-toggle" id="navToggle">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</nav>