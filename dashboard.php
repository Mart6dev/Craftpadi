<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user information
$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'] ?? 'customer';

// Get user details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Get user-specific data
if ($user_type === 'artisan') {
    $stmt = $conn->prepare("SELECT * FROM artisans WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $artisan_data = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CraftPadi</title>
    <link rel="stylesheet" href="assets/css/liquid-glass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <section style="padding: 120px 0 60px;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            
            <!-- Welcome Section -->
            <div style="margin-bottom: 40px;">
                <h1 style="font-size: 36px; font-weight: 900; color: var(--text-dark); margin-bottom: 10px;">
                    Welcome back, <span style="background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?php echo htmlspecialchars($user['full_name']); ?></span>
                </h1>
                <p style="color: #666; font-size: 18px;">Manage your CraftPadi account and activities</p>
            </div>

            <?php if ($user_type === 'artisan'): ?>
            <!-- Artisan Dashboard -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px;">
                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;"><?php echo $artisan_data['total_jobs']; ?></h3>
                            <p style="color: #666; font-size: 14px;">Total Jobs</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-briefcase" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;"><?php echo $artisan_data['rating']; ?></h3>
                            <p style="color: #666; font-size: 14px;">Rating</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-star" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;"><?php echo $artisan_data['level']; ?></h3>
                            <p style="color: #666; font-size: 14px;">Level</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-trophy" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;"><?php echo $artisan_data['is_online'] ? 'Online' : 'Offline'; ?></h3>
                            <p style="color: #666; font-size: 14px;">Status</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-circle" style="color: <?php echo $artisan_data['is_online'] ? '#10B981' : '#6B7280'; ?>; font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="liquid-panel">
                <h2 style="color: var(--text-dark); margin-bottom: 25px;">Quick Actions</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <a href="portfolio.php" class="btn-liquid" style="text-align: center;">
                        <i class="fas fa-images"></i> My Portfolio
                    </a>
                    <a href="bookings.php" class="btn-liquid" style="text-align: center;">
                        <i class="fas fa-calendar"></i> My Bookings
                    </a>
                    <a href="earnings.php" class="btn-liquid" style="text-align: center;">
                        <i class="fas fa-wallet"></i> My Earnings
                    </a>
                    <a href="profile.php" class="btn-liquid-outline" style="text-align: center;">
                        <i class="fas fa-user"></i> Edit Profile
                    </a>
                </div>
            </div>

            <?php else: ?>
            <!-- Customer Dashboard -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px;">
                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;">0</h3>
                            <p style="color: #666; font-size: 14px;">Active Bookings</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-calendar" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">0</h3>
                            <p style="color: #666; font-size: 14px;">Completed Jobs</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check-circle" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--primary-purple); margin-bottom: 5px;">0</h3>
                            <p style="color: #666; font-size: 14px;">Saved Artisans</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(120, 40, 200, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-heart" style="color: var(--primary-purple); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>

                <div class="liquid-panel">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <h3 style="font-size: 32px; font-weight: 900; color: var(--accent-orange); margin-bottom: 5px;">New</h3>
                            <p style="color: #666; font-size: 14px;">Member Status</p>
                        </div>
                        <div style="width: 60px; height: 60px; background: rgba(255, 107, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user" style="color: var(--accent-orange); font-size: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="liquid-panel">
                <h2 style="color: var(--text-dark); margin-bottom: 25px;">Quick Actions</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <a href="services.php" class="btn-liquid" style="text-align: center;">
                        <i class="fas fa-search"></i> Find Services
                    </a>
                    <a href="artisans.php" class="btn-liquid" style="text-align: center;">
                        <i class="fas fa-users"></i> Find Artisans
                    </a>
                    <a href="book-service.php" class="btn-liquid" style="text-align: center;">
                        <i class="fas fa-plus"></i> Book Service
                    </a>
                    <a href="profile.php" class="btn-liquid-outline" style="text-align: center;">
                        <i class="fas fa-user"></i> My Profile
                    </a>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
