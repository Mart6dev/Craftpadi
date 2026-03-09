<header class="liquid-header">
    <nav class="liquid-nav">
        <div class="liquid-brand">
            <i class="fas fa-tools"></i>
            <span>CraftPadi</span>
        </div>

        <ul class="liquid-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="artisans.php">Artisans</a></li>
            <li><a href="portfolio.php">Portfolio</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="btn-liquid" style="padding: 12px 24px; font-size: 14px;">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
