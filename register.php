<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | CraftPadi</title>
    <link rel="stylesheet" href="assets/css/liquid-glass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <section class="liquid-hero">
        <div class="liquid-hero-content">
            
            <div class="liquid-badge">
                <i class="fas fa-user-plus"></i> Join CraftPadi
            </div>

            <h1 class="liquid-title">
                Create Your <span>Account</span>
            </h1>

            <p class="liquid-subtitle">
                Join Ghana's premium artisan network and get expert services for your home
            </p>

            <div class="liquid-panel" style="max-width: 500px; margin: 0 auto;">
                <form method="POST" action="dashboard.php">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Account Type</label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <label style="position: relative; cursor: pointer;">
                                <input type="radio" name="user_type" value="customer" checked style="position: absolute; opacity: 0;">
                                <div style="border: 2px solid var(--glass-border); border-radius: 12px; padding: 15px; text-align: center; transition: all 0.3s;">
                                    <i class="fas fa-user" style="color: var(--primary-purple); font-size: 24px; margin-bottom: 5px; display: block;"></i>
                                    <span style="color: var(--text-dark); font-weight: 600;">Customer</span>
                                </div>
                            </label>
                            <label style="position: relative; cursor: pointer;">
                                <input type="radio" name="user_type" value="artisan" style="position: absolute; opacity: 0;">
                                <div style="border: 2px solid var(--glass-border); border-radius: 12px; padding: 15px; text-align: center; transition: all 0.3s;">
                                    <i class="fas fa-tools" style="color: var(--accent-orange); font-size: 24px; margin-bottom: 5px; display: block;"></i>
                                    <span style="color: var(--text-dark); font-weight: 600;">Artisan</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Full Name</label>
                        <div style="position: relative;">
                            <i class="fas fa-user" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--primary-purple);"></i>
                            <input type="text" name="full_name" class="liquid-input" placeholder="Enter your full name" style="padding-left: 45px;" required>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Email Address</label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--primary-purple);"></i>
                            <input type="email" name="email" class="liquid-input" placeholder="Enter your email" style="padding-left: 45px;" required>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Phone Number</label>
                        <div style="position: relative;">
                            <i class="fas fa-phone" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--primary-purple);"></i>
                            <input type="tel" name="phone" class="liquid-input" placeholder="Enter your phone number" style="padding-left: 45px;" required>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Password</label>
                        <div style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--primary-purple);"></i>
                            <input type="password" name="password" class="liquid-input" placeholder="Create a password" style="padding-left: 45px;" required>
                        </div>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Confirm Password</label>
                        <div style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--primary-purple);"></i>
                            <input type="password" name="confirm_password" class="liquid-input" placeholder="Confirm your password" style="padding-left: 45px;" required>
                        </div>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label style="display: flex; align-items: center; color: var(--text-dark); font-size: 14px;">
                            <input type="checkbox" style="margin-right: 8px;" required>
                            I agree to the <a href="terms.php" style="color: var(--primary-purple);">Terms of Service</a> and <a href="privacy.php" style="color: var(--primary-purple);">Privacy Policy</a>
                        </label>
                    </div>

                    <button type="submit" class="btn-liquid" style="width: 100%; margin-bottom: 20px;">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>

                    <div style="text-align: center; padding-top: 20px; border-top: 1px solid var(--glass-border);">
                        <p style="color: #666; font-size: 14px; margin-bottom: 15px;">Already have an account?</p>
                        <a href="login.php" class="btn-liquid-outline">
                            <i class="fas fa-sign-in-alt"></i> Sign In
                        </a>
                    </div>
                </form>
            </div>
            
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
