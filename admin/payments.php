<?php 
require_once __DIR__ . '/../config.php';

// Check if admin is logged in
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit();
}

// Get payments data
$payments = [];
if ($conn) {
    $stmt = $conn->prepare("
        SELECT p.*, 
               b.booking_reference,
               u.full_name as customer_name,
               a.full_name as artisan_name
        FROM payments p 
        LEFT JOIN bookings b ON p.booking_id = b.id 
        LEFT JOIN users u ON b.customer_id = u.id 
        LEFT JOIN artisans a ON b.artisan_id = a.id 
        ORDER BY p.created_at DESC
    ");
    $stmt->execute();
    $payments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments Management | CraftPadi Admin</title>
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
                <li><a href="bookings.php">Bookings</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="payments.php" class="btn-liquid" style="padding: 12px 24px; font-size: 14px;">Payments</a></li>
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
                        Payments <span style="background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Management</span>
                    </h1>
                    <p style="color: #666; font-size: 18px;">Monitor all financial transactions on the platform</p>
                </div>
                <div>
                    <button onclick="window.print()" class="btn-liquid-outline">
                        <i class="fas fa-download"></i> Export Report
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px;">
                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;">
                                GHS <?php echo number_format(array_sum(array_column($payments, 'amount')), 2); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Total Revenue</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-money-bill-wave" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">
                                <?php echo count(array_filter($payments, fn($p) => $p['status'] === 'completed')); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Completed</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check-circle" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;">
                                <?php echo count(array_filter($payments, fn($p) => $p['status'] === 'pending')); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Pending</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clock" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">
                                GHS <?php echo number_format(array_sum(array_column(array_filter($payments, fn($p) => $p['status'] === 'completed'), 'craftpadi_fee')), 2); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Platform Fees</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-percentage" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payments Table -->
            <div class="liquid-panel">
                <h2 style="color: var(--text-dark); margin-bottom: 25px;">All Transactions</h2>
                
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: rgba(120, 40, 200, 0.1);">
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Payment ID</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Customer</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Artisan</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Amount</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Method</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Type</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Date</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Status</th>
                                <th style="padding: 15px; text-align: center; color: var(--primary-purple); font-weight: 600;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                            <tr style="border-bottom: 1px solid var(--glass-border);">
                                <td style="padding: 15px;">
                                    <div>
                                        <div style="font-weight: 600; color: var(--text-dark);"><?php echo htmlspecialchars($payment['payment_reference']); ?></div>
                                        <div style="font-size: 12px; color: #666;"><?php echo htmlspecialchars($payment['uuid']); ?></div>
                                    </div>
                                </td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($payment['customer_name']); ?></td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($payment['artisan_name']); ?></td>
                                <td style="padding: 15px;">
                                    <div style="font-weight: 600; color: var(--text-dark);">GHS <?php echo number_format($payment['amount'], 2); ?></div>
                                    <div style="font-size: 12px; color: #666;">Fee: GHS <?php echo number_format($payment['craftpadi_fee'], 2); ?></div>
                                </td>
                                <td style="padding: 15px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <i class="fas fa-<?php echo $payment['payment_method'] === 'mobile_money' ? 'mobile-alt' : 'credit-card'; ?>" style="color: var(--primary-purple);"></i>
                                        <span style="color: #666;"><?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'])); ?></span>
                                    </div>
                                </td>
                                <td style="padding: 15px;">
                                    <span style="background: rgba(120, 40, 200, 0.1); color: var(--primary-purple); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                        <?php echo ucfirst($payment['payment_type']); ?>
                                    </span>
                                </td>
                                <td style="padding: 15px; color: #666;"><?php echo date('M j, Y H:i', strtotime($payment['created_at'])); ?></td>
                                <td style="padding: 15px;">
                                    <?php
                                    $status_colors = [
                                        'pending' => '#F59E0B',
                                        'processing' => '#3B82F6',
                                        'completed' => '#10B981',
                                        'failed' => '#EF4444',
                                        'refunded' => '#8B5CF6'
                                    ];
                                    $status_color = $status_colors[$payment['status']] ?? '#6B7280';
                                    ?>
                                    <span style="background: rgba(<?php echo hex2rgb($status_color); ?>, 0.1); color: <?php echo $status_color; ?>; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                        <?php echo ucfirst($payment['status']); ?>
                                    </span>
                                </td>
                                <td style="padding: 15px;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <a href="view-payment.php?id=<?php echo $payment['id']; ?>" style="color: var(--primary-purple); text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($payment['status'] === 'pending'): ?>
                                        <a href="#" onclick="return confirm('Are you sure you want to process this payment?')" style="color: var(--accent-orange); text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        <?php endif; ?>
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
