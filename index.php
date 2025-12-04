<?php
/**
 * Index - Redirect to Dashboard or Login
 * Library Management System
 */

require_once 'config/session.php';

if (isLoggedIn()) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: login.php');
}
exit();
?>



