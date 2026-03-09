<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | CraftPadi</title>
    <link rel="stylesheet" href="assets/css/liquid-glass.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <section class="liquid-hero">
        <div class="liquid-hero-content">
            
            <div class="liquid-badge">
                <i class="fas fa-envelope"></i> Get in Touch
            </div>

            <h1 class="liquid-title">
                Contact <span>CraftPadi</span>
            </h1>

            <p class="liquid-subtitle">
                We're here to help. Reach out to us for any questions, support, or feedback.
            </p>

        </div>
    </section>

    <!-- Contact Content -->
    <section class="liquid-features">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            
            <!-- Contact Form -->
            <div class="liquid-panel">
                <h2 style="font-size: 28px; font-weight: 800; margin-bottom: 30px; color: var(--text-dark);">Send us a Message</h2>
                
                <form method="POST" action="send-message.php">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Full Name</label>
                        <input type="text" name="name" class="liquid-input" placeholder="Enter your full name" required>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Email Address</label>
                        <input type="email" name="email" class="liquid-input" placeholder="Enter your email" required>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Phone Number</label>
                        <input type="tel" name="phone" class="liquid-input" placeholder="Enter your phone number">
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Subject</label>
                        <select name="subject" class="liquid-input" required>
                            <option value="">Select a subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="support">Technical Support</option>
                            <option value="booking">Booking Issue</option>
                            <option value="payment">Payment Question</option>
                            <option value="partnership">Partnership</option>
                            <option value="feedback">Feedback</option>
                        </select>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-dark); font-weight: 600; margin-bottom: 8px;">Message</label>
                        <textarea name="message" class="liquid-input" rows="5" placeholder="Type your message here" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-liquid" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
            
            <!-- Contact Information -->
            <div>
                <div class="liquid-panel" style="margin-bottom: 30px;">
                    <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 20px; color: var(--text-dark);">
                        <i class="fas fa-map-marker-alt" style="color: var(--primary-purple); margin-right: 10px;"></i>
                        Office Location
                    </h3>
                    <p style="color: #666; line-height: 1.6;">
                        CraftPadi Headquarters<br>
                        123 Liberation Road, Airport Residential<br>
                        Accra, Ghana<br>
                        P.O. Box GP 12345, Accra
                    </p>
                </div>
                
                <div class="liquid-panel" style="margin-bottom: 30px;">
                    <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 20px; color: var(--text-dark);">
                        <i class="fas fa-phone" style="color: var(--primary-purple); margin-right: 10px;"></i>
                        Phone Support
                    </h3>
                    <p style="color: #666; line-height: 1.6;">
                        <strong>Main:</strong> +233 30 123 4567<br>
                        <strong>Support:</strong> +233 50 987 6543<br>
                        <strong>WhatsApp:</strong> +233 24 567 8901
                    </p>
                </div>
                
                <div class="liquid-panel" style="margin-bottom: 30px;">
                    <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 20px; color: var(--text-dark);">
                        <i class="fas fa-envelope" style="color: var(--primary-purple); margin-right: 10px;"></i>
                        Email Addresses
                    </h3>
                    <p style="color: #666; line-height: 1.6;">
                        <strong>General:</strong> info@craftpadi.com<br>
                        <strong>Support:</strong> support@craftpadi.com<br>
                        <strong>Partnerships:</strong> partners@craftpadi.com
                    </p>
                </div>
                
                <div class="liquid-panel">
                    <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 20px; color: var(--text-dark);">
                        <i class="fas fa-clock" style="color: var(--primary-purple); margin-right: 10px;"></i>
                        Business Hours
                    </h3>
                    <p style="color: #666; line-height: 1.6;">
                        <strong>Monday - Friday:</strong> 8:00 AM - 6:00 PM<br>
                        <strong>Saturday:</strong> 9:00 AM - 4:00 PM<br>
                        <strong>Sunday:</strong> 10:00 AM - 2:00 PM<br>
                        <strong>Emergency:</strong> 24/7 Support Available
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section style="padding: 80px 0; background: linear-gradient(135deg, rgba(120, 40, 200, 0.05), rgba(255, 107, 0, 0.05));">
        <div class="container">
            <div style="text-align: center; margin-bottom: 60px;">
                <h2 style="font-size: 42px; font-weight: 800; margin-bottom: 15px;">Frequently Asked <span class="text-gradient">Questions</span></h2>
                <p style="color: var(--text-muted); font-size: 18px;">Quick answers to common questions</p>
            </div>
            
            <div style="max-width: 800px; margin: 0 auto;">
                <div class="liquid-panel" style="margin-bottom: 20px;">
                    <h4 style="color: var(--primary-purple); margin-bottom: 10px;">How do I become a verified artisan on CraftPadi?</h4>
                    <p style="color: #666;">Simply sign up as an artisan, complete your profile, upload your ID card, and our team will verify your credentials within 24-48 hours.</p>
                </div>
                
                <div class="liquid-panel" style="margin-bottom: 20px;">
                    <h4 style="color: var(--primary-purple); margin-bottom: 10px;">What payment methods do you accept?</h4>
                    <p style="color: #666;">We accept all major mobile money providers (MTN, Vodafone, AirtelTigo) and card payments through our secure payment gateway.</p>
                </div>
                
                <div class="liquid-panel" style="margin-bottom: 20px;">
                    <h4 style="color: var(--primary-purple); margin-bottom: 10px;">How does the escrow system work?</h4>
                    <p style="color: #666;">Your payment is held in secure escrow until the job is completed to your satisfaction. Only then do we release payment to the artisan.</p>
                </div>
                
                <div class="liquid-panel">
                    <h4 style="color: var(--primary-purple); margin-bottom: 10px;">What if I'm not satisfied with the work?</h4>
                    <p style="color: #666;">We have a dispute resolution process. Our team will mediate between you and the artisan to ensure a fair resolution.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
