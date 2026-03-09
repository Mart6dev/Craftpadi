<?php 
require_once __DIR__ . '/../config.php';

// Check if admin is logged in
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit();
}

// Get platform stats
$stats = [
    'artisans' => 0,
    'services' => 0,
    'projects' => 0,
    'users' => 0,
    'bookings' => 0,
    'revenue' => 0
];

if ($conn) {
    $result = $conn->query("SELECT COUNT(*) as count FROM artisans WHERE is_active = 1");
    $stats['artisans'] = $result->fetch_assoc()['count'];
    
    $result = $conn->query("SELECT COUNT(*) as count FROM services WHERE is_active = 1");
    $stats['services'] = $result->fetch_assoc()['count'];
    
    $result = $conn->query("SELECT COUNT(*) as count FROM portfolio_projects WHERE status = 'published'");
    $stats['projects'] = $result->fetch_assoc()['count'];
    
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE is_active = 1");
    $stats['users'] = $result->fetch_assoc()['count'];
    
    $result = $conn->query("SELECT COUNT(*) as count FROM bookings");
    $stats['bookings'] = $result->fetch_assoc()['count'];
    
    $result = $conn->query("SELECT SUM(amount) as total FROM payments WHERE status = 'completed'");
    $stats['revenue'] = $result->fetch_assoc()['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CraftPadi</title>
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
                <li><a href="dashboard.php" class="btn-liquid" style="padding: 12px 24px; font-size: 14px;">Dashboard</a></li>
                <li><a href="artisans.php">Artisans</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="bookings.php">Bookings</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="payments.php">Payments</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- Dashboard Content -->
    <section style="padding: 120px 0 60px;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            
            <!-- Welcome Section -->
            <div style="margin-bottom: 40px;">
                <h1 style="font-size: 36px; font-weight: 900; color: var(--text-dark); margin-bottom: 10px;">
                    Welcome back, <span style="background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
                </h1>
                <p style="color: #666; font-size: 18px;">Here's what's happening with CraftPadi today</p>
            </div>

            <!-- Stats Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px;">
                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;"><?php echo $stats['artisans']; ?></h3>
                            <p style="color: #666; font-size: 14px;">Active Artisans</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-tools" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;"><?php echo $stats['services']; ?></h3>
                            <p style="color: #666; font-size: 14px;">Services</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-wrench" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;"><?php echo $stats['projects']; ?></h3>
                            <p style="color: #666; font-size: 14px;">Portfolio Projects</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-images" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;"><?php echo $stats['users']; ?></h3>
                            <p style="color: #666; font-size: 14px;">Registered Users</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-users" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Revenue & Bookings Row -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 40px;">
                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;">GHS <?php echo number_format($stats['revenue'], 2); ?></h3>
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
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;"><?php echo $stats['bookings']; ?></h3>
                            <p style="color: #666; font-size: 14px;">Total Bookings</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-calendar" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="liquid-panel">
                <h2 style="color: var(--text-dark); margin-bottom: 25px;">Quick Actions</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <a href="add-artisan.php" class="btn-liquid" style="text-align: center;">
                        <i class="fas fa-user-plus"></i> Add Artisan
                    </a>
                    <a href="add-service.php" class="btn-liquid" style="text-align: center;">
                        <i class="fas fa-plus-circle"></i> Add Service
                    </a>
                    <a href="users.php" class="btn-liquid" style="text-align: center;">
                        <i class="fas fa-user-check"></i> Manage Users
                    </a>
                    <a href="../index.php" class="btn-liquid-outline" style="text-align: center;">
                        <i class="fas fa-eye"></i> View Site
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="liquid-panel" style="margin-top: 40px;">
                <h2 style="color: var(--text-dark); margin-bottom: 25px;">Recent Activity</h2>
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: rgba(120, 40, 200, 0.05); border-radius: 12px;">
                        <div style="width: 40px; height: 40px; background: var(--primary-purple); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user-plus" style="color: white; font-size: 16px;"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: var(--text-dark);">New artisan registered</div>
                            <div style="font-size: 14px; color: #666;">John Smith joined as a plumber</div>
                        </div>
                        <div style="font-size: 12px; color: #666;">2 hours ago</div>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: rgba(255, 107, 0, 0.05); border-radius: 12px;">
                        <div style="width: 40px; height: 40px; background: var(--accent-orange); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check-circle" style="color: white; font-size: 16px;"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: var(--text-dark);">Booking completed</div>
                            <div style="font-size: 14px; color: #666;">Electrical work completed in Accra</div>
                        </div>
                        <div style="font-size: 12px; color: #666;">5 hours ago</div>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: rgba(120, 40, 200, 0.05); border-radius: 12px;">
                        <div style="width: 40px; height: 40px; background: var(--primary-purple); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-money-bill-wave" style="color: white; font-size: 16px;"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: var(--text-dark);">Payment received</div>
                            <div style="font-size: 14px; color: #666;">GHS 500.00 from plumbing service</div>
                        </div>
                        <div style="font-size: 12px; color: #666;">1 day ago</div>
                    </div>
                </div>
            </div>

        </div>
    </section>

</body>
</html>
