<?php
// Admin Logout Script
require_once(__DIR__ . '/../config.php');

// Destroy admin session variables
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);
unset($_SESSION['is_admin']);

// Clear remember me cookies if they exist
if (isset($_COOKIE['admin_remember'])) {
    setcookie('admin_remember', '', time() - 3600, '/');
}
if (isset($_COOKIE['admin_token'])) {
    setcookie('admin_token', '', time() - 3600, '/');
}

// Redirect to admin login page
header('Location: login.php?logout=success');
exit();
?>
