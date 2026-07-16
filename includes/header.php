<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include required files
require_once dirname(__DIR__) . '/config/session.php';   // Contains requireLogin, isLoggedIn, etc.
require_once dirname(__DIR__) . '/includes/functions.php'; // Contains formatCurrency, etc.

// Define app name if not defined
if (!defined('APP_NAME')) {
    define('APP_NAME', 'Finance Tracker');
}

// Set page title if not set
if (!isset($pageTitle)) {
    $pageTitle = 'Finance Tracker';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - <?php echo htmlspecialchars($pageTitle); ?></title>
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/forms.css">
    <link rel="stylesheet" href="../assets/css/tables.css">
    <link rel="stylesheet" href="../assets/css/charts.css">
</head>
<body>