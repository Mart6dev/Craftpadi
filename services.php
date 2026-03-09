<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | CraftPadi</title>
    <link rel="stylesheet" href="assets/css/liquid-glass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <section class="liquid-hero">
        <div class="liquid-hero-content">
            
            <div class="liquid-badge">
                <i class="fas fa-tools"></i> Our Premium Services
            </div>

            <h1 class="liquid-title">
                Professional <span>Services</span> for Every Need
            </h1>

            <p class="liquid-subtitle">
                From minor repairs to major installations, our verified artisans deliver excellence with every project
            </p>

        </div>
    </section>

    <!-- Services Grid -->
    <section class="liquid-features">
        <div class="liquid-features-grid">
            <?php
            if ($conn) {
                $stmt = $conn->prepare("SELECT * FROM services WHERE is_active = 1 ORDER BY name");
                $stmt->execute();
                $services = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                
                foreach ($services as $service):
            ?>
            <div class="liquid-feature-card">
                <div class="liquid-feature-icon">
                    <i class="<?php echo $service['icon']; ?>"></i>
                </div>
                <h3 class="liquid-feature-title"><?php echo htmlspecialchars($service['name']); ?></h3>
                <p class="liquid-feature-desc"><?php echo htmlspecialchars($service['description']); ?></p>
                <div style="margin-top: 20px;">
                    <span style="background: rgba(120, 40, 200, 0.1); color: var(--primary-purple); padding: 6px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">
                        <?php echo htmlspecialchars($service['price_range'] ?? 'Contact for pricing'); ?>
                    </span>
                </div>
                <div style="margin-top: 20px;">
                    <a href="book-service.php?service=<?php echo urlencode($service['name']); ?>" class="btn-liquid">
                        Book Now <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                    </a>
                </div>
            </div>
            <?php 
                endforeach;
                $stmt->close();
            } else {
                echo "<p>Services temporarily unavailable. Please try again later.</p>";
            }
            ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
