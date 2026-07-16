<?php
require_once 'session.php';

// Regenerate session ID for security
function regenerateSession() {
    session_regenerate_id(true);
}

// Login user - Only defined here, removed from session.php
if (!function_exists('loginUser')) {
    function loginUser($username, $password, $pdo = null) {
        // Example login logic with database
        // You need to implement your actual database query here
        
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username and password required'];
        }
        
        // Example with PDO (adjust according to your database setup)
        if ($pdo) {
            try {
                $stmt = $pdo->prepare("SELECT id, username, email, password, role FROM users WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user && password_verify($password, $user['password'])) {
                    // Set session using the function from session.php
                    setUserSession([
                        'id' => $user['id'],
                        'username' => $user['username'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ]);
                    
                    regenerateSession();
                    return ['success' => true, 'message' => 'Login successful', 'user' => $user];
                } else {
                    return ['success' => false, 'message' => 'Invalid username or password'];
                }
            } catch (PDOException $e) {
                return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
            }
        }
        
        // Simple demo login (REMOVE in production)
        if ($username === 'admin' && $password === 'password') {
            setUserSession([
                'id' => 1,
                'username' => 'admin',
                'email' => 'admin@example.com',
                'role' => 'admin'
            ]);
            regenerateSession();
            return ['success' => true, 'message' => 'Login successful'];
        }
        
        return ['success' => false, 'message' => 'Invalid credentials'];
    }
}

// Logout user
function logoutUser() {
    destroySession(); // Now uses the function from session.php
}

// Check authentication (for protected pages)
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../auth/login.php');
        exit();
    }
}

// Check if user has specific role
function hasRole($requiredRole) {
    if (!isLoggedIn()) {
        return false;
    }
    return ($_SESSION['role'] ?? '') === $requiredRole;
}

// Check if user is admin
function isAdmin() {
    return hasRole('admin');
}

// Redirect if not logged in
function redirectIfNotLoggedIn($redirectUrl = '../auth/login.php') {
    if (!isLoggedIn()) {
        header('Location: ' . $redirectUrl);
        exit();
    }
}

// Redirect if already logged in
function redirectIfLoggedIn($redirectUrl = '../dashboard/dashboard.php') {
    if (isLoggedIn()) {
        header('Location: ' . $redirectUrl);
        exit();
    }
}
?>