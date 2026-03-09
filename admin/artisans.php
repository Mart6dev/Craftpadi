<?php 
require_once __DIR__ . '/../config.php';

// Check if admin is logged in
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit();
}

// Get artisans data
$artisans = [];
if ($conn) {
    $stmt = $conn->prepare("
        SELECT a.*, u.email, u.created_at as user_created_at 
        FROM artisans a 
        LEFT JOIN users u ON a.user_id = u.id 
        ORDER BY a.created_at DESC
    ");
    $stmt->execute();
    $artisans = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artisans Management | CraftPadi Admin</title>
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
                <li><a href="artisans.php" class="btn-liquid" style="padding: 12px 24px; font-size: 14px;">Artisans</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="bookings.php">Bookings</a></li>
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
                        Artisans <span style="background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Management</span>
                    </h1>
                    <p style="color: #666; font-size: 18px;">Manage and monitor all artisans on the platform</p>
                </div>
                <a href="add-artisan.php" class="btn-liquid">
                    <i class="fas fa-plus"></i> Add Artisan
                </a>
            </div>

            <!-- Stats Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px;">
                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;"><?php echo count($artisans); ?></h3>
                            <p style="color: #666; font-size: 14px;">Total Artisans</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-users" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">
                                <?php echo count(array_filter($artisans, fn($a) => $a['is_verified'])); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Verified Artisans</p>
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
                                <?php echo count(array_filter($artisans, fn($a) => $a['is_active'])); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Active Artisans</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-toggle-on" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">
                                <?php echo count(array_filter($artisans, fn($a) => $a['is_online'])); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Online Now</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-circle" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Artisans Table -->
            <div class="liquid-panel">
                <h2 style="color: var(--text-dark); margin-bottom: 25px;">All Artisans</h2>
                
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: rgba(120, 40, 200, 0.1);">
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Artisan</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Email</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Phone</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Location</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Rating</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Jobs</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Status</th>
                                <th style="padding: 15px; text-align: center; color: var(--primary-purple); font-weight: 600;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($artisans as $artisan): ?>
                            <tr style="border-bottom: 1px solid var(--glass-border);">
                                <td style="padding: 15px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="<?php echo htmlspecialchars($artisan['profile_photo'] ?? '../assets/images/avatar-placeholder.jpg'); ?>" 
                                             alt="<?php echo htmlspecialchars($artisan['full_name']); ?>" 
                                             style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                        <div>
                                            <div style="font-weight: 600; color: var(--text-dark);"><?php echo htmlspecialchars($artisan['full_name']); ?></div>
                                            <div style="font-size: 12px; color: #666;"><?php echo htmlspecialchars($artisan['level']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($artisan['email']); ?></td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($artisan['phone']); ?></td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($artisan['city']); ?></td>
                                <td style="padding: 15px;">
                                    <div style="color: var(--accent-orange); font-size: 14px;">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="<?php echo $i <= $artisan['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                                        <?php endfor; ?>
                                        <span style="margin-left: 5px;"><?php echo number_format($artisan['rating'], 1); ?></span>
                                    </div>
                                </td>
                                <td style="padding: 15px; color: #666;"><?php echo $artisan['total_jobs']; ?></td>
                                <td style="padding: 15px;">
                                    <div style="display: flex; gap: 8px;">
                                        <?php if ($artisan['is_verified']): ?>
                                        <span style="background: rgba(16, 185, 129, 0.1); color: #10B981; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">Verified</span>
                                        <?php endif; ?>
                                        <?php if ($artisan['is_active']): ?>
                                        <span style="background: rgba(16, 185, 129, 0.1); color: #10B981; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">Active</span>
                                        <?php else: ?>
                                        <span style="background: rgba(239, 68, 68, 0.1); color: #EF4444; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">Inactive</span>
                                        <?php endif; ?>
                                        <?php if ($artisan['is_online']): ?>
                                        <span style="background: rgba(16, 185, 129, 0.1); color: #10B981; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">Online</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td style="padding: 15px;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <a href="edit-artisan.php?id=<?php echo $artisan['id']; ?>" style="color: var(--primary-purple); text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="view-artisan.php?id=<?php echo $artisan['id']; ?>" style="color: var(--accent-orange); text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($artisan['is_active']): ?>
                                        <a href="#" onclick="return confirm('Are you sure you want to deactivate this artisan?')" style="color: #EF4444; text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-ban"></i>
                                        </a>
                                        <?php else: ?>
                                        <a href="#" onclick="return confirm('Are you sure you want to activate this artisan?')" style="color: #10B981; text-decoration: none; font-size: 14px;">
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
