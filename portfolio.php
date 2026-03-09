<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | CraftPadi</title>
    <link rel="stylesheet" href="assets/css/liquid-glass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <section class="liquid-hero">
        <div class="liquid-hero-content">
            
            <div class="liquid-badge">
                <i class="fas fa-images"></i> Portfolio Showcase
            </div>

            <h1 class="liquid-title">
                Our <span>Recent Work</span>
            </h1>

            <p class="liquid-subtitle">
                Browse our portfolio of completed projects and see the quality of our artisans' craftsmanship
            </p>

        </div>
    </section>

    <!-- Portfolio Grid -->
    <section class="liquid-features">
        <div class="liquid-features-grid">
            <?php
            if ($conn) {
                $stmt = $conn->prepare("
                    SELECT p.*, a.full_name as artisan_name, a.profile_photo, a.rating, s.name as service_name
                    FROM portfolio_projects p 
                    LEFT JOIN artisans a ON p.artisan_id = a.id 
                    LEFT JOIN services s ON p.service_id = s.id 
                    WHERE p.status = 'published' 
                    ORDER BY p.created_at DESC 
                    LIMIT 12
                ");
                $stmt->execute();
                $projects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                
                foreach ($projects as $project):
                    $images = json_decode($project['images'] ?? '[]', true);
                    $featured_image = !empty($images) ? $images[0] : 'assets/images/project-placeholder.jpg';
            ?>
            <div class="liquid-feature-card">
                <div style="position: relative; margin-bottom: 20px;">
                    <img src="<?php echo htmlspecialchars($featured_image); ?>" 
                         alt="<?php echo htmlspecialchars($project['title']); ?>" 
                         style="width: 100%; height: 200px; object-fit: cover; border-radius: 16px;">
                    <?php if ($project['is_featured']): ?>
                    <div style="position: absolute; top: 10px; right: 10px; background: var(--accent-orange); color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                        <i class="fas fa-star"></i> Featured
                    </div>
                    <?php endif; ?>
                </div>
                <h3 class="liquid-feature-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; align-items: center; gap: 10px; color: #666; font-size: 14px;">
                        <img src="<?php echo htmlspecialchars($project['profile_photo'] ?? 'assets/images/avatar-placeholder.jpg'); ?>" 
                             alt="<?php echo htmlspecialchars($project['artisan_name']); ?>" 
                             style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover;">
                        <span><?php echo htmlspecialchars($project['artisan_name']); ?></span>
                        <span style="color: var(--accent-orange);">•</span>
                        <span><?php echo htmlspecialchars($project['service_name']); ?></span>
                    </div>
                </div>
                <p class="liquid-feature-desc">
                    <?php echo htmlspecialchars(substr($project['description'], 0, 100)) . '...'; ?>
                </p>
                <div style="margin-top: 15px; display: flex; gap: 10px; align-items: center;">
                    <span style="color: #666; font-size: 12px;">
                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($project['city']); ?>
                    </span>
                    <span style="color: #666; font-size: 12px;">
                        <i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($project['project_date'])); ?>
                    </span>
                </div>
                <div style="margin-top: 20px;">
                    <a href="project-details.php?id=<?php echo $project['id']; ?>" class="btn-liquid">
                        View Project <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                    </a>
                </div>
            </div>
            <?php 
                endforeach;
                $stmt->close();
            } else {
                echo "<p>Portfolio temporarily unavailable. Please try again later.</p>";
            }
            ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
