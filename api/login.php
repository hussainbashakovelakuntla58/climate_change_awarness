<?php require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT user_id, full_name, email, password_hash, role FROM users WHERE email = ? AND is_active = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['logged_in'] = true;
                
                // Update last login
                $updateStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
                $updateStmt->bind_param("i", $user['user_id']);
                $updateStmt->execute();
                $updateStmt->close();
                
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid email or password";
            }
        } else {
            $error = "Invalid email or password";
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
    <title>Login - Climate Awareness</title>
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
        .auth-wrapper { min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 4rem 1.5rem; background: linear-gradient(135deg, rgba(139,0,0,0.85), rgba(220,20,60,0.8)), url('https://images.pexels.com/photos/414174/pexels-photo-414174.jpeg?auto=compress&cs=tinysrgb&w=1600'); background-size: cover; }
        .auth-container { max-width: 460px; width: 100%; }
        .auth-box { background: rgba(255,255,255,0.97); border-radius: 32px; padding: 2.5rem 2rem; box-shadow: 0 25px 45px rgba(0,0,0,0.25); border: 1px solid rgba(255,215,0,0.4); }
        .auth-box h2 { font-size: 2rem; font-weight: 800; color: #8B0000; text-align: center; margin-bottom: 0.5rem; }
        .auth-box > p { text-align: center; color: #666; margin-bottom: 1.8rem; }
        .input-group { display: flex; align-items: center; background: #f8f8f8; border-radius: 60px; margin-bottom: 1.2rem; padding: 0.2rem 1rem; border: 1px solid #ddd; }
        .input-group i { color: #DC143C; margin-right: 0.8rem; }
        .input-group input { width: 100%; padding: 0.9rem 0; border: none; background: transparent; font-size: 1rem; outline: none; }
        .auth-options { display: flex; justify-content: space-between; margin: 1rem 0 1.6rem; font-size: 0.85rem; }
        .auth-options a { color: #DC143C; text-decoration: none; }
        .btn-primary { width: 100%; background: linear-gradient(135deg, #DC143C, #8B0000); color: white; border: none; padding: 0.9rem; border-radius: 60px; font-weight: 700; cursor: pointer; text-transform: uppercase; }
        .auth-link { text-align: center; margin-top: 1.8rem; font-size: 0.9rem; }
        .auth-link a { color: #DC143C; text-decoration: none; font-weight: 600; }
        .error-msg { background: #ffebee; color: #c62828; padding: 0.8rem; border-radius: 10px; margin-bottom: 1rem; text-align: center; }
        footer { text-align: center; padding: 2rem; background: linear-gradient(135deg, #8B0000, #DC143C); color: white; }
        @media (max-width: 768px) {
            .nav-menu { display: none; width: 100%; position: absolute; top: 100%; left: 0; background: linear-gradient(135deg, #8B0000, #DC143C); padding: 1rem; }
            .nav-menu.active { display: block; }
            .nav-menu ul { flex-direction: column; gap: 1rem; }
            .nav-toggle { display: block; }
        }
        @media (min-width: 769px) { .nav-menu { display: flex !important; } }
    </style>
</head>
<body>

<?php include 'nav.php'; ?>

<div class="auth-wrapper">
    <div class="auth-container">
        <div class="auth-box">
            <h2>Welcome Back</h2>
            <p>Login to access your climate action dashboard</p>
            <?php if (isset($error)): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="auth-options">
                    <label><input type="checkbox" name="remember"> Remember me</label>
                    <a href="#">Forgot password?</a>
                </div>
                <button type="submit" class="btn-primary">Login</button>
            </form>
            <p class="auth-link">Don't have an account? <a href="signup.php">Sign up here</a></p>
        </div>
    </div>
</div>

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