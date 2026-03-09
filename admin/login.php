<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | CraftPadi</title>
    <link rel="stylesheet" href="../assets/css/liquid-glass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: linear-gradient(135deg, #7828C8 0%, #FF6B00 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center;">

    <div class="liquid-panel" style="max-width: 400px; width: 100%; margin: 20px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 32px; color: white;">
                <i class="fas fa-cog"></i>
            </div>
            <h1 style="color: var(--text-dark); font-size: 28px; font-weight: 900; margin-bottom: 10px;">
                Admin <span style="background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Portal</span>
            </h1>
            <p style="color: #666; font-size: 14px;">CraftPadi Administration Dashboard</p>
        </div>

        <form method="POST" action="dashboard.php">
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Email Address</label>
                <div style="position: relative;">
                    <i class="fas fa-envelope" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--primary-purple);"></i>
                    <input type="email" name="email" class="liquid-input" placeholder="admin@craftpadi.com" style="padding-left: 45px;" required>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Password</label>
                <div style="position: relative;">
                    <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--primary-purple);"></i>
                    <input type="password" name="password" class="liquid-input" placeholder="Enter your password" style="padding-left: 45px;" required>
                </div>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: flex; align-items: center; color: var(--text-dark); font-size: 14px;">
                    <input type="checkbox" style="margin-right: 8px;">
                    Remember me for 30 days
                </label>
            </div>

            <button type="submit" class="btn-liquid" style="width: 100%; margin-bottom: 15px;">
                <i class="fas fa-sign-in-alt"></i> Sign In to Dashboard
            </button>

            <div style="text-align: center;">
                <a href="../index.php" style="color: var(--primary-purple); text-decoration: none; font-size: 14px;">
                    <i class="fas fa-arrow-left"></i> Back to CraftPadi
                </a>
            </div>
        </form>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--glass-border); text-align: center;">
            <p style="color: #666; font-size: 12px; margin-bottom: 10px;">Demo Credentials</p>
            <div style="background: rgba(120, 40, 200, 0.1); padding: 10px; border-radius: 12px; font-size: 12px;">
                <strong>Email:</strong> admin@craftpadi.com<br>
                <strong>Password:</strong> admin123
            </div>
        </div>
    </div>

</body>
</html>
