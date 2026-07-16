<?php
require_once dirname(__DIR__) . '/config/session.php';
require_once dirname(__DIR__) . '/config/auth.php';

// Logout user
logoutUser();

// Redirect to login page
header('Location: login.php');
exit();
?>