<?php
/**
 * Bootstrap File
 * Load all required files once
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load configuration
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/session.php';

// Load helper functions
require_once __DIR__ . '/../includes/functions.php';

// Load messages
require_once __DIR__ . '/../includes/messages.php';

// Define constants if not defined
if (!defined('APP_NAME')) {
    define('APP_NAME', 'Finance Tracker');
}
?>