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
    header('Location: login.php');
    exit();
}

// Get and sanitize inputs
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validate inputs
if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = 'Please fill in all fields.';
    $_SESSION['login_email'] = $email;
    header('Location: login.php');
    exit();
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['login_error'] = 'Please enter a valid email address.';
    $_SESSION['login_email'] = $email;
    header('Location: login.php');
    exit();
}

// Query user from database
$stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['login_error'] = 'Invalid email or password.';
    $_SESSION['login_email'] = $email;
    header('Location: login.php');
    exit();
}

$user = $result->fetch_assoc();

// Verify password
if (!password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = 'Invalid email or password.';
    $_SESSION['login_email'] = $email;
    header('Location: login.php');
    exit();
}

// Login successful
loginUser($user['id'], $user['full_name']);
header('Location: ../dashboard/dashboard.php');
exit();
?>