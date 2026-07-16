<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/session.php';
require_once dirname(__DIR__) . '/config/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ../dashboard/dashboard.php');
    exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit();
}

// Get and sanitize inputs
$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Store data for repopulation
$_SESSION['register_data'] = [
    'full_name' => $fullName,
    'email' => $email
];

// Validate inputs
$errors = [];

if (empty($fullName) || strlen($fullName) < 2) {
    $errors[] = 'Full name is required and must be at least 2 characters.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters.';
}

if ($password !== $confirmPassword) {
    $errors[] = 'Passwords do not match.';
}

if (!empty($errors)) {
    $_SESSION['register_error'] = implode(' ', $errors);
    header('Location: register.php');
    exit();
}

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['register_error'] = 'This email is already registered. Please login instead.';
    header('Location: register.php');
    exit();
}

// Hash password - IMPORTANT: This must be PASSWORD_DEFAULT or PASSWORD_BCRYPT
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Debug: Log the hash (remove after testing)
error_log("Password: " . $password);
error_log("Hashed: " . $hashedPassword);

// Insert user
$stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $fullName, $email, $hashedPassword);

if ($stmt->execute()) {
    $userId = $conn->insert_id;
    
    // Auto-login
    loginUser($userId, $fullName);
    
    $_SESSION['register_success'] = 'Account created successfully! Welcome to Finance Tracker.';
    header('Location: ../dashboard/dashboard.php');
    exit();
} else {
    $_SESSION['register_error'] = 'Registration failed. Please try again.';
    header('Location: register.php');
    exit();
}
?>