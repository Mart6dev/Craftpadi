<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CraftPadi</title>
    <link rel="stylesheet" href="assets/css/liquid-glass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <section class="liquid-hero">
        <div class="liquid-hero-content">
            
            <div class="liquid-badge">
                <i class="fas fa-sign-in-alt"></i> Welcome Back
            </div>

            <h1 class="liquid-title">
                Sign In to <span>CraftPadi</span>
            </h1>

            <p class="liquid-subtitle">
                Access your account and manage your home service requests
            </p>

            <div class="liquid-panel" style="max-width: 400px; margin: 0 auto;">
                <form method="POST" action="dashboard.php">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Email Address</label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--primary-purple);"></i>
                            <input type="email" name="email" class="liquid-input" placeholder="Enter your email" style="padding-left: 45px;" required>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Password</label>
                        <div style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--primary-purple);"></i>
                            <input type="password" name="password" class="liquid-input" placeholder="Enter your password" style="padding-left: 45px;" required>
                        </div>
                    </div>

                    <div style="margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center;">
                        <label style="display: flex; align-items: center; color: var(--text-dark); font-size: 14px;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Remember me
                        </label>
                        <a href="#" style="color: var(--primary-purple); text-decoration: none; font-size: 14px;">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn-liquid" style="width: 100%; margin-bottom: 20px;">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>

                    <div style="text-align: center; padding-top: 20px; border-top: 1px solid var(--glass-border);">
                        <p style="color: #666; font-size: 14px; margin-bottom: 15px;">Don't have an account?</p>
                        <a href="register.php" class="btn-liquid-outline">
                            <i class="fas fa-user-plus"></i> Create Account
                        </a>
                    </div>
                </form>
            </div>
            
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
