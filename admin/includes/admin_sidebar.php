<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky pt-3 sidebar-sticky">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page == 'layanan' ? 'active' : ''; ?>" href="layanan.php">
                    <i class="fas fa-briefcase"></i>
                    Layanan
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page == 'blog' ? 'active' : ''; ?>" href="blog.php">
                    <i class="fas fa-newspaper"></i>
                    Blog
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page == 'berita' ? 'active' : ''; ?>" href="berita.php">
                    <i class="fas fa-bullhorn"></i>
                    Berita
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page == 'video' ? 'active' : ''; ?>" href="video.php">
                    <i class="fas fa-video"></i>
                    Video
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page == 'karir' ? 'active' : ''; ?>" href="karir.php">
                    <i class="fas fa-user-tie"></i>
                    Karir
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page == 'vendor' ? 'active' : ''; ?>" href="vendor.php">
                    <i class="fas fa-handshake"></i>
                    Vendor Pendaftar
                </a>
            </li>
        </ul>
        
        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-white-50">
            <span>Settings</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $base_url; ?>" target="_blank">
                    <i class="fas fa-external-link-alt"></i>
                    View Website
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </li>
        </ul>
    </div>
</nav>