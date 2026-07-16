<?php
require_once 'config/session.php';

// Redirect to dashboard if logged in, otherwise to login
if (isLoggedIn()) {
    header('Location: dashboard/dashboard.php');
} else {
    header('Location: auth/login.php');
}
exit();
?>