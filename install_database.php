<?php
// CRAFTPADI DATABASE INSTALLER
// This creates the database first, then imports the master schema

echo "<!DOCTYPE html>
<html>
<head>
    <title>CraftPadi Database Installation</title>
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
            <h1 style='color: #7828C8; text-align: center;'>🔨 CraftPadi Database Installation</h1>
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

// Step 1: Connect to MySQL without database
echo "<script>addLog('Connecting to MySQL server...', 'info'); updateProgress(10);</script>";
flush();

try {
    $conn = new mysqli('localhost', 'root', '');
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    echo "<script>addLog('✅ Connected to MySQL server', 'success'); updateProgress(20);</script>";
    flush();
} catch (Exception $e) {
    echo "<script>addLog('❌ Error: " . addslashes($e->getMessage()) . "', 'error');</script>";
    exit();
}

// Step 2: Create database
echo "<script>addLog('Creating craftpadi_db database...', 'info'); updateProgress(30);</script>";
flush();

$sql_create_db = "CREATE DATABASE IF NOT EXISTS craftpadi_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql_create_db)) {
    echo "<script>addLog('✅ Database created successfully', 'success'); updateProgress(40);</script>";
    flush();
} else {
    echo "<script>addLog('❌ Error creating database: " . addslashes($conn->error) . "', 'error');</script>";
    exit();
}

// Step 3: Select the database
$conn->select_db("craftpadi_db");
echo "<script>addLog('✅ Database selected', 'success'); updateProgress(50);</script>";
flush();

// Step 4: Read and execute the master SQL file
echo "<script>addLog('Reading master database schema...', 'info'); updateProgress(60);</script>";
flush();

$master_sql_file = __DIR__ . '/database_master.sql';
if (!file_exists($master_sql_file)) {
    echo "<script>addLog('❌ Error: database_master.sql file not found', 'error');</script>";
    exit();
}

$master_sql = file_get_contents($master_sql_file);
if ($master_sql === false) {
    echo "<script>addLog('❌ Error reading database_master.sql file', 'error');</script>";
    exit();
}

// Step 5: Execute the master SQL
echo "<script>addLog('Executing master database schema...', 'info'); updateProgress(70);</script>";
flush();

// Remove the CREATE DATABASE and USE statements since we already did that
$master_sql = preg_replace('/CREATE DATABASE.*?;/s', '', $master_sql);
$master_sql = preg_replace('/USE craftpadi_db;/s', '', $master_sql);

if ($conn->multi_query($master_sql)) {
    echo "<script>addLog('✅ Master database schema executed successfully', 'success'); updateProgress(90);</script>";
    flush();
    
    // Clear any remaining results
    while ($conn->more_results() && $conn->next_result()) {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    }
} else {
    echo "<script>addLog('❌ Error executing master schema: " . addslashes($conn->error) . "', 'error');</script>";
    exit();
}

// Step 6: Verify installation
echo "<script>addLog('Verifying database installation...', 'info'); updateProgress(95);</script>";
flush();

$tables = ['users', 'artisans', 'services', 'portfolio_projects', 'bookings', 'payments'];
$all_exist = true;

foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows == 0) {
        $all_exist = false;
        echo "<script>addLog('❌ Table $table not found', 'error');</script>";
    }
}

if ($all_exist) {
    echo "<script>addLog('✅ All core tables verified', 'success'); updateProgress(100);</script>";
    
    echo "<script>
    addLog('🎉 CraftPadi Database Installation Complete!', 'success');
    addLog('✨ Ultra Liquid Glass platform ready', 'info');
    addLog('🗄️ Database: craftpadi_db', 'info');
    addLog('👥 Sample artisans and projects loaded', 'info');
    addLog('🔗 Ready to launch your platform', 'info');
    </script>";
    
    echo "<div style='text-align: center; margin-top: 30px;'>";
    echo "<a href='index.php' class='btn'>🏠 Visit CraftPadi</a>";
    echo "<a href='admin/login.php' class='btn'>⚙️ Admin Panel</a>";
    echo "</div>";
} else {
    echo "<script>addLog('❌ Database verification failed', 'error');</script>";
}

$conn->close();

echo "</div></body></html>";
?>
