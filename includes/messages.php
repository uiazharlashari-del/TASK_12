<?php
// Display flash messages
function displayMessages() {
    $output = '';
    
    // Check for success message
    if (isset($_SESSION['success'])) {
        $output .= "<div class='alert alert-success'>" . 
                   htmlspecialchars($_SESSION['success']) . 
                   "</div>";
        unset($_SESSION['success']);
    }
    
    // Check for error message
    if (isset($_SESSION['error'])) {
        $output .= "<div class='alert alert-danger'>" . 
                   htmlspecialchars($_SESSION['error']) . 
                   "</div>";
        unset($_SESSION['error']);
    }
    
    return $output;
}

// Set success message
function setSuccess($message) {
    $_SESSION['success'] = $message;
}

// Set error message
function setError($message) {
    $_SESSION['error'] = $message;
}
?>