<?php
/**
 * Header Template
 * /includes/header.php
 */
require_once __DIR__ . '/koneksi.php';

// Get current page for active navigation
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- SEO Meta Tags -->
    <title><?php echo isset($page_title) ? $page_title : $site_name . ' - ' . $site_description; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : $site_description; ?>">
    <meta name="keywords" content="<?php echo isset($page_keywords) ? $page_keywords : $site_keywords; ?>">
    <meta name="author" content="<?php echo $site_name; ?>">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title : $site_name; ?>">
    <meta property="og:description" content="<?php echo isset($page_description) ? $page_description : $site_description; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $base_url . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:site_name" content="<?php echo $site_name; ?>">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Font - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/custom.css">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo $base_url . $_SERVER['REQUEST_URI']; ?>">
</head>
<body>
    <!-- Header -->
    <header class="site-header">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
            <div class="container">
                <!-- Logo -->
                <a class="navbar-brand d-flex align-items-center" href="<?php echo $base_url; ?>">
                    <img src="<?php echo $base_url; ?>assets/img/logo.jpeg" alt="<?php echo $site_name; ?> Logo" height="40" class="me-2" onerror="this.style.display='none'">
                    <span class="brand-text"><?php echo $site_name; ?></span>
                </a>
                
                <!-- Mobile Toggle -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <!-- Navigation Menu -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'index') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>">Home</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'about') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/about.php">About Us</a>
                        </li>
                        
                        <!-- Products & Services Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo ($current_page == 'jasa') ? 'active' : ''; ?>" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown">
                                Products & Services
                            </a>
                            <ul class="dropdown-menu">
                                <?php
                                $query_layanan = "SELECT id_layanan, nama_layanan, slug FROM layanan WHERE status='aktif' ORDER BY urutan ASC";
                                $result_layanan = mysqli_query($koneksi, $query_layanan);
                                while ($layanan = mysqli_fetch_assoc($result_layanan)):
                                ?>
                                <li><a class="dropdown-item" href="<?php echo $base_url; ?>pages/jasa.php?slug=<?php echo $layanan['slug']; ?>"><?php echo $layanan['nama_layanan']; ?></a></li>
                                <?php endwhile; ?>
                            </ul>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'blog') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/blog.php">Blog</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'berita') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/berita.php">News</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'video') ? 'active' : ''; ?>" href="<?php echo $base_url; ?>pages/video.php">Video</a>
                        </li>
                        
                        <!-- Contact Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="contactDropdown" role="button" data-bs-toggle="dropdown">
                                Contact
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#careers">Careers</a></li>
                                <li><a class="dropdown-item" href="<?php echo $base_url; ?>pages/vendor.php">Vendor Management</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <!-- Main Content Area -->
    <main class="main-content"></main>