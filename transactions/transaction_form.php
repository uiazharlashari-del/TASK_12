<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include required files - ORDER MATTERS!
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/session.php';   // requireLogin is here
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/messages.php';

// Check if user is logged in
requireLogin();

$pageTitle = 'Transaction Form';
include_once dirname(__DIR__) . '/includes/header.php';
include_once dirname(__DIR__) . '/includes/navbar.php';

// ... rest of your code
?>