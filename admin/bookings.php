<?php 
require_once __DIR__ . '/../config.php';

// Check if admin is logged in
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit();
}

// Get bookings data
$bookings = [];
if ($conn) {
    $stmt = $conn->prepare("
        SELECT b.*, 
               u.full_name as customer_name, u.email as customer_email,
               a.full_name as artisan_name, a.email as artisan_email,
               s.name as service_name
        FROM bookings b 
        LEFT JOIN users u ON b.customer_id = u.id 
        LEFT JOIN artisans a ON b.artisan_id = a.id 
        LEFT JOIN services s ON b.service_id = s.id 
        ORDER BY b.created_at DESC
    ");
    $stmt->execute();
    $bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings Management | CraftPadi Admin</title>
    <link rel="stylesheet" href="../assets/css/liquid-glass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);">

    <!-- Admin Header -->
    <header class="liquid-header">
        <nav class="liquid-nav">
            <div class="liquid-brand">
                <i class="fas fa-cog"></i>
                <span>Admin Portal</span>
            </div>

            <ul class="liquid-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="artisans.php">Artisans</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="bookings.php" class="btn-liquid" style="padding: 12px 24px; font-size: 14px;">Bookings</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="payments.php">Payments</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- Admin Content -->
    <section style="padding: 120px 0 60px;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            
            <!-- Page Header -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                <div>
                    <h1 style="font-size: 36px; font-weight: 900; color: var(--text-dark); margin-bottom: 10px;">
                        Bookings <span style="background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Management</span>
                    </h1>
                    <p style="color: #666; font-size: 18px;">Monitor and manage all booking requests</p>
                </div>
                <div>
                    <button onclick="window.print()" class="btn-liquid-outline">
                        <i class="fas fa-print"></i> Export
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px;">
                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;"><?php echo count($bookings); ?></h3>
                            <p style="color: #666; font-size: 14px;">Total Bookings</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-calendar" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">
                                <?php echo count(array_filter($bookings, fn($b) => $b['status'] === 'pending')); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Pending</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clock" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;">
                                <?php echo count(array_filter($bookings, fn($b) => $b['status'] === 'in_progress')); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">In Progress</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-spinner" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">
                                <?php echo count(array_filter($bookings, fn($b) => $b['status'] === 'completed')); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Completed</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check-circle" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bookings Table -->
            <div class="liquid-panel">
                <h2 style="color: var(--text-dark); margin-bottom: 25px;">All Bookings</h2>
                
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: rgba(120, 40, 200, 0.1);">
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Booking ID</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Customer</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Artisan</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Service</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Date</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Amount</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Status</th>
                                <th style="padding: 15px; text-align: center; color: var(--primary-purple); font-weight: 600;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $booking): ?>
                            <tr style="border-bottom: 1px solid var(--glass-border);">
                                <td style="padding: 15px;">
                                    <div>
                                        <div style="font-weight: 600; color: var(--text-dark);"><?php echo htmlspecialchars($booking['booking_reference']); ?></div>
                                        <div style="font-size: 12px; color: #666;"><?php echo htmlspecialchars($booking['uuid']); ?></div>
                                    </div>
                                </td>
                                <td style="padding: 15px;">
                                    <div>
                                        <div style="font-weight: 600; color: var(--text-dark);"><?php echo htmlspecialchars($booking['customer_name']); ?></div>
                                        <div style="font-size: 12px; color: #666;"><?php echo htmlspecialchars($booking['customer_email']); ?></div>
                                    </div>
                                </td>
                                <td style="padding: 15px;">
                                    <div>
                                        <div style="font-weight: 600; color: var(--text-dark);"><?php echo htmlspecialchars($booking['artisan_name']); ?></div>
                                        <div style="font-size: 12px; color: #666;"><?php echo htmlspecialchars($booking['artisan_email']); ?></div>
                                    </div>
                                </td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($booking['service_name']); ?></td>
                                <td style="padding: 15px; color: #666;"><?php echo date('M j, Y', strtotime($booking['created_at'])); ?></td>
                                <td style="padding: 15px; color: #666;">
                                    <?php if ($booking['final_cost']): ?>
                                        GHS <?php echo number_format($booking['final_cost'], 2); ?>
                                    <?php else: ?>
                                        GHS <?php echo number_format($booking['estimated_cost'], 2); ?>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 15px;">
                                    <?php
                                    $status_colors = [
                                        'pending' => '#F59E0B',
                                        'accepted' => '#3B82F6',
                                        'on_the_way' => '#8B5CF6',
                                        'in_progress' => '#6366F1',
                                        'completed' => '#10B981',
                                        'cancelled' => '#EF4444',
                                        'disputed' => '#F97316'
                                    ];
                                    $status_color = $status_colors[$booking['status']] ?? '#6B7280';
                                    ?>
                                    <span style="background: rgba(<?php echo hex2rgb($status_color); ?>, 0.1); color: <?php echo $status_color; ?>; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                        <?php echo ucfirst(str_replace('_', ' ', $booking['status'])); ?>
                                    </span>
                                </td>
                                <td style="padding: 15px;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <a href="view-booking.php?id=<?php echo $booking['id']; ?>" style="color: var(--primary-purple); text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="#" onclick="return confirm('Are you sure you want to cancel this booking?')" style="color: #EF4444; text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-ban"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>

</body>
</html>

<?php
function hex2rgb($hex) {
    $hex = str_replace('#', '', $hex);
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    return "$r, $g, $b";
}
?>
