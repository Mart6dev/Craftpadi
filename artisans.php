<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artisans | CraftPadi</title>
    <link rel="stylesheet" href="assets/css/liquid-glass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <section class="liquid-hero">
        <div class="liquid-hero-content">
            
            <div class="liquid-badge">
                <i class="fas fa-users"></i> Verified Artisans
            </div>

            <h1 class="liquid-title">
                Meet Our <span>Master Artisans</span>
            </h1>

            <p class="liquid-subtitle">
                Connect with Ghana's most skilled and trusted professionals for your home service needs
            </p>

        </div>
    </section>

    <!-- Artisans Grid -->
    <section class="liquid-features">
        <div class="liquid-features-grid">
            <?php
            if ($conn) {
                $stmt = $conn->prepare("SELECT * FROM artisans WHERE is_active = 1 AND is_verified = 1 ORDER BY rating DESC LIMIT 12");
                $stmt->execute();
                $artisans = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                
                foreach ($artisans as $artisan):
            ?>
            <div class="liquid-feature-card">
                <div style="text-align: center; margin-bottom: 20px;">
                    <img src="<?php echo htmlspecialchars($artisan['profile_photo'] ?? 'assets/images/avatar-placeholder.jpg'); ?>" 
                         alt="<?php echo htmlspecialchars($artisan['full_name']); ?>" 
                         style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-purple);">
                </div>
                <h3 class="liquid-feature-title"><?php echo htmlspecialchars($artisan['full_name']); ?></h3>
                <div style="margin-bottom: 15px;">
                    <div style="color: var(--accent-orange); font-size: 14px;">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="<?php echo $i <= $artisan['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                        <?php endfor; ?>
                        <span style="margin-left: 5px;"><?php echo number_format($artisan['rating'], 1); ?></span>
                    </div>
                </div>
                <p class="liquid-feature-desc">
                    <strong>Skills:</strong> <?php echo htmlspecialchars($artisan['skills']); ?><br>
                    <strong>Location:</strong> <?php echo htmlspecialchars($artisan['city']); ?><br>
                    <strong>Experience:</strong> <?php echo $artisan['experience_years']; ?> years
                </p>
                <div style="margin-top: 20px;">
                    <span style="background: rgba(120, 40, 200, 0.1); color: var(--primary-purple); padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                        <?php echo $artisan['total_jobs']; ?> Jobs Completed
                    </span>
                </div>
                <div style="margin-top: 20px;">
                    <a href="artisan-profile.php?id=<?php echo $artisan['id']; ?>" class="btn-liquid">
                        View Profile <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                    </a>
                </div>
            </div>
            <?php 
                endforeach;
                $stmt->close();
            } else {
                echo "<p>Artisans temporarily unavailable. Please try again later.</p>";
            }
            ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
