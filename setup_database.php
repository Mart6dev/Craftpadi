<?php
// CRAFTPADI DATABASE SETUP
require_once 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>CraftPadi Database Setup</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .panel { background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 24px; padding: 40px; margin: 20px 0; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .info { color: #17a2b8; }
        .btn { background: linear-gradient(135deg, #7828C8, #FF6B00); color: white; border: none; border-radius: 50px; padding: 16px 32px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; margin: 10px 5px; }
        .progress { width: 100%; height: 20px; background: #f0f0f0; border-radius: 10px; overflow: hidden; margin: 20px 0; }
        .progress-bar { height: 100%; background: linear-gradient(90deg, #7828C8, #FF6B00); transition: width 0.3s; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='panel'>
            <h1 style='color: #7828C8; text-align: center;'>🔨 CraftPadi Database Setup</h1>
            <div class='progress'>
                <div class='progress-bar' id='progressBar' style='width: 0%'></div>
            </div>
            <div id='log'></div>
        </div>
    </div>

    <script>
        function updateProgress(percent) {
            document.getElementById('progressBar').style.width = percent + '%';
        }
        
        function addLog(message, type = 'info') {
            const log = document.getElementById('log');
            const step = document.createElement('div');
            step.style.margin = '10px 0';
            step.style.padding = '10px';
            step.style.borderRadius = '8px';
            step.style.background = type === 'success' ? '#d4edda' : type === 'error' ? '#f8d7da' : '#d1ecf1';
            step.innerHTML = message;
            log.appendChild(step);
            step.scrollIntoView({ behavior: 'smooth' });
        }
    </script>";

// Create database if it doesn't exist
echo "<script>addLog('Creating database...', 'info'); updateProgress(10);</script>";
flush();

$sql_create_db = "CREATE DATABASE IF NOT EXISTS craftpadi_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
$conn->query($sql_create_db);
$conn->select_db("craftpadi_db");

// Database setup SQL
$setup_sql = "
-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    user_type ENUM('customer', 'artisan', 'admin') DEFAULT 'customer',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_type (user_type)
);

-- Artisans table
CREATE TABLE IF NOT EXISTS artisans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    skills TEXT,
    experience_years INT DEFAULT 0,
    city VARCHAR(100),
    rating DECIMAL(3,2) DEFAULT 0.00,
    total_jobs INT DEFAULT 0,
    is_verified BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    is_online BOOLEAN DEFAULT FALSE,
    profile_photo VARCHAR(255),
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_city (city),
    INDEX idx_rating (rating),
    INDEX idx_verified (is_verified),
    INDEX idx_active (is_active)
);

-- Services table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    icon VARCHAR(100),
    price_range VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_active (is_active)
);

-- Portfolio projects table
CREATE TABLE IF NOT EXISTS portfolio_projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    artisan_id INT NOT NULL,
    service_id INT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    images JSON,
    before_after_images JSON,
    project_date DATE,
    location VARCHAR(255),
    client_name VARCHAR(255),
    budget DECIMAL(10,2),
    duration VARCHAR(100),
    materials_used TEXT,
    challenges TEXT,
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    is_featured BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    likes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (artisan_id) REFERENCES artisans(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    INDEX idx_artisan (artisan_id),
    INDEX idx_service (service_id),
    INDEX idx_category (category),
    INDEX idx_status (status),
    INDEX idx_featured (is_featured),
    INDEX idx_created (created_at)
);

-- Insert sample services
INSERT INTO services (name, description, icon, price_range) VALUES
('Plumbing', 'Professional plumbing services including installation, repair, and maintenance', 'fa-wrench', 'GHS 50-500'),
('Electrical', 'Electrical installation, repair, and maintenance services', 'fa-bolt', 'GHS 75-800'),
('Carpentry', 'Custom woodwork, furniture making, and carpentry services', 'fa-hammer', 'GHS 60-600'),
('Painting', 'Interior and exterior painting services', 'fa-paint-brush', 'GHS 40-400'),
('HVAC', 'Heating, ventilation, and air conditioning services', 'fa-wind', 'GHS 100-1000');

-- Insert sample artisans
INSERT INTO artisans (full_name, email, phone, skills, experience_years, city, rating, is_verified, is_active) VALUES
('John Smith', 'john@craftpadi.com', '0501234567', 'Plumbing, Pipe Installation, Leak Repair', 8, 'Kumasi', 4.8, TRUE, TRUE),
('Kwame Asante', 'kwame@craftpadi.com', '0559876543', 'Electrical Wiring, Panel Installation, Circuit Repair', 10, 'Accra', 4.9, TRUE, TRUE),
('Abena Osei', 'abena@craftpadi.com', '0245678901', 'Carpentry, Custom Furniture, Cabinet Making', 6, 'Kumasi', 4.7, TRUE, TRUE);

-- Insert sample portfolio projects
INSERT INTO portfolio_projects (artisan_id, service_id, title, description, category, images, project_date, location, client_name, budget, duration, status, is_featured) VALUES
(1, 1, 'Kitchen Renovation', 'Complete kitchen remodeling with modern cabinets and countertops', 'Plumbing', 
'[\"portfolio/kitchen1.jpg\", \"portfolio/kitchen2.jpg\", \"portfolio/kitchen3.jpg\"]', 
'2024-01-15', 'Kumasi', 'Mrs. Ama Mensah', 5000.00, '2 weeks', 'published', TRUE),

(1, 1, 'Bathroom Installation', 'New bathroom installation with modern fixtures', 'Plumbing',
'[\"portfolio/bathroom1.jpg\", \"portfolio/bathroom2.jpg\"]',
'2024-02-20', 'Accra', 'Mr. Kwame Asante', 3500.00, '1 week', 'published', TRUE),

(2, 2, 'Office Wiring', 'Complete electrical wiring for office building', 'Electrical',
'[\"portfolio/office1.jpg\", \"portfolio/office2.jpg\", \"portfolio/office3.jpg\"]',
'2024-01-10', 'Kumasi', 'Tech Company Ltd', 8000.00, '3 weeks', 'published', TRUE),

(2, 2, 'Home Electrical Upgrade', 'Electrical panel upgrade and rewiring', 'Electrical',
'[\"portfolio/home1.jpg\", \"portfolio/home2.jpg\"]',
'2024-03-05', 'Accra', 'Mr. Yaw Boateng', 2500.00, '5 days', 'published', FALSE),

(3, 3, 'Custom Wardrobe', 'Built-in wardrobe with custom design', 'Carpentry',
'[\"portfolio/wardrobe1.jpg\", \"portfolio/wardrobe2.jpg\"]',
'2024-02-15', 'Kumasi', 'Mrs. Abena Osei', 2200.00, '4 days', 'published', FALSE),

(3, 3, 'Kitchen Cabinets', 'Custom kitchen cabinets installation', 'Carpentry',
'[\"portfolio/cabinets1.jpg\", \"portfolio/cabinets2.jpg\"]',
'2024-03-10', 'Accra', 'Mr. Kofi Annan', 1800.00, '3 days', 'published', FALSE);
";

// Execute setup
if ($conn->multi_query($setup_sql)) {
    echo "<script>addLog('✅ Database setup completed successfully!', 'success'); updateProgress(100);</script>";
} else {
    echo "<script>addLog('❌ Error: " . addslashes($conn->error) . "', 'error');</script>";
}

echo "<script>
addLog('🎉 CraftPadi 2.0 is ready!', 'success');
addLog('✨ Ultra Liquid Glass design activated', 'info');
addLog('🔗 Visit your new platform', 'info');
</script>
<div style='text-align: center; margin-top: 30px;'>
    <a href='index.php' class='btn'>🏠 Visit CraftPadi</a>
    <a href='admin/login.php' class='btn'>⚙️ Admin Panel</a>
</div>
</div></body></html>";
?>
