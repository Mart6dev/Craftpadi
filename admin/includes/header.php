<?php
// Ensure config is loaded
if (!defined('DB_SERVER')) {
    require_once __DIR__ . '/../config.php';
}

// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>CraftPadi Admin | <?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
  
  <!-- Custom Admin CSS -->
  <style>
    .user-panel > .image > img { object-fit: cover; height: 45px; }
    .content-header { padding: 15px; }
    .box { border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
  </style>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="dashboard.php" class="logo">
      <span class="logo-mini"><b>C</b>P</span>
      <span class="logo-lg"><b>Craft</b>Padi</span>
    </a>
    
    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top">
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!-- User Account -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="dist/img/user2-160x160.jpg" class="user-image" alt="User Image">
              <span class="hidden-xs"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
            </a>
            <ul class="dropdown-menu">
              <li class="user-header">
                <img src="dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
                <p>
                  <?php echo $_SESSION['admin_name'] ?? 'Administrator'; ?>
                  <small>CraftPadi Management</small>
                </p>
              </li>
              <li class="user-footer">
                <div class="pull-left">
                  <a href="settings.php" class="btn btn-default btn-flat">Settings</a>
                </div>
                <div class="pull-right">
                  <a href="logout.php" class="btn btn-default btn-flat">Sign out</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <!-- Left side column. contains the sidebar -->
  <aside class="main-sidebar">
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <ul class="sidebar-menu">
        <li class="header">MAIN NAVIGATION</li>
        
        <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
          <a href="dashboard.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>

        <li class="<?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
          <a href="users.php">
            <i class="fa fa-users"></i> <span>Users</span>
          </a>
        </li>

        <li class="<?php echo $current_page == 'artisans.php' ? 'active' : ''; ?>">
          <a href="artisans.php">
            <i class="fa fa-tools"></i> <span>Artisans</span>
            <span class="pull-right-container">
              <small class="label pull-right bg-yellow">Manage</small>
            </span>
          </a>
        </li>

        <li class="<?php echo $current_page == 'bookings.php' ? 'active' : ''; ?>">
          <a href="bookings.php">
            <i class="fa fa-calendar-check-o"></i> <span>Bookings</span>
          </a>
        </li>

        <li class="<?php echo $current_page == 'services.php' ? 'active' : ''; ?>">
          <a href="services.php">
            <i class="fa fa-list"></i> <span>Services</span>
          </a>
        </li>

        <li class="<?php echo $current_page == 'payments.php' ? 'active' : ''; ?>">
          <a href="payments.php">
            <i class="fa fa-money"></i> <span>Payments</span>
          </a>
        </li>

        <li class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
          <a href="reports.php">
            <i class="fa fa-bar-chart"></i> <span>Reports</span>
          </a>
        </li>

        <li class="header">SYSTEM</li>
        
        <li class="<?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
          <a href="settings.php">
            <i class="fa fa-cog"></i> <span>Settings</span>
          </a>
        </li>
        
        <li>
          <a href="../index.php" target="_blank">
            <i class="fa fa-external-link"></i> <span>View Website</span>
          </a>
        </li>
        
        <li>
          <a href="logout.php">
            <i class="fa fa-sign-out"></i> <span>Logout</span>
          </a>
        </li>
      </ul>
    </section>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">