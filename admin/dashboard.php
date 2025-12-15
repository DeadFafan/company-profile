<?php
/**
 * Admin Dashboard
 * /admin/dashboard.php
 */

session_start();
require_once '../includes/koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$page_title = 'Dashboard Admin | ' . $site_name;

// Get statistics
$total_layanan = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_layanan FROM layanan WHERE status='aktif'"));
$total_blog = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_blog FROM blog WHERE status='published'"));
$total_berita = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_berita FROM berita WHERE status='published'"));
$total_video = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_video FROM video_links WHERE status='aktif'"));
$total_vendor = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_vendor FROM mitra_vendor WHERE status='pending'"));
$total_karir = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_karir FROM karir WHERE status='open'"));

include 'includes/admin_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include 'includes/admin_sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <span class="text-muted">Welcome, <?php echo $_SESSION['admin_nama']; ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-1">Total Layanan</h6>
                                    <h2 class="mb-0"><?php echo $total_layanan; ?></h2>
                                </div>
                                <div class="fs-1">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top border-white-50">
                            <a href="layanan.php" class="text-white text-decoration-none">
                                View Details <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-1">Blog Published</h6>
                                    <h2 class="mb-0"><?php echo $total_blog; ?></h2>
                                </div>
                                <div class="fs-1">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top border-white-50">
                            <a href="blog.php" class="text-white text-decoration-none">
                                View Details <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-1">News Published</h6>
                                    <h2 class="mb-0"><?php echo $total_berita; ?></h2>
                                </div>
                                <div class="fs-1">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top border-white-50">
                            <a href="berita.php" class="text-white text-decoration-none">
                                View Details <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card text-white bg-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title mb-1">Pending Vendors</h6>
                                    <h2 class="mb-0"><?php echo $total_vendor; ?></h2>
                                </div>
                                <div class="fs-1">
                                    <i class="fas fa-handshake"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top border-white-50">
                            <a href="vendor.php" class="text-white text-decoration-none">
                                View Details <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Blog Posts</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Judul</th>
                                            <th>Kategori</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query_recent_blog = "SELECT judul, kategori, status, tanggal_publish FROM blog ORDER BY created_at DESC LIMIT 5";
                                        $result_recent_blog = mysqli_query($koneksi, $query_recent_blog);
                                        while ($blog = mysqli_fetch_assoc($result_recent_blog)):
                                        ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($blog['judul']); ?></td>
                                            <td><?php echo $blog['kategori']; ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $blog['status'] == 'published' ? 'success' : 'warning'; ?>">
                                                    <?php echo $blog['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo format_tanggal($blog['tanggal_publish']); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="blog.php?action=add" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Add New Blog
                                </a>
                                <a href="berita.php?action=add" class="btn btn-success">
                                    <i class="fas fa-plus me-2"></i>Add New News
                                </a>
                                <a href="video.php?action=add" class="btn btn-info text-white">
                                    <i class="fas fa-plus me-2"></i>Add New Video
                                </a>
                                <a href="karir.php?action=add" class="btn btn-warning">
                                    <i class="fas fa-plus me-2"></i>Add New Job
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">System Info</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-2"><strong>Total Video:</strong> <?php echo $total_video; ?></p>
                            <p class="mb-2"><strong>Open Positions:</strong> <?php echo $total_karir; ?></p>
                            <p class="mb-0"><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>