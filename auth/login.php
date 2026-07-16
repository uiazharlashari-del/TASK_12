<?php
require_once dirname(__DIR__) . '/config/session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ../dashboard/dashboard.php');
    exit();
}

$pageTitle = 'Login';
include_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="auth-container">
    <h2>Welcome Back</h2>
    <p class="subtitle">Login to your finance tracker</p>
    
    <?php
    // Display error message if any
    if (isset($_SESSION['login_error'])) {
        echo "<div class='alert alert-danger'>" . htmlspecialchars($_SESSION['login_error']) . "</div>";
        unset($_SESSION['login_error']);
    }
    ?>
    
    <form action="login_process.php" method="POST" id="loginForm" novalidate>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required 
                   placeholder="your@email.com" value="<?php echo isset($_SESSION['login_email']) ? htmlspecialchars($_SESSION['login_email']) : ''; ?>">
            <div class="error-message" id="emailError">Please enter a valid email address</div>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required 
                   placeholder="Enter your password" minlength="8">
            <div class="error-message" id="passwordError">Password must be at least 8 characters</div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Login</button>
        </div>
    </form>
    
    <div class="auth-link">
        Don't have an account? <a href="register.php">Register here</a>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    let isValid = true;
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value)) {
        email.classList.add('error');
        document.getElementById('emailError').style.display = 'block';
        isValid = false;
    } else {
        email.classList.remove('error');
        document.getElementById('emailError').style.display = 'none';
    }
    
    // Password validation
    if (password.value.length < 8) {
        password.classList.add('error');
        document.getElementById('passwordError').style.display = 'block';
        isValid = false;
    } else {
        password.classList.remove('error');
        document.getElementById('passwordError').style.display = 'none';
    }
    
    if (!isValid) {
        e.preventDefault();
    }
});
</script>

<?php
// Clear login email from session
unset($_SESSION['login_email']);
include_once dirname(__DIR__) . '/includes/footer.php';
?>