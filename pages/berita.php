<?php
/**
 * News Listing Page
 * /pages/berita.php
 * Similar structure to blog.php but for news
 */

require_once '../includes/koneksi.php';

$page_title = 'Berita & Update Perusahaan Terkini | ' . $site_name;
$page_description = 'Berita terbaru, pengumuman, dan update dari perusahaan. Ikuti perkembangan terkini kami.';
$page_keywords = 'berita perusahaan, update bisnis, pengumuman, ' . $site_keywords;

// Pagination
$limit = 9;
$page_number = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page_number - 1) * $limit;

// Get total news
$count_query = "SELECT COUNT(*) as total FROM berita WHERE status='published'";
$count_result = mysqli_query($koneksi, $count_query);
$total_news = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_news / $limit);

// Get news posts
$query = "SELECT * FROM berita WHERE status='published' ORDER BY tanggal_publish DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($koneksi, $query);

include '../includes/header.php';
?>

<section class="hero-section py-5">
    <div class="container text-center">
        <h1 class="hero-title">Berita & Update</h1>
        <p class="hero-subtitle">Informasi terkini dari perusahaan kami</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php 
            if (mysqli_num_rows($result) > 0):
                while ($news = mysqli_fetch_assoc($result)):
            ?>
            <div class="col-md-6 col-lg-4">
                <article class="card h-100">
                    <img src="<?php echo $base_url . 'assets/img/' . ($news['gambar_featured'] ?: 'news-default.jpg'); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($news['judul']); ?>"
                         onerror="this.src='<?php echo $base_url; ?>assets/img/placeholder.jpg'">
                    <div class="card-body">
                        <div class="blog-meta mb-2">
                            <i class="fas fa-calendar"></i> <?php echo format_tanggal($news['tanggal_publish']); ?>
                        </div>
                        
                        <?php if ($news['kategori']): ?>
                        <span class="badge bg-info mb-2"><?php echo htmlspecialchars($news['kategori']); ?></span>
                        <?php endif; ?>
                        
                        <h2 class="card-title h5">
                            <a href="berita-detail.php?slug=<?php echo $news['slug']; ?>" class="text-decoration-none text-dark">
                                <?php echo htmlspecialchars($news['judul']); ?>
                            </a>
                        </h2>
                        
                        <p class="card-text text-muted">
                            <?php echo truncate_text(strip_tags($news['excerpt'] ?: $news['konten']), 100); ?>
                        </p>
                        
                        <a href="berita-detail.php?slug=<?php echo $news['slug']; ?>" class="btn btn-sm btn-outline-primary">
                            Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                        </a>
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
                    Belum ada berita tersedia saat ini.
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="News pagination" class="mt-5">
            <ul class="pagination justify-content-center">
                <?php if ($page_number > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page_number - 1; ?>">
                        <i class="fas fa-chevron-left"></i> Previous
                    </a>
                </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo $i == $page_number ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
                
                <?php if ($page_number < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page_number + 1; ?>">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>