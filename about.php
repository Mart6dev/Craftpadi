<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | CraftPadi</title>
    <link rel="stylesheet" href="assets/css/liquid-glass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <section class="liquid-hero">
        <div class="liquid-hero-content">
            
            <div class="liquid-badge">
                <i class="fas fa-info-circle"></i> About CraftPadi
            </div>

            <h1 class="liquid-title">
                Ghana's <span>Premium</span> Artisan Network
            </h1>

            <p class="liquid-subtitle">
                Connecting you with verified, skilled professionals for all your home service needs since 2024
            </p>

        </div>
    </section>

    <!-- About Content -->
    <section class="liquid-features">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <div class="liquid-panel">
                <h2 style="font-size: 36px; font-weight: 800; margin-bottom: 20px; color: var(--text-dark);">
                    Our <span style="background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Mission</span>
                </h2>
                <p style="font-size: 18px; line-height: 1.6; color: #666; margin-bottom: 30px;">
                    To revolutionize Ghana's home service industry by connecting customers with verified, skilled artisans through a secure, transparent, and technology-driven platform that builds trust and delivers exceptional results.
                </p>
                
                <h3 style="font-size: 28px; font-weight: 700; margin-bottom: 20px; color: var(--text-dark);">Why Choose CraftPadi?</h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-top: 40px;">
                    <div style="text-align: center;">
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 32px; color: white;">
                            <i class="fas fa-shield-check"></i>
                        </div>
                        <h4 style="margin-bottom: 10px;">Verified Artisans</h4>
                        <p style="color: #666; font-size: 14px;">All artisans are thoroughly vetted and verified</p>
                    </div>
                    
                    <div style="text-align: center;">
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 32px; color: white;">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h4 style="margin-bottom: 10px;">Secure Payments</h4>
                        <p style="color: #666; font-size: 14px;">Escrow system ensures your money is safe</p>
                    </div>
                    
                    <div style="text-align: center;">
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 32px; color: white;">
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 style="margin-bottom: 10px;">Quality Guarantee</h4>
                        <p style="color: #666; font-size: 14px;">Only top-rated professionals on our platform</p>
                    </div>
                    
                    <div style="text-align: center;">
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 32px; color: white;">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4 style="margin-bottom: 10px;">24/7 Support</h4>
                        <p style="color: #666; font-size: 14px;">Customer support available round the clock</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section style="padding: 80px 0; background: linear-gradient(135deg, rgba(120, 40, 200, 0.05), rgba(255, 107, 0, 0.05));">
        <div class="container">
            <div style="text-align: center; margin-bottom: 60px;">
                <h2 style="font-size: 42px; font-weight: 800; margin-bottom: 15px;">Our <span class="text-gradient">Impact</span></h2>
                <p style="color: var(--text-muted); font-size: 18px;">Numbers that speak for themselves</p>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px;">
                <div class="liquid-panel" style="text-align: center;">
                    <h3 style="font-size: 48px; font-weight: 900; color: var(--primary-purple); margin-bottom: 10px;">5,000+</h3>
                    <p style="color: #666;">Verified Artisans</p>
                </div>
                <div class="liquid-panel" style="text-align: center;">
                    <h3 style="font-size: 48px; font-weight: 900; color: var(--accent-orange); margin-bottom: 10px;">50,000+</h3>
                    <p style="color: #666;">Happy Customers</p>
                </div>
                <div class="liquid-panel" style="text-align: center;">
                    <h3 style="font-size: 48px; font-weight: 900; color: var(--primary-purple); margin-bottom: 10px;">100,000+</h3>
                    <p style="color: #666;">Jobs Completed</p>
                </div>
                <div class="liquid-panel" style="text-align: center;">
                    <h3 style="font-size: 48px; font-weight: 900; color: var(--accent-orange); margin-bottom: 10px;">4.9/5</h3>
                    <p style="color: #666;">Average Rating</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="liquid-features">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 42px; font-weight: 800; margin-bottom: 15px;">Meet Our <span class="text-gradient">Leadership</span></h2>
            <p style="color: var(--text-muted); font-size: 18px;">The team behind CraftPadi's success</p>
        </div>
        
        <div class="liquid-features-grid">
            <div class="liquid-panel" style="text-align: center;">
                <img src="assets/images/team/ceo.jpg" alt="CEO" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 20px;">
                <h3 style="margin-bottom: 10px;">Martin Osei</h3>
                <p style="color: var(--accent-orange); font-weight: 600; margin-bottom: 10px;">CEO & Founder</p>
                <p style="color: #666; font-size: 14px;">Visionary leader with 15+ years in tech and home services</p>
            </div>
            
            <div class="liquid-panel" style="text-align: center;">
                <img src="assets/images/team/cto.jpg" alt="CTO" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 20px;">
                <h3 style="margin-bottom: 10px;">Kwame Asante</h3>
                <p style="color: var(--accent-orange); font-weight: 600; margin-bottom: 10px;">CTO</p>
                <p style="color: #666; font-size: 14px;">Tech expert ensuring platform stability and innovation</p>
            </div>
            
            <div class="liquid-panel" style="text-align: center;">
                <img src="assets/images/team/coo.jpg" alt="COO" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 20px;">
                <h3 style="margin-bottom: 10px;">Abena Mensah</h3>
                <p style="color: var(--accent-orange); font-weight: 600; margin-bottom: 10px;">COO</p>
                <p style="color: #666; font-size: 14px;">Operations expert ensuring quality service delivery</p>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
