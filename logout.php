<?php
/**
 * Logout Script
 * Library Management System
 */

require_once 'config/session.php';

// Destroy session and redirect to login
session_unset();
session_destroy();

header('Location: login.php');
exit();
?>



