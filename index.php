<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CraftPadi | Premium Artisan Network</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-purple: #7828C8;
            --primary-dark: #4A148C;
            --accent-orange: #FF6B00;
            --accent-glow: rgba(255, 107, 0, 0.4);
            --glass-white: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.4);
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, sans-serif;
            background: #f8fafc;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Ambient Mesh Background */
        .ambient-bg {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: -1;
            background: radial-gradient(circle at 15% 50%, rgba(120, 40, 200, 0.08), transparent 25%),
                        radial-gradient(circle at 85% 30%, rgba(255, 107, 0, 0.08), transparent 25%);
        }

        /* Ultra Premium Glass Panel */
        .glass-panel {
            background: linear-gradient(135deg, rgba(255,255,255,0.4), rgba(255,255,255,0.1));
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.8);
            transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .glass-panel:hover {
            transform: translateY(-8px);
            box-shadow: 0 40px 80px rgba(120, 40, 200, 0.15), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(120, 40, 200, 0.3);
        }

        /* Liquid Gradients */
        .text-gradient {
            background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-liquid {
            background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange));
            color: white;
            border: none;
            border-radius: 50px;
            padding: 18px 40px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 15px 30px var(--accent-glow);
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-liquid:hover {
            transform: scale(1.05) translateY(-2px);
            box-shadow: 0 20px 40px rgba(255, 107, 0, 0.6);
        }

        /* Floating Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .floating-element { animation: float 6s ease-in-out infinite; }
        .floating-element.delay { animation-delay: 3s; }

        /* Container & Grid */
        .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 60px;
        }

        /* Navigation */
        .nav-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }

        .brand {
            display: flex;
            align-items: center;
            font-size: 28px;
            font-weight: 900;
            color: var(--text-dark);
            text-decoration: none;
        }

        .brand i {
            color: var(--primary-purple);
            margin-right: 12px;
            font-size: 32px;
        }

        .brand span {
            background: linear-gradient(135deg, var(--primary-purple), var(--accent-orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 32px;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        .nav-menu a {
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .nav-menu a:hover {
            color: var(--primary-purple);
        }

        /* Footer */
        .footer {
            background: var(--primary-dark);
            color: white;
            padding: 80px 0 40px;
            margin-top: 100px;
        }

        .footer-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer-section h3 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--accent-orange);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 40px;
            margin-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
        }
    </style>
</head>
<body>

    <div class="ambient-bg"></div>

    <!-- Navigation -->
    <header class="nav-header">
        <nav class="nav-container">
            <div class="brand">
                <i class="fas fa-tools"></i>
                <span>CraftPadi</span>
            </div>

            <ul class="nav-menu">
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

    <section style="position: relative; padding: 180px 0 120px; overflow: hidden;">
        <div class="container" style="position: relative; z-index: 2; text-align: center;">
            
            <div style="display: inline-flex; align-items: center; background: white; padding: 8px 20px; border-radius: 50px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); margin-bottom: 30px; font-weight: 600; font-size: 14px; color: var(--primary-purple);">
                <span style="display: inline-block; width: 8px; height: 8px; background: #10B981; border-radius: 50%; margin-right: 10px; box-shadow: 0 0 10px #10B981;"></span>
                Over 5,000 Verified Artisans in Kumasi & Accra
            </div>

            <h1 style="font-size: clamp(48px, 6vw, 76px); font-weight: 900; line-height: 1.05; letter-spacing: -2px; margin-bottom: 30px;">
                Your Home Deserves <br>
                <span class="text-gradient">Master Craftsmanship.</span>
            </h1>

            <p style="font-size: 20px; color: var(--text-muted); max-width: 650px; margin: 0 auto 50px; line-height: 1.6;">
                Don't gamble with your property. Book ID-verified, highly-rated professionals in under 60 seconds with our escrow-protected booking system.
            </p>

            <div class="glass-panel" style="max-width: 800px; margin: 0 auto; padding: 12px; display: flex; align-items: center; border-radius: 60px; position: relative; z-index: 10;">
                <div style="flex: 1; display: flex; align-items: center; padding: 0 20px;">
                    <i class="fas fa-search" style="color: var(--primary-purple); font-size: 20px; margin-right: 15px;"></i>
                    <input type="text" placeholder="What do you need expertly fixed today? (e.g., Plumbing, AC Repair)" style="border: none; background: transparent; width: 100%; font-size: 18px; outline: none; color: var(--text-dark); font-family: inherit;">
                </div>
                <button class="btn-liquid">Find a Padi <i class="fas fa-arrow-right" style="margin-left: 8px;"></i></button>
            </div>

            <div class="glass-panel floating-element" style="position: absolute; top: 10%; left: 5%; padding: 15px 25px; border-radius: 20px; display: flex; align-items: center; gap: 15px;">
                <div style="background: rgba(120,40,200,0.1); padding: 12px; border-radius: 50%; color: var(--primary-purple);"><i class="fas fa-shield-check fa-lg"></i></div>
                <div style="text-align: left;">
                    <div style="font-weight: 800; font-size: 18px;">100% Vetted</div>
                    <div style="font-size: 12px; color: var(--text-muted);">Ghana Card Verified</div>
                </div>
            </div>

            <div class="glass-panel floating-element delay" style="position: absolute; bottom: 20%; right: 5%; padding: 15px 25px; border-radius: 20px; display: flex; align-items: center; gap: 15px;">
                <div style="background: rgba(255,107,0,0.1); padding: 12px; border-radius: 50%; color: var(--accent-orange);"><i class="fas fa-star fa-lg"></i></div>
                <div style="text-align: left;">
                    <div style="font-weight: 800; font-size: 18px;">4.9/5 Rating</div>
                    <div style="font-size: 12px; color: var(--text-muted);">From 10k+ Reviews</div>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 100px 0; position: relative;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 60px;">
                <h2 style="font-size: 42px; font-weight: 800; margin-bottom: 15px;">Top Requested <span class="text-gradient">Services</span></h2>
                <p style="color: var(--text-muted); font-size: 18px;">Transparent pricing. Zero hidden fees. Exceptional results.</p>
            </div>

            <div class="services-grid">
                <div class="glass-panel" style="padding: 40px; text-align: left; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -20px; right: -20px; font-size: 120px; opacity: 0.05; color: var(--primary-purple);"><i class="fas fa-faucet-drip"></i></div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: var(--primary-dark); margin-bottom: 25px;">
                        <i class="fas fa-wrench"></i>
                    </div>
                    <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 10px;">Expert Plumbing</h3>
                    <p style="color: var(--text-muted); margin-bottom: 25px; line-height: 1.6;">Leak repairs, pipe installations, and emergency drainage unblocking.</p>
                    <a href="#" style="color: var(--primary-purple); font-weight: 700; text-decoration: none;">Book Now <i class="fas fa-arrow-right" style="margin-left: 5px;"></i></a>
                </div>

                <div class="glass-panel" style="padding: 40px; text-align: left; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -20px; right: -20px; font-size: 120px; opacity: 0.05; color: var(--accent-orange);"><i class="fas fa-bolt"></i></div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #ffd3a5 0%, #fd6585 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #b92b27; margin-bottom: 25px;">
                        <i class="fas fa-plug"></i>
                    </div>
                    <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 10px;">Electrical Works</h3>
                    <p style="color: var(--text-muted); margin-bottom: 25px; line-height: 1.6;">Wiring, lighting installations, generator setups, and fault finding.</p>
                    <a href="#" style="color: var(--accent-orange); font-weight: 700; text-decoration: none;">Book Now <i class="fas fa-arrow-right" style="margin-left: 5px;"></i></a>
                </div>

                <div class="glass-panel" style="padding: 40px; text-align: left; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -20px; right: -20px; font-size: 120px; opacity: 0.05; color: #10B981;"><i class="fas fa-broom"></i></div>
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #a8ff78 0%, #78ffd6 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #0f9b0f; margin-bottom: 25px;">
                        <i class="fas fa-sparkles"></i>
                    </div>
                    <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 10px;">Deep Cleaning</h3>
                    <p style="color: var(--text-muted); margin-bottom: 25px; line-height: 1.6;">Post-construction cleaning, upholstery, and total home sanitization.</p>
                    <a href="#" style="color: #10B981; font-weight: 700; text-decoration: none;">Book Now <i class="fas fa-arrow-right" style="margin-left: 5px;"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 80px 0;">
        <div class="container">
            <div class="glass-panel" style="background: var(--primary-dark); color: white; border: none; padding: 60px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 40px;">
                <div style="flex: 1; min-width: 300px;">
                    <h2 style="font-size: 36px; font-weight: 800; margin-bottom: 20px;">Your Money is <span style="color: var(--accent-orange);">100% Secure.</span></h2>
                    <p style="font-size: 18px; line-height: 1.6; opacity: 0.9;">With CraftPadi Escrow, the artisan doesn't get paid until you confirm the job is completely finished and you are perfectly satisfied.</p>
                </div>
                <div style="flex: 1; display: flex; gap: 20px; min-width: 300px;">
                    <div style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 20px; text-align: center; flex: 1;">
                        <i class="fas fa-lock" style="font-size: 40px; color: var(--accent-orange); margin-bottom: 15px;"></i>
                        <h4 style="font-weight: 700; margin-bottom: 10px;">Secure Pay</h4>
                        <p style="font-size: 14px; opacity: 0.8;">Mobile Money & Cards</p>
                    </div>
                    <div style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 20px; text-align: center; flex: 1;">
                        <i class="fas fa-map-marker-alt" style="font-size: 40px; color: var(--accent-orange); margin-bottom: 15px;"></i>
                        <h4 style="font-weight: 700; margin-bottom: 10px;">Live Tracking</h4>
                        <p style="font-size: 14px; opacity: 0.8;">Watch them arrive</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>CraftPadi</h3>
                <p style="color: rgba(255, 255, 255, 0.8); line-height: 1.6;">
                    Ghana's premium platform connecting you with verified artisans for all your home service needs.
                </p>
                <div style="margin-top: 20px;">
                    <a href="#" style="color: var(--accent-orange); font-size: 20px; margin-right: 15px;"><i class="fab fa-facebook"></i></a>
                    <a href="#" style="color: var(--accent-orange); font-size: 20px; margin-right: 15px;"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="color: var(--accent-orange); font-size: 20px; margin-right: 15px;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color: var(--accent-orange); font-size: 20px;"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h3>Services</h3>
                <ul class="footer-links">
                    <li><a href="services.php?service=plumbing">Plumbing Services</a></li>
                    <li><a href="services.php?service=electrical">Electrical Work</a></li>
                    <li><a href="services.php?service=carpentry">Carpentry</a></li>
                    <li><a href="services.php?service=painting">Painting</a></li>
                    <li><a href="services.php?service=hvac">HVAC Services</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="artisans.php">Find Artisans</a></li>
                    <li><a href="portfolio.php">Portfolio</a></li>
                    <li><a href="pricing.php">Pricing</a></li>
                    <li><a href="blog.php">Blog</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Support</h3>
                <ul class="footer-links">
                    <li><a href="help.php">Help Center</a></li>
                    <li><a href="faq.php">FAQ</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="terms.php">Terms of Service</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 CraftPadi. All rights reserved. Made with <i class="fas fa-heart" style="color: var(--accent-orange);"></i> in Ghana</p>
        </div>
    </footer>

</body>
</html>
