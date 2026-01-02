<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Coffee Shop</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="icon" href="img/kopi.png">
    <style>
        :root {
            --primary-color: #4A3933;
            --secondary-color: #8B7355;
            --accent-color: #C4A484;
            --warning-color: #FFA500;
            --text-color: #333333;
            --background-color: #F5F5F5;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            background-color: var(--primary-color);
            min-width: 280px;
            max-width: 280px;
            transition: all 0.3s;
            height: 100vh;
            position: fixed;
            z-index: 1030;
        }

        .sidebar.collapsed {
            margin-left: -280px;
        }

        .sidebar-header {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 2px solid white;
            transition: transform 0.3s;
        }

        .sidebar-header:hover img {
            transform: rotate(15deg);
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .sidebar-link {
            display: block;
            padding: 0.8rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar-link:hover, 
        .sidebar-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: var(--accent-color);
        }

        .sidebar-link i {
            width: 24px;
            text-align: center;
            margin-right: 10px;
        }

        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }

        /* User profile in sidebar */
        .user-profile {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            background-color: rgba(255, 255, 255, 0.05);
            margin: 1rem;
            border-radius: 0.5rem;
        }

        .user-profile i {
            font-size: 1.8rem;
            color: white;
            margin-right: 10px;
        }

        .user-info {
            color: white;
        }

        .user-name {
            font-weight: 500;
            margin-bottom: 0;
        }

        .user-role {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        /* Content area */
        .content {
            width: 100%;
            padding: 20px;
            transition: all 0.3s;
        }

        .content-shifted {
            margin-left: 280px;
        }

        /* Menu cards */
        .menu-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .menu-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .menu-content {
            padding: 1.5rem;
            text-align: center;
        }

        .menu-title {
            color: var(--primary-color);
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .menu-description {
            color: var(--secondary-color);
            font-size: 0.9rem;
        }

        .menu-link {
            text-decoration: none;
            color: inherit;
        }

        /* Alert customization */
        .alert-coffee {
            background: linear-gradient(135deg, #FFF3E0, #FFE0B2);
            border-left: 4px solid var(--warning-color);
            border-radius: 0.5rem;
        }

        /* Stats cards */
        .stat-card {
            background-color: white;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            height: 100%;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: -280px;
            }
            
            .sidebar.show {
                margin-left: 0;
            }
            
            .content-shifted {
                margin-left: 0;
            }
            
            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.4);
                z-index: 1020;
            }
            
            .overlay.active {
                display: block;
            }
        }

        .sidebar-toggle {
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="wrapper d-flex align-items-stretch">
        <!-- Sidebar -->
        <nav id="sidebar" class="sidebar d-flex flex-column">
            <div class="sidebar-header d-flex align-items-center">
                <img src="img/boss.png" alt="Logo" class="me-3">
                <h5 class="text-white mb-0">KEMAL FREIS</h5>
            </div>
            
            <div class="user-profile">
                <i class="fas fa-user-circle"></i>
                <div class="user-info">
                    <p class="user-name"><?php echo $_SESSION['username']; ?></p>
                    <p class="user-role mb-0">Administrator</p>
                </div>
            </div>
            
            <div class="sidebar-menu flex-grow-1">
                <a href="index.php" class="sidebar-link active">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                <a href="penjualan.php?halaman=1" class="sidebar-link">
                    <i class="fas fa-chart-line"></i>
                    Sales Management
                </a>
                <a href="menu/index.php?halaman=1" class="sidebar-link">
                    <i class="fas fa-coffee"></i>
                    Menu Management
                </a>
                <a href="stock/index.php" class="sidebar-link">
                    <i class="fas fa-warehouse"></i>
                    Stock Management
                </a>
                <a href="Diagram.php" class="sidebar-link">
                    <i class="fas fa-chart-pie"></i>
                    Reports
                </a>
            </div>
            
            <div class="sidebar-footer">
                <a href="logout.php" class="btn btn-danger w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </nav>
        
        <!-- Overlay for mobile -->
        <div id="overlay" class="overlay"></div>
        
        <!-- Page Content -->
        <div id="content" class="content content-shifted">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white rounded-3 shadow-sm mb-4">
                <div class="container-fluid">
                    <button id="sidebarToggle" class="btn sidebar-toggle me-3">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <span class="navbar-brand mb-0 h1 d-lg-none">Coffee Shop</span>
                    
                    <div class="d-flex align-items-center ms-auto">
                        <!-- <div class="dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-bell"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    3
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="#">New order received</a></li>
                                <li><a class="dropdown-item" href="#">Low stock warning</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#">View all notifications</a></li>
                            </ul>
                        </div> -->
                    </div>
                </div>
            </nav>
            
            <div class="container-fluid">
                <div class="row mb-4">
                    <div class="col">
                        <h2 class="mb-0">Dashboard</h2>
                        <p class="text-muted">Welcome back, <?php echo $_SESSION['username']; ?></p>
                    </div>
                </div>
                
                <!-- Stock Warnings -->
                <div class="row mb-4">
                    <div class="col-12">
                        <?php
                        $query = "SELECT * FROM stock";
                        $stocks = mysqli_query($conn, $query) or die(mysqli_error($conn));
                        
                        while ($warning = mysqli_fetch_assoc($stocks)) {
                            if ($warning['jumlah'] < 20) {
                                ?>
                                <div class="alert alert-coffee d-flex align-items-center mb-3">
                                    <i class="fas fa-exclamation-triangle me-3 text-warning fs-4"></i>
                                    <div>
                                        <strong>Low Stock Alert:</strong> 
                                        <?= $warning['nama'] ?> is running low (less than 20 units). Please restock soon.
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
                
                <!-- Stats Section -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <p class="stat-value">32</p>
                            <p class="stat-label">Today's Sales</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon bg-success bg-opacity-10 text-success">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <p class="stat-value">$1,245</p>
                            <p class="stat-label">Today's Revenue</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon bg-info bg-opacity-10 text-info">
                                <i class="fas fa-mug-hot"></i>
                            </div>
                            <p class="stat-value">18</p>
                            <p class="stat-label">Menu Items</p>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Access Cards -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="mb-3">Quick Access</h4>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <a href="penjualan.php?halaman=1" class="menu-link">
                            <div class="menu-card">
                                <img src="img/barang.png" alt="Sales" class="menu-image">
                                <div class="menu-content">
                                    <div class="menu-title">Sales Management</div>
                                    <div class="menu-description">Track and manage your daily sales transactions</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="menu/index.php?halaman=1" class="menu-link">
                            <div class="menu-card">
                                <img src="img/menu.png" alt="Menu" class="menu-image">
                                <div class="menu-content">
                                    <div class="menu-title">Menu Management</div>
                                    <div class="menu-description">Update and organize your coffee shop menu</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="stock/index.php" class="menu-link">
                            <div class="menu-card">
                                <img src="img/kulak.png" alt="Stock" class="menu-image">
                                <div class="menu-content">
                                    <div class="menu-title">Stock Management</div>
                                    <div class="menu-description">Monitor and manage your inventory levels</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sidebar = document.getElementById("sidebar");
            const content = document.getElementById("content");
            const sidebarToggle = document.getElementById("sidebarToggle");
            const overlay = document.getElementById("overlay");
            
            function toggleSidebar() {
                sidebar.classList.toggle("show");
                
                if (window.innerWidth >= 992) {
                    content.classList.toggle("content-shifted");
                    sidebar.classList.toggle("collapsed");
                } else {
                    overlay.classList.toggle("active");
                }
            }
            
            sidebarToggle.addEventListener("click", toggleSidebar);
            overlay.addEventListener("click", toggleSidebar);
            
            // Handle window resize
            window.addEventListener("resize", function() {
                if (window.innerWidth >= 992) {
                    overlay.classList.remove("active");
                    if (!sidebar.classList.contains("collapsed")) {
                        content.classList.add("content-shifted");
                    }
                } else {
                    sidebar.classList.remove("show");
                    content.classList.remove("content-shifted");
                }
            });
            
            // Active link
            const currentLocation = window.location.href;
            const menuItems = document.querySelectorAll(".sidebar-link");
            
            menuItems.forEach(item => {
                if (currentLocation.includes(item.getAttribute("href"))) {
                    item.classList.add("active");
                }
            });
        });
    </script>
</body>
</html>