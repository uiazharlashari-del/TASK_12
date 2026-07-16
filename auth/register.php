<?php
require_once dirname(__DIR__) . '/config/session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ../dashboard/dashboard.php');
    exit();
}

$pageTitle = 'Register';
include_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="auth-container">
    <h2>Create Account</h2>
    <p class="subtitle">Start tracking your finances today</p>
    
    <?php
    if (isset($_SESSION['register_error'])) {
        echo "<div class='alert alert-danger'>" . htmlspecialchars($_SESSION['register_error']) . "</div>";
        unset($_SESSION['register_error']);
    }
    ?>
    
    <form action="register_process.php" method="POST" id="registerForm" novalidate>
        <div class="form-group">
            <label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" required 
                   placeholder="John Doe" value="<?php echo isset($_SESSION['register_data']['full_name']) ? htmlspecialchars($_SESSION['register_data']['full_name']) : ''; ?>">
            <div class="error-message" id="nameError">Please enter your full name</div>
        </div>
        
        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" required 
                   placeholder="your@email.com" value="<?php echo isset($_SESSION['register_data']['email']) ? htmlspecialchars($_SESSION['register_data']['email']) : ''; ?>">
            <div class="error-message" id="emailError">Please enter a valid email address</div>
        </div>
        
        <div class="form-group">
            <label for="password">Password * (min 8 characters)</label>
            <input type="password" id="password" name="password" required 
                   placeholder="Create a strong password" minlength="8">
            <div class="error-message" id="passwordError">Password must be at least 8 characters</div>
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirm Password *</label>
            <input type="password" id="confirm_password" name="confirm_password" required 
                   placeholder="Confirm your password">
            <div class="error-message" id="confirmError">Passwords do not match</div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Account</button>
        </div>
    </form>
    
    <div class="auth-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const fullName = document.getElementById('full_name');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    let isValid = true;
    
    if (fullName.value.trim().length < 2) {
        fullName.classList.add('error');
        document.getElementById('nameError').style.display = 'block';
        isValid = false;
    } else {
        fullName.classList.remove('error');
        document.getElementById('nameError').style.display = 'none';
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value)) {
        email.classList.add('error');
        document.getElementById('emailError').style.display = 'block';
        isValid = false;
    } else {
        email.classList.remove('error');
        document.getElementById('emailError').style.display = 'none';
    }
    
    if (password.value.length < 8) {
        password.classList.add('error');
        document.getElementById('passwordError').style.display = 'block';
        isValid = false;
    } else {
        password.classList.remove('error');
        document.getElementById('passwordError').style.display = 'none';
    }
    
    if (password.value !== confirmPassword.value || confirmPassword.value === '') {
        confirmPassword.classList.add('error');
        document.getElementById('confirmError').style.display = 'block';
        isValid = false;
    } else {
        confirmPassword.classList.remove('error');
        document.getElementById('confirmError').style.display = 'none';
    }
    
    if (!isValid) {
        e.preventDefault();
    }
});
</script>

<?php
unset($_SESSION['register_data']);
include_once dirname(__DIR__) . '/includes/footer.php';
?>