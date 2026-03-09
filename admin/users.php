<?php 
require_once __DIR__ . '/../config.php';

// Check if admin is logged in
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit();
}

// Get users data
$users = [];
if ($conn) {
    $stmt = $conn->prepare("SELECT * FROM users ORDER BY created_at DESC");
    $stmt->execute();
    $users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management | CraftPadi Admin</title>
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
                <li><a href="users.php" class="btn-liquid" style="padding: 12px 24px; font-size: 14px;">Users</a></li>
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
                        Users <span style="background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Management</span>
                    </h1>
                    <p style="color: #666; font-size: 18px;">Manage all registered users on the platform</p>
                </div>
                <a href="add-user.php" class="btn-liquid">
                    <i class="fas fa-plus"></i> Add User
                </a>
            </div>

            <!-- Stats Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px;">
                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;"><?php echo count($users); ?></h3>
                            <p style="color: #666; font-size: 14px;">Total Users</p>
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
                                <?php echo count(array_filter($users, fn($u) => $u['user_type'] === 'customer')); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Customers</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;">
                                <?php echo count(array_filter($users, fn($u) => $u['user_type'] === 'artisan')); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Artisans</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-tools" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">
                                <?php echo count(array_filter($users, fn($u) => $u['is_verified'])); ?>
                            </h3>
                            <p style="color: #666; font-size: 14px;">Verified Users</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check-circle" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Table -->
            <div class="liquid-panel">
                <h2 style="color: var(--text-dark); margin-bottom: 25px;">All Users</h2>
                
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: rgba(120, 40, 200, 0.1);">
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">User</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Email</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Phone</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Type</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Joined</th>
                                <th style="padding: 15px; text-align: left; color: var(--primary-purple); font-weight: 600;">Status</th>
                                <th style="padding: 15px; text-align: center; color: var(--primary-purple); font-weight: 600;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr style="border-bottom: 1px solid var(--glass-border);">
                                <td style="padding: 15px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="<?php echo htmlspecialchars($user['profile_photo'] ?? '../assets/images/avatar-placeholder.jpg'); ?>" 
                                             alt="<?php echo htmlspecialchars($user['full_name']); ?>" 
                                             style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                        <div>
                                            <div style="font-weight: 600; color: var(--text-dark);"><?php echo htmlspecialchars($user['full_name']); ?></div>
                                            <div style="font-size: 12px; color: #666;">ID: <?php echo htmlspecialchars($user['uuid']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td style="padding: 15px; color: #666;"><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                <td style="padding: 15px;">
                                    <?php
                                    $type_colors = [
                                        'customer' => '#3B82F6',
                                        'artisan' => '#10B981',
                                        'admin' => '#8B5CF6'
                                    ];
                                    $type_color = $type_colors[$user['user_type']] ?? '#6B7280';
                                    ?>
                                    <span style="background: rgba(<?php echo hex2rgb($type_color); ?>, 0.1); color: <?php echo $type_color; ?>; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                        <?php echo ucfirst($user['user_type']); ?>
                                    </span>
                                </td>
                                <td style="padding: 15px; color: #666;"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                <td style="padding: 15px;">
                                    <div style="display: flex; gap: 8px;">
                                        <?php if ($user['is_verified']): ?>
                                        <span style="background: rgba(16, 185, 129, 0.1); color: #10B981; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">Verified</span>
                                        <?php endif; ?>
                                        <?php if ($user['is_active']): ?>
                                        <span style="background: rgba(16, 185, 129, 0.1); color: #10B981; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">Active</span>
                                        <?php else: ?>
                                        <span style="background: rgba(239, 68, 68, 0.1); color: #EF4444; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">Inactive</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td style="padding: 15px;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <a href="view-user.php?id=<?php echo $user['id']; ?>" style="color: var(--primary-purple); text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit-user.php?id=<?php echo $user['id']; ?>" style="color: var(--accent-orange); text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($user['is_active']): ?>
                                        <a href="#" onclick="return confirm('Are you sure you want to deactivate this user?')" style="color: #EF4444; text-decoration: none; font-size: 14px;">
                                            <i class="fas fa-ban"></i>
                                        </a>
                                        <?php else: ?>
                                        <a href="#" onclick="return confirm('Are you sure you want to activate this user?')" style="color: #10B981; text-decoration: none; font-size: 14px;">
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
