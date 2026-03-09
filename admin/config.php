<?php
// Admin Configuration
require_once(__DIR__ . '/../config.php');

// Check if admin is logged in
function checkAdminAuth() {
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        header('Location: login.php');
        exit();
    }
}

// Get admin info
function getAdminInfo() {
    return [
        'name' => $_SESSION['admin_name'] ?? '',
        'email' => $_SESSION['admin_email'] ?? '',
        'id' => $_SESSION['admin_id'] ?? 0
    ];
}

// Get platform statistics
function getPlatformStats() {
    global $conn;
    
    $stats = [
        'total_users' => $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'],
        'total_artisans' => $conn->query("SELECT COUNT(*) as count FROM artisans")->fetch_assoc()['count'],
        'total_bookings' => $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'],
        'completed_bookings' => $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'completed'")->fetch_assoc()['count'],
        'pending_bookings' => $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'")->fetch_assoc()['count'],
        'total_services' => $conn->query("SELECT COUNT(*) as count FROM services")->fetch_assoc()['count'],
        'total_revenue' => $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status = 'confirmed'")->fetch_assoc()['total'],
        'pending_verifications' => $conn->query("SELECT COUNT(*) as count FROM artisans WHERE is_verified = 0")->fetch_assoc()['count']
    ];
    
    return $stats;
}

// Get recent items
function getRecentItems() {
    global $conn;
    
    $recent_bookings = $conn->query("
        SELECT b.*, u.full_name as customer_name, a.full_name as artisan_name, s.name as service_name 
        FROM bookings b 
        LEFT JOIN users u ON b.customer_id = u.id 
        LEFT JOIN artisans a ON b.artisan_id = a.id 
        LEFT JOIN services s ON b.service_id = s.id 
        ORDER BY b.created_at DESC 
        LIMIT 5
    ")->fetch_all(MYSQLI_ASSOC);
    
    $recent_users = $conn->query("
        SELECT id, full_name, email, user_type, created_at 
        FROM users 
        ORDER BY created_at DESC 
        LIMIT 5
    ")->fetch_all(MYSQLI_ASSOC);
    
    $pending_artisans = $conn->query("
        SELECT id, full_name, email, phone, skills, created_at 
        FROM artisans 
        WHERE is_verified = 0 AND is_active = 1 
        ORDER BY created_at DESC 
        LIMIT 5
    ")->fetch_all(MYSQLI_ASSOC);
    
    return [
        'bookings' => $recent_bookings,
        'users' => $recent_users,
        'artisans' => $pending_artisans
    ];
}
?>
