<?php
// Admin Index - Redirect to main dashboard
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit();
}

// Redirect to dashboard
header('Location: dashboard.php');
exit();
