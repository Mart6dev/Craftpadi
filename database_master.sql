-- CRAFTPADI MASTER DATABASE SETUP
-- Ultra-Premium Platform Foundation for Escrow, GPS, Leveling & More

-- Create Database
CREATE DATABASE IF NOT EXISTS craftpadi_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE craftpadi_db;

-- Users Table (Core Authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(36) UNIQUE NOT NULL,  -- For API & Mobile App
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20) UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    user_type ENUM('customer', 'artisan', 'admin') DEFAULT 'customer',
    is_active BOOLEAN DEFAULT TRUE,
    is_verified BOOLEAN DEFAULT FALSE,
    verification_token VARCHAR(255),
    email_verified_at TIMESTAMP NULL,
    phone_verified_at TIMESTAMP NULL,
    profile_photo VARCHAR(255),
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login_at TIMESTAMP NULL,
    
    INDEX idx_email (email),
    INDEX idx_phone (phone),
    INDEX idx_type (user_type),
    INDEX idx_active (is_active),
    INDEX idx_verified (is_verified),
    INDEX idx_uuid (uuid)
);

-- Artisans Table (Enhanced with Leveling System)
CREATE TABLE IF NOT EXISTS artisans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    artisan_code VARCHAR(20) UNIQUE NOT NULL,  -- CPD-001 format
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    whatsapp VARCHAR(20),
    skills TEXT,  -- JSON array of skills
    specialties TEXT,  -- JSON array of specialties
    experience_years INT DEFAULT 0,
    city VARCHAR(100),
    region VARCHAR(100),
    digital_address VARCHAR(50),
    gps_coordinates POINT NULL,  -- For live tracking
    rating DECIMAL(3,2) DEFAULT 0.00,
    total_jobs INT DEFAULT 0,
    completed_jobs INT DEFAULT 0,
    cancelled_jobs INT DEFAULT 0,
    is_verified BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    is_online BOOLEAN DEFAULT FALSE,
    is_on_duty BOOLEAN DEFAULT FALSE,
    is_premium BOOLEAN DEFAULT FALSE,  -- For subscription tier
    profile_photo VARCHAR(255),
    id_card_photo VARCHAR(255),  -- Ghana Card verification
    bio TEXT,
    service_areas JSON,  -- Array of service areas
    working_hours JSON,  -- Working schedule
    emergency_service BOOLEAN DEFAULT FALSE,
    level ENUM('apprentice', 'journeyman', 'master', 'legend') DEFAULT 'apprentice',
    level_points INT DEFAULT 0,
    commission_rate DECIMAL(4,2) DEFAULT 10.00,  -- Varies by level
    tools_owned JSON,  -- List of professional tools
    certifications JSON,  -- Professional certificates
    bank_account JSON,  -- Bank details for payments
    mobile_money JSON,  -- MTN, Vodafone, AirtelTigo details
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_email (email),
    INDEX idx_phone (phone),
    INDEX idx_city (city),
    INDEX idx_region (region),
    INDEX idx_rating (rating),
    INDEX idx_verified (is_verified),
    INDEX idx_active (is_active),
    INDEX idx_online (is_online),
    INDEX idx_level (level),
    INDEX idx_premium (is_premium),
    INDEX idx_emergency (emergency_service),
    INDEX idx_gps (gps_coordinates)
);

-- Services Table (Enhanced)
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    category VARCHAR(100),
    icon VARCHAR(100),
    image VARCHAR(255),
    base_price DECIMAL(10,2),
    price_unit ENUM('hour', 'day', 'project', 'sq_meter') DEFAULT 'hour',
    estimated_duration VARCHAR(100),
    difficulty_level ENUM('easy', 'medium', 'hard') DEFAULT 'medium',
    required_tools JSON,  -- Tools needed for this service
    required_skills JSON,  -- Skills needed
    is_active BOOLEAN DEFAULT TRUE,
    is_popular BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_name (name),
    INDEX idx_slug (slug),
    INDEX idx_category (category),
    INDEX idx_active (is_active),
    INDEX idx_popular (is_popular),
    INDEX idx_sort (sort_order)
);

-- Portfolio Projects Table (Enhanced)
CREATE TABLE IF NOT EXISTS portfolio_projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(36) UNIQUE NOT NULL,
    artisan_id INT NOT NULL,
    service_id INT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE,
    description TEXT,
    category VARCHAR(100),
    images JSON,  -- Array of image URLs
    before_after_images JSON,  -- Before/After comparison
    videos JSON,  -- Video testimonials
    project_date DATE,
    location VARCHAR(255),
    city VARCHAR(100),
    region VARCHAR(100),
    gps_coordinates POINT NULL,
    client_name VARCHAR(255),
    client_phone VARCHAR(20),
    client_email VARCHAR(255),
    budget DECIMAL(10,2),
    actual_cost DECIMAL(10,2),
    duration VARCHAR(100),
    materials_used JSON,
    challenges TEXT,
    solutions TEXT,
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    is_featured BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    likes INT DEFAULT 0,
    shares INT DEFAULT 0,
    client_rating INT DEFAULT 0,
    client_review TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (artisan_id) REFERENCES artisans(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    INDEX idx_uuid (uuid),
    INDEX idx_artisan (artisan_id),
    INDEX idx_service (service_id),
    INDEX idx_category (category),
    INDEX idx_status (status),
    INDEX idx_featured (is_featured),
    INDEX idx_created (created_at),
    INDEX idx_city (city),
    INDEX idx_region (region),
    INDEX idx_gps (gps_coordinates)
);

-- Bookings Table (Core Escrow System)
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(36) UNIQUE NOT NULL,
    booking_reference VARCHAR(20) UNIQUE NOT NULL,  -- CPB-20240225-001
    customer_id INT NOT NULL,
    artisan_id INT NOT NULL,
    service_id INT NOT NULL,
    portfolio_project_id INT NULL,  -- If based on portfolio work
    
    -- Job Details
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    urgency_level ENUM('normal', 'urgent', 'emergency') DEFAULT 'normal',
    
    -- Location
    location_name VARCHAR(255),
    address TEXT,
    city VARCHAR(100),
    region VARCHAR(100),
    digital_address VARCHAR(50),
    gps_coordinates POINT NULL,
    special_instructions TEXT,
    
    -- Pricing & Payment
    estimated_cost DECIMAL(10,2),
    final_cost DECIMAL(10,2),
    pricing_type ENUM('fixed', 'hourly', 'quote') DEFAULT 'fixed',
    deposit_amount DECIMAL(10,2),
    deposit_paid BOOLEAN DEFAULT FALSE,
    
    -- Escrow Details
    escrow_amount DECIMAL(10,2),
    escrow_status ENUM('pending', 'held', 'released', 'refunded') DEFAULT 'pending',
    escrow_released_at TIMESTAMP NULL,
    
    -- Scheduling
    requested_date DATE,
    requested_time TIME,
    estimated_duration VARCHAR(100),
    flexible_timing BOOLEAN DEFAULT TRUE,
    
    -- Status Tracking
    status ENUM('pending', 'accepted', 'on_the_way', 'in_progress', 'completed', 'cancelled', 'disputed') DEFAULT 'pending',
    sub_status VARCHAR(100),  -- Detailed status
    
    -- Timeline
    accepted_at TIMESTAMP NULL,
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    cancelled_at TIMESTAMP NULL,
    
    -- GPS Tracking
    current_location POINT NULL,
    location_updated_at TIMESTAMP NULL,
    eta_minutes INT NULL,
    
    -- Communication
    customer_notes TEXT,
    artisan_notes TEXT,
    admin_notes TEXT,
    
    -- Reviews & Ratings
    customer_rating INT DEFAULT 0,
    customer_review TEXT,
    artisan_rating INT DEFAULT 0,
    artisan_review TEXT,
    
    -- Dispute Resolution
    dispute_status ENUM('none', 'raised', 'mediating', 'resolved') DEFAULT 'none',
    dispute_reason TEXT,
    dispute_resolution TEXT,
    
    -- Cancellation Details
    cancelled_by ENUM('customer', 'artisan', 'admin') NULL,
    cancellation_reason TEXT,
    refund_amount DECIMAL(10,2) DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (artisan_id) REFERENCES artisans(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    FOREIGN KEY (portfolio_project_id) REFERENCES portfolio_projects(id) ON DELETE SET NULL,
    
    INDEX idx_uuid (uuid),
    INDEX idx_reference (booking_reference),
    INDEX idx_customer (customer_id),
    INDEX idx_artisan (artisan_id),
    INDEX idx_service (service_id),
    INDEX idx_status (status),
    INDEX idx_urgency (urgency_level),
    INDEX idx_date (requested_date),
    INDEX idx_escrow (escrow_status),
    INDEX idx_created (created_at),
    INDEX idx_city (city),
    INDEX idx_region (region)
);

-- Payments Table (Financial Tracking)
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(36) UNIQUE NOT NULL,
    booking_id INT NOT NULL,
    payment_reference VARCHAR(50) UNIQUE NOT NULL,
    
    -- Payment Details
    amount DECIMAL(10,2) NOT NULL,
    payment_type ENUM('deposit', 'full_payment', 'refund', 'penalty', 'bonus') DEFAULT 'full_payment',
    payment_method ENUM('mobile_money', 'card', 'bank_transfer', 'cash') DEFAULT 'mobile_money',
    provider ENUM('mtn', 'vodafone', 'airteltigo', 'ghipss', 'visa', 'mastercard') DEFAULT 'mtn',
    
    -- Status
    status ENUM('pending', 'processing', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    
    -- Transaction IDs
    transaction_id VARCHAR(255),  -- Provider transaction ID
    webhook_data JSON,  -- Provider webhook response
    
    -- Timing
    processed_at TIMESTAMP NULL,
    confirmed_at TIMESTAMP NULL,
    
    -- Parties
    paid_by ENUM('customer', 'craftpadi', 'insurance') DEFAULT 'customer',
    paid_to ENUM('artisan', 'craftpadi', 'customer', 'insurance') DEFAULT 'artisan',
    
    -- Fees & Commissions
    craftpadi_fee DECIMAL(10,2) DEFAULT 0,
    payment_gateway_fee DECIMAL(10,2) DEFAULT 0,
    artisan_earnings DECIMAL(10,2) DEFAULT 0,
    
    notes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    
    INDEX idx_uuid (uuid),
    INDEX idx_reference (payment_reference),
    INDEX idx_booking (booking_id),
    INDEX idx_status (status),
    INDEX idx_method (payment_method),
    INDEX idx_provider (provider),
    INDEX idx_created (created_at)
);

-- Artisan Wallet Table (Financial Management)
CREATE TABLE IF NOT EXISTS artisan_wallets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    artisan_id INT NOT NULL,
    wallet_balance DECIMAL(12,2) DEFAULT 0.00,
    available_balance DECIMAL(12,2) DEFAULT 0.00,  -- Withdrawable
    pending_balance DECIMAL(12,2) DEFAULT 0.00,  -- In escrow
    total_earned DECIMAL(12,2) DEFAULT 0.00,
    total_withdrawn DECIMAL(12,2) DEFAULT 0.00,
    
    -- Withdrawal Info
    bank_account JSON,
    mobile_money JSON,
    preferred_withdrawal ENUM('bank', 'mobile_money') DEFAULT 'mobile_money',
    minimum_withdrawal DECIMAL(10,2) DEFAULT 50.00,
    
    -- Statistics
    last_earning_at TIMESTAMP NULL,
    last_withdrawal_at TIMESTAMP NULL,
    withdrawal_count INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (artisan_id) REFERENCES artisans(id) ON DELETE CASCADE,
    UNIQUE KEY unique_artisan (artisan_id),
    INDEX idx_balance (wallet_balance)
);

-- Withdrawals Table
CREATE TABLE IF NOT EXISTS withdrawals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(36) UNIQUE NOT NULL,
    artisan_id INT NOT NULL,
    withdrawal_reference VARCHAR(30) UNIQUE NOT NULL,
    
    amount DECIMAL(10,2) NOT NULL,
    fee DECIMAL(10,2) DEFAULT 0,
    net_amount DECIMAL(10,2) NOT NULL,
    
    method ENUM('bank_transfer', 'mobile_money') NOT NULL,
    provider_details JSON,  -- Bank or Mobile Money details
    
    status ENUM('pending', 'processing', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    
    -- Processing
    processed_at TIMESTAMP NULL,
    transaction_id VARCHAR(255),
    notes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (artisan_id) REFERENCES artisans(id) ON DELETE CASCADE,
    
    INDEX idx_uuid (uuid),
    INDEX idx_reference (withdrawal_reference),
    INDEX idx_artisan (artisan_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
);

-- Reviews & Ratings Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(36) UNIQUE NOT NULL,
    booking_id INT NOT NULL,
    reviewer_id INT NOT NULL,  -- User who wrote review
    reviewed_id INT NOT NULL,   -- User being reviewed
    review_type ENUM('customer_to_artisan', 'artisan_to_customer') NOT NULL,
    
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    title VARCHAR(255),
    review_text TEXT,
    
    -- Service Specific
    service_quality INT DEFAULT 0,
    communication INT DEFAULT 0,
    punctuality INT DEFAULT 0,
    value_for_money INT DEFAULT 0,
    
    -- Media
    images JSON,  -- Review photos
    video_url VARCHAR(255),
    
    -- Verification
    is_verified BOOLEAN DEFAULT FALSE,  -- Verified by CraftPadi
    verified_by INT NULL,  -- Admin who verified
    
    -- Response
    response_text TEXT,
    responded_at TIMESTAMP NULL,
    responded_by INT NULL,
    
    status ENUM('published', 'hidden', 'flagged') DEFAULT 'published',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (responded_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_uuid (uuid),
    INDEX idx_booking (booking_id),
    INDEX idx_reviewer (reviewer_id),
    INDEX idx_reviewed (reviewed_id),
    INDEX idx_type (review_type),
    INDEX idx_rating (rating),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
);

-- Messages Table (In-App Communication)
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(36) UNIQUE NOT NULL,
    booking_id INT,
    conversation_id VARCHAR(50) NOT NULL,  -- Group messages by conversation
    
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message_type ENUM('text', 'image', 'video', 'audio', 'location', 'document') DEFAULT 'text',
    
    content TEXT,
    media_url VARCHAR(255),
    metadata JSON,  -- Additional data
    
    -- Status
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    is_deleted BOOLEAN DEFAULT FALSE,
    deleted_at TIMESTAMP NULL,
    
    -- Translation (for language barriers)
    original_language VARCHAR(10),
    translated_content TEXT,
    translated_language VARCHAR(10),
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_uuid (uuid),
    INDEX idx_conversation (conversation_id),
    INDEX idx_booking (booking_id),
    INDEX idx_sender (sender_id),
    INDEX idx_receiver (receiver_id),
    INDEX idx_created (created_at),
    INDEX idx_unread (is_read)
);

-- Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(36) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    
    type ENUM('booking', 'message', 'payment', 'review', 'system', 'promotion') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    
    -- Channels
    sent_via_push BOOLEAN DEFAULT FALSE,
    sent_via_sms BOOLEAN DEFAULT FALSE,
    sent_via_email BOOLEAN DEFAULT FALSE,
    sent_via_in_app BOOLEAN DEFAULT TRUE,
    
    -- Related Data
    related_id INT NULL,  -- Booking ID, Message ID, etc.
    related_type VARCHAR(50) NULL,
    
    -- Status
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    
    -- Action Buttons
    action_url VARCHAR(255),
    action_text VARCHAR(100),
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_uuid (uuid),
    INDEX idx_user (user_id),
    INDEX idx_type (type),
    INDEX idx_unread (is_read),
    INDEX idx_created (created_at)
);

-- Achievements & Gamification
CREATE TABLE IF NOT EXISTS achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    icon VARCHAR(100),
    badge_image VARCHAR(255),
    
    -- Criteria
    achievement_type ENUM('jobs_completed', 'rating', 'earnings', 'specialization', 'time_based') NOT NULL,
    criteria JSON,  -- Flexible criteria storage
    
    -- Rewards
    reward_type ENUM('points', 'badge', 'level_up', 'commission_discount') NOT NULL,
    reward_value JSON,
    
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug),
    INDEX idx_type (achievement_type),
    INDEX idx_active (is_active)
);

-- User Achievements (Earned)
CREATE TABLE IF NOT EXISTS user_achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    achievement_id INT NOT NULL,
    
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    progress_data JSON,  -- Progress towards achievement
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (achievement_id) REFERENCES achievements(id) ON DELETE CASCADE,
    
    UNIQUE KEY unique_user_achievement (user_id, achievement_id),
    INDEX idx_user (user_id),
    INDEX idx_achievement (achievement_id),
    INDEX idx_earned (earned_at)
);

-- Settings Table (Platform Configuration)
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    key_name VARCHAR(100) UNIQUE NOT NULL,
    value JSON,
    description TEXT,
    category VARCHAR(50),
    is_public BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_key (key_name),
    INDEX idx_category (category),
    INDEX idx_public (is_public)
);

-- Activity Logs (Audit Trail)
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_entity (entity_type, entity_id),
    INDEX idx_created (created_at)
);

-- Insert Core Services
INSERT INTO services (name, slug, description, category, icon, base_price, price_unit, estimated_duration, difficulty_level, is_popular, sort_order) VALUES
('Plumbing', 'plumbing', 'Professional plumbing services including installation, repair, and maintenance', 'Plumbing', 'fa-wrench', 150.00, 'hour', '2-4 hours', 'medium', TRUE, 1),
('Electrical', 'electrical', 'Electrical installation, repair, and maintenance services', 'Electrical', 'fa-bolt', 200.00, 'hour', '2-3 hours', 'hard', TRUE, 2),
('Carpentry', 'carpentry', 'Custom woodwork, furniture making, and carpentry services', 'Carpentry', 'fa-hammer', 180.00, 'hour', '3-6 hours', 'medium', TRUE, 3),
('Painting', 'painting', 'Interior and exterior painting services', 'Painting', 'fa-paint-brush', 120.00, 'hour', '4-8 hours', 'easy', FALSE, 4),
('HVAC', 'hvac', 'Heating, ventilation, and air conditioning services', 'HVAC', 'fa-wind', 250.00, 'hour', '1-3 hours', 'hard', FALSE, 5),
('Deep Cleaning', 'deep-cleaning', 'Professional deep cleaning and sanitization services', 'Cleaning', 'fa-broom', 80.00, 'hour', '3-5 hours', 'easy', FALSE, 6),
('Tiling', 'tiling', 'Floor and wall tiling installation and repair', 'Tiling', 'fa-th', 150.00, 'sq_meter', '2-5 days', 'medium', FALSE, 7),
('Roofing', 'roofing', 'Roof installation, repair, and maintenance', 'Roofing', 'fa-home', 200.00, 'sq_meter', '3-7 days', 'hard', FALSE, 8);

-- Insert Default Settings
INSERT INTO settings (key_name, value, description, category, is_public) VALUES
('platform_name', '"CraftPadi"', 'Platform name', 'general', TRUE),
('platform_version', '"2.0.0"', 'Current platform version', 'general', TRUE),
('default_commission_rate', '10.00', 'Default commission rate for artisans', 'payments', FALSE),
('minimum_booking_amount', '50.00', 'Minimum booking amount', 'payments', TRUE),
('emergency_service_multiplier', '2.00', 'Multiplier for emergency services', 'pricing', FALSE),
('escrow_release_hours', '24', 'Hours after completion before escrow release', 'payments', FALSE),
('support_phone', '"+233500000000"', 'Customer support phone', 'contact', TRUE),
('support_email', '"support@craftpadi.com"', 'Customer support email', 'contact', TRUE);

-- Insert Sample Admin User
INSERT INTO users (uuid, full_name, email, password_hash, user_type, is_active, is_verified) VALUES
('admin-uuid-12345', 'CraftPadi Admin', 'admin@craftpadi.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', TRUE, TRUE);

-- Insert Sample Artisans
INSERT INTO users (uuid, full_name, email, phone, password_hash, user_type, is_active, is_verified) VALUES
('artisan-uuid-001', 'John Smith', 'john@craftpadi.com', '0501234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'artisan', TRUE, TRUE),
('artisan-uuid-002', 'Kwame Asante', 'kwame@craftpadi.com', '0559876543', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'artisan', TRUE, TRUE),
('artisan-uuid-003', 'Abena Osei', 'abena@craftpadi.com', '0245678901', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'artisan', TRUE, TRUE);

-- Insert Artisan Details
INSERT INTO artisans (user_id, artisan_code, full_name, email, phone, skills, experience_years, city, region, rating, total_jobs, completed_jobs, is_verified, is_active, level, level_points, commission_rate) VALUES
(2, 'CPD-001', 'John Smith', 'john@craftpadi.com', '0501234567', '["Plumbing", "Pipe Installation", "Leak Repair", "Drainage"]', 8, 'Kumasi', 'Ashanti', 4.8, 156, 152, TRUE, TRUE, 'master', 850, 8.00),
(3, 'CPD-002', 'Kwame Asante', 'kwame@craftpadi.com', '0559876543', '["Electrical Wiring", "Panel Installation", "Circuit Repair", "Generator Setup"]', 10, 'Accra', 'Greater Accra', 4.9, 203, 198, TRUE, TRUE, 'legend', 1200, 7.00),
(4, 'CPD-003', 'Abena Osei', 'abena@craftpadi.com', '0245678901', '["Carpentry", "Custom Furniture", "Cabinet Making", "Wood Finishing"]', 6, 'Kumasi', 'Ashanti', 4.7, 89, 87, TRUE, TRUE, 'journeyman', 450, 10.00);

-- Create Artisan Wallets
INSERT INTO artisan_wallets (artisan_id, wallet_balance, available_balance, pending_balance) VALUES
(1, 15420.50, 14220.50, 1200.00),
(2, 28950.75, 26500.75, 2450.00),
(3, 8750.25, 8250.25, 500.00);

-- Insert Sample Portfolio Projects
INSERT INTO portfolio_projects (uuid, artisan_id, service_id, title, description, category, images, project_date, location, city, region, client_name, budget, actual_cost, duration, status, is_featured, views, likes) VALUES
('proj-uuid-001', 1, 1, 'Complete Bathroom Renovation', 'Full bathroom remodeling with modern fixtures and tiling', 'Plumbing', 
'["portfolio/bathroom1.jpg", "portfolio/bathroom2.jpg", "portfolio/bathroom3.jpg"]', 
'2024-01-15', 'Adum', 'Kumasi', 'Ashanti', 'Mrs. Ama Mensah', 5000.00, 4800.00, '3 days', 'published', TRUE, 245, 18),

('proj-uuid-002', 2, 2, 'Office Electrical Upgrade', 'Complete electrical system upgrade for 3-story office building', 'Electrical',
'["portfolio/office1.jpg", "portfolio/office2.jpg"]',
'2024-02-20', 'Airport Residential', 'Accra', 'Greater Accra', 'Tech Company Ltd', 8000.00, 8200.00, '5 days', 'published', TRUE, 189, 22),

('proj-uuid-003', 3, 3, 'Custom Kitchen Cabinets', 'Bespoke kitchen cabinet design and installation', 'Carpentry',
'["portfolio/kitchen1.jpg", "portfolio/kitchen2.jpg", "portfolio/kitchen3.jpg"]',
'2024-03-10', 'Bantama', 'Kumasi', 'Ashanti', 'Mr. Kofi Annan', 3500.00, 3400.00, '4 days', 'published', FALSE, 156, 15);

-- Insert Sample Achievements
INSERT INTO achievements (name, slug, description, icon, achievement_type, criteria, reward_type, reward_value, is_active, sort_order) VALUES
('First Job', 'first-job', 'Complete your first successful job', 'fa-briefcase', 'jobs_completed', '{"jobs": 1}', 'points', '{"points": 100}', TRUE, 1),
('Rising Star', 'rising-star', 'Complete 10 jobs with 4.5+ rating', 'fa-star', 'rating', '{"jobs": 10, "rating": 4.5}', 'level_up', '{"level": "journeyman"}', TRUE, 2),
('Master Craftsman', 'master-craftsman', 'Complete 50 jobs with 4.8+ rating', 'fa-crown', 'rating', '{"jobs": 50, "rating": 4.8}', 'level_up', '{"level": "master"}', TRUE, 3),
('CraftPadi Legend', 'craftpadi-legend', 'Complete 100 jobs with 4.9+ rating', 'fa-trophy', 'rating', '{"jobs": 100, "rating": 4.9}', 'level_up', '{"level": "legend"}', TRUE, 4),
('Punctuality King', 'punctuality-king', 'Be on time for 20 consecutive jobs', 'fa-clock', 'time_based', '{"consecutive_on_time": 20}', 'commission_discount', '{"discount": 2}', TRUE, 5),
('Emergency Hero', 'emergency-hero', 'Complete 10 emergency jobs', 'fa-ambulance', 'specialization', '{"emergency_jobs": 10}', 'points', '{"points": 500}', TRUE, 6);

-- Create Indexes for Performance
CREATE INDEX idx_bookings_customer_status ON bookings(customer_id, status);
CREATE INDEX idx_bookings_artisan_status ON bookings(artisan_id, status);
CREATE INDEX idx_bookings_date_status ON bookings(requested_date, status);
CREATE INDEX idx_reviews_artisan_rating ON reviews(reviewed_id, rating);
CREATE INDEX idx_messages_conversation_time ON messages(conversation_id, created_at);
CREATE INDEX idx_notifications_user_unread ON notifications(user_id, is_read);

-- Create Views for Common Queries
CREATE VIEW artisan_stats AS
SELECT 
    a.id,
    a.full_name,
    a.rating,
    a.total_jobs,
    a.completed_jobs,
    ROUND((a.completed_jobs / NULLIF(a.total_jobs, 0)) * 100, 2) as completion_rate,
    aw.wallet_balance,
    aw.available_balance,
    a.level,
    a.is_online,
    a.is_verified
FROM artisans a
LEFT JOIN artisan_wallets aw ON a.id = aw.artisan_id
WHERE a.is_active = TRUE;

CREATE VIEW booking_summary AS
SELECT 
    DATE(created_at) as date,
    COUNT(*) as total_bookings,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_bookings,
    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_bookings,
    SUM(estimated_cost) as total_value
FROM bookings
GROUP BY DATE(created_at);

-- Set up proper foreign key constraints and optimize for production
SET FOREIGN_KEY_CHECKS = 1;

-- Database setup complete
SELECT 'CraftPadi Master Database Setup Complete!' as status;
