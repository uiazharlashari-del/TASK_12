<?php
/**
 * Helper Functions
 * Contains all reusable functions for the application
 */

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Format currency - Changed to PKR
function formatCurrency($amount) {
    return 'PKR ' . number_format((float)$amount, 2);
}

// Format currency without symbol (for charts)
function formatCurrencyNumber($amount) {
    return number_format((float)$amount, 2);
}

// Format date
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

// Get month name
function getMonthName($month) {
    return date('F', mktime(0, 0, 0, $month, 1));
}

// Get months dropdown
function getMonthsDropdown($selected = null) {
    $months = '';
    for ($i = 1; $i <= 12; $i++) {
        $selectedAttr = ($selected == $i) ? 'selected' : '';
        $months .= "<option value='$i' $selectedAttr>" . getMonthName($i) . "</option>";
    }
    return $months;
}

// Get years dropdown
function getYearsDropdown($selected = null) {
    $currentYear = date('Y');
    $years = '';
    for ($i = $currentYear - 5; $i <= $currentYear + 1; $i++) {
        $selectedAttr = ($selected == $i) ? 'selected' : '';
        $years .= "<option value='$i' $selectedAttr>$i</option>";
    }
    return $years;
}

// Get category type badge
function getTypeBadge($type) {
    $class = ($type == 'income') ? 'badge-success' : 'badge-danger';
    return "<span class='badge $class'>" . ucfirst($type) . "</span>";
}

// Generate CSRF token
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>