<?php
/**
 * Services Page
 * /pages/jasa.php
 */

require_once '../includes/koneksi.php';

// Get service by slug if provided
$service_slug = isset($_GET['slug']) ? clean_input($_GET['slug']) : '';
$service_detail = null;

if ($service_slug) {
    $query = "SELECT * FROM layanan WHERE slug = '$service_slug' AND status='aktif'";
    $result = mysqli_query($koneksi, $query);
    $service_detail = mysqli_fetch_assoc($result);
    
    if ($service_detail) {
        // Update views (optional)
        $page_title = htmlspecialchars($service_detail['meta_title'] ?: $service_detail['nama_layanan']) . ' | ' . $site_name;
        $page_description = htmlspecialchars($service_detail['meta_description'] ?: $service_detail['deskripsi_singkat']);
        $page_keywords = 'layanan ' . strtolower($service_detail['nama_layanan']) . ', ' . $site_keywords;
    }
} else {
    $page_title = 'Produk & Layanan Kami | ' . $site_name;
    $page_description = 'Berbagai produk dan layanan profesional untuk mendukung pertumbuhan bisnis Anda: konsultasi bisnis, teknologi informasi, dan pelatihan tersertifikasi.';
    $page_keywords = 'layanan bisnis, konsultasi profesional, solusi IT, ' . $site_keywords;
}

include '../includes/header.php';
?>

<?php if ($service_detail): ?>
    <!-- Service Detail -->
    <section class="hero-section py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo $base_url; ?>" class="text-white">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo $base_url; ?>pages/jasa.php" class="text-white">Layanan</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page"><?php echo htmlspecialchars($service_detail['nama_layanan']); ?></li>
                </ol>
            </nav>
            
            <h1 class="hero-title"><?php echo htmlspecialchars($service_detail['nama_layanan']); ?></h1>
            <p class="hero-subtitle"><?php echo htmlspecialchars($service_detail['deskripsi_singkat']); ?></p>
        </div>
    </section>
    
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <?php if ($service_detail['gambar']): ?>
                    <img src="<?php echo $base_url . 'assets/img/' . $service_detail['gambar']; ?>" 
                         class="img-fluid rounded shadow-sm mb-4" 
                         alt="<?php echo htmlspecialchars($service_detail['nama_layanan']); ?>"
                         onerror="this.style.display='none'">
                    <?php endif; ?>
                    
                    <article class="service-content">
                        <h2>Tentang Layanan</h2>
                        <div class="content-body">
                            <?php echo $service_detail['deskripsi_lengkap'] ?: '<p>Deskripsi lengkap layanan akan segera tersedia.</p>'; ?>
                        </div>
                    </article>
                    
                    <div class="mt-5">
                        <h3>Tertarik dengan Layanan Ini?</h3>
                        <p>Hubungi kami untuk konsultasi gratis dan penawaran khusus</p>
                        <a href="<?php echo $base_url; ?>#contact" class="btn btn-primary btn-lg">Hubungi Kami</a>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h4 class="card-title">Layanan Lainnya</h4>
                            <ul class="list-unstyled">
                                <?php
                                $query_other = "SELECT nama_layanan, slug FROM layanan WHERE slug != '$service_slug' AND status='aktif' ORDER BY urutan ASC LIMIT 5";
                                $result_other = mysqli_query($koneksi, $query_other);
                                while ($other = mysqli_fetch_assoc($result_other)):
                                ?>
                                <li class="mb-2">
                                    <a href="?slug=<?php echo $other['slug']; ?>" class="text-decoration-none">
                                        <i class="fas fa-angle-right text-primary me-2"></i>
                                        <?php echo htmlspecialchars($other['nama_layanan']); ?>
                                    </a>
                                </li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="card shadow-sm bg-primary text-white">
                        <div class="card-body">
                            <h4 class="card-title">Butuh Bantuan?</h4>
                            <p>Tim kami siap membantu Anda</p>
                            <p class="mb-2"><i class="fas fa-phone me-2"></i> <?php echo $site_phone; ?></p>
                            <p><i class="fas fa-envelope me-2"></i> <?php echo $site_email; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php else: ?>
    <!-- Services List -->
    <section class="hero-section py-5">
        <div class="container text-center">
            <h1 class="hero-title">Produk & Layanan Kami</h1>
            <p class="hero-subtitle">Solusi lengkap untuk mengembangkan bisnis Anda</p>
        </div>
    </section>
    
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <?php
                $query_all = "SELECT * FROM layanan WHERE status='aktif' ORDER BY urutan ASC";
                $result_all = mysqli_query($koneksi, $query_all);
                
                if (mysqli_num_rows($result_all) > 0):
                    while ($service = mysqli_fetch_assoc($result_all)):
                ?>
                <div class="col-lg-4 col-md-6">
                    <article class="card h-100">
                        <?php if ($service['gambar']): ?>
                        <img src="<?php echo $base_url . 'assets/img/' . $service['gambar']; ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($service['nama_layanan']); ?>"
                             onerror="this.src='<?php echo $base_url; ?>assets/img/placeholder.jpg'">
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <div class="service-icon text-center mb-3">
                                <i class="fas <?php echo $service['icon'] ?: 'fa-cogs'; ?>"></i>
                            </div>
                            <h2 class="card-title h4">
                                <?php echo htmlspecialchars($service['nama_layanan']); ?>
                            </h2>
                            <p class="card-text"><?php echo htmlspecialchars($service['deskripsi_singkat']); ?></p>
                            <a href="?slug=<?php echo $service['slug']; ?>" class="btn btn-primary">Selengkapnya</a>
                        </div>
                    </article>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        Saat ini belum ada layanan yang tersedia. Silakan hubungi kami untuk informasi lebih lanjut.
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>