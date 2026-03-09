<?php 
require_once __DIR__ . '/../config.php';

// Check if admin is logged in
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit();
}

// Get services data
$services = [];
if ($conn) {
    $stmt = $conn->prepare("SELECT * FROM services ORDER BY name");
    $stmt->execute();
    $services = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services Management | CraftPadi Admin</title>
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
                <li><a href="services.php" class="btn-liquid" style="padding: 12px 24px; font-size: 14px;">Services</a></li>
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
                        Services <span style="background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Management</span>
                    </h1>
                    <p style="color: #666; font-size: 18px;">Manage all services offered on the platform</p>
                </div>
                <a href="add-service.php" class="btn-liquid">
                    <i class="fas fa-plus"></i> Add Service
                </a>
            </div>

            <!-- Stats Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px;">
                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;"><?php echo count($services); ?></h3>
                            <p style="color: #666; font-size: 14px;">Total Services</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-wrench" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">
                                <?php echo count(array_filter($services, fn($s) => $s['is_active'])); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Active Services</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-toggle-on" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;">
                                <?php echo count(array_filter($services, fn($s) => $s['is_popular'])); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Popular Services</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-star" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">8</h3>
                            <p style="color: #666; font-size: 14px;">Categories</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-layer-group" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Services Table -->
            <div class="liquid-panel">
                <h2 style="color: var(--text-dark); margin-bottom: 25px;">All Services</h2>
                
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: rgba(120, 40, 200, 0.1);">
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Service</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Category</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Price Range</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Duration</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Difficulty</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Status</th>
                                <th style="padding: 15px; text-align: center; color: var(--primary-purple); font-weight: 600;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($services as $service): ?>
                            <tr style="border-bottom: 1px solid var(--glass-border);">
                                <td style="padding: 15px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="<?php echo $service['icon']; ?>" style="color: white; font-size: 16px;"></i>
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; color: var(--text-dark);"><?php echo htmlspecialchars($service['name']); ?></div>
                                            <div style="font-size: 12px; color: #666;"><?php echo htmlspecialchars($service['slug']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($service['category']); ?></td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($service['price_range']); ?></td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($service['estimated_duration']); ?></td>
                                <td style="padding: 15px;">
                                    <span style="background: rgba(120, 40, 200, 0.1); color: var(--primary-purple); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                        <?php echo ucfirst($service['difficulty_level']); ?>
                                    </span>
                                </td>
                                <td style="padding: 15px;">
                                    <div style="display: flex; gap: 8px;">
                                        <?php if ($service['is_active']): ?>
                                        <span style="background: rgba(16, 185, 129, 0.1); color: #10B981; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">Active</span>
                                        <?php else: ?>
                                        <span style="background: rgba(239, 68, 68, 0.1); color: #EF4444; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">Inactive</span>
                                        <?php endif; ?>
                                        <?php if ($service['is_popular']): ?>
                                        <span style="background: rgba(255, 107, 0, 0.1); color: var(--accent-orange); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">Popular</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td style="padding: 15px;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <a href="edit-service.php?id=<?php echo $service['id']; ?>" style="color: var(--primary-purple); text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="#" onclick="return confirm('Are you sure you want to delete this service?')" style="color: #EF4444; text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-trash"></i>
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
