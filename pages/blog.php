<?php
/**
 * Blog Listing Page
 * /pages/blog.php
 */

require_once '../includes/koneksi.php';

$page_title = 'Blog & Artikel Bisnis Terkini | ' . $site_name;
$page_description = 'Baca artikel terbaru seputar bisnis, teknologi, manajemen, dan tips pengembangan usaha dari para ahli di bidangnya.';
$page_keywords = 'blog bisnis, artikel manajemen, tips bisnis, teknologi informasi, ' . $site_keywords;

// Pagination
$limit = 9;
$page_number = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page_number - 1) * $limit;

// Filter by category
$category_filter = isset($_GET['kategori']) ? clean_input($_GET['kategori']) : '';
$where_clause = "WHERE status='published'";
if ($category_filter) {
    $where_clause .= " AND kategori='$category_filter'";
}

// Get total posts
$count_query = "SELECT COUNT(*) as total FROM blog $where_clause";
$count_result = mysqli_query($koneksi, $count_query);
$total_posts = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_posts / $limit);

// Get blog posts
$query = "SELECT * FROM blog $where_clause ORDER BY tanggal_publish DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($koneksi, $query);

// Get categories for filter
$categories_query = "SELECT DISTINCT kategori FROM blog WHERE status='published' AND kategori IS NOT NULL ORDER BY kategori";
$categories_result = mysqli_query($koneksi, $categories_query);

include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container text-center">
        <h1 class="hero-title">Blog & Artikel</h1>
        <p class="hero-subtitle">Insight, tips, dan update terbaru seputar bisnis dan teknologi</p>
    </div>
</section>

<!-- Blog Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Category Filter -->
                <div class="mb-4">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="blog.php" class="btn btn-sm <?php echo empty($category_filter) ? 'btn-primary' : 'btn-outline-primary'; ?>">
                            Semua Artikel
                        </a>
                        <?php while ($cat = mysqli_fetch_assoc($categories_result)): ?>
                        <a href="?kategori=<?php echo urlencode($cat['kategori']); ?>" 
                           class="btn btn-sm <?php echo $category_filter == $cat['kategori'] ? 'btn-primary' : 'btn-outline-primary'; ?>">
                            <?php echo htmlspecialchars($cat['kategori']); ?>
                        </a>
                        <?php endwhile; ?>
                    </div>
                </div>
                
                <!-- Blog Grid -->
                <div class="row g-4">
                    <?php 
                    if (mysqli_num_rows($result) > 0):
                        while ($blog = mysqli_fetch_assoc($result)):
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="card h-100">
                            <img src="<?php echo $base_url . 'assets/img/' . ($blog['gambar_featured'] ?: 'blog-default.jpg'); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($blog['judul']); ?>"
                                 onerror="this.src='<?php echo $base_url; ?>assets/img/placeholder.jpg'">
                            <div class="card-body">
                                <div class="blog-meta mb-2">
                                    <i class="fas fa-calendar"></i> <?php echo format_tanggal($blog['tanggal_publish']); ?>
                                    <span class="ms-2">
                                        <i class="fas fa-eye"></i> <?php echo $blog['views']; ?>
                                    </span>
                                </div>
                                
                                <?php if ($blog['kategori']): ?>
                                <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($blog['kategori']); ?></span>
                                <?php endif; ?>
                                
                                <h2 class="card-title h5">
                                    <a href="blog-detail.php?slug=<?php echo $blog['slug']; ?>" class="text-decoration-none text-dark">
                                        <?php echo htmlspecialchars($blog['judul']); ?>
                                    </a>
                                </h2>
                                
                                <p class="card-text text-muted">
                                    <?php echo truncate_text(strip_tags($blog['excerpt'] ?: $blog['konten']), 100); ?>
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($blog['penulis']); ?>
                                    </small>
                                    <a href="blog-detail.php?slug=<?php echo $blog['slug']; ?>" class="btn btn-sm btn-outline-primary">
                                        Baca <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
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
                            Belum ada artikel untuk kategori ini.
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <nav aria-label="Blog pagination" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <?php if ($page_number > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page_number - 1; ?><?php echo $category_filter ? '&kategori=' . urlencode($category_filter) : ''; ?>">
                                <i class="fas fa-chevron-left"></i> Previous
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i == $page_number ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?><?php echo $category_filter ? '&kategori=' . urlencode($category_filter) : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                        <?php endfor; ?>
                        
                        <?php if ($page_number < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page_number + 1; ?><?php echo $category_filter ? '&kategori=' . urlencode($category_filter) : ''; ?>">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-3">
                <!-- Search -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Cari Artikel</h5>
                        <form action="blog-search.php" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control" name="q" placeholder="Ketik kata kunci...">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Popular Posts -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Artikel Populer</h5>
                        <ul class="list-unstyled">
                            <?php
                            $popular_query = "SELECT judul, slug, views FROM blog WHERE status='published' ORDER BY views DESC LIMIT 5";
                            $popular_result = mysqli_query($koneksi, $popular_query);
                            while ($popular = mysqli_fetch_assoc($popular_result)):
                            ?>
                            <li class="mb-3">
                                <a href="blog-detail.php?slug=<?php echo $popular['slug']; ?>" class="text-decoration-none">
                                    <?php echo htmlspecialchars($popular['judul']); ?>
                                </a>
                                <small class="text-muted d-block">
                                    <i class="fas fa-eye"></i> <?php echo $popular['views']; ?> views
                                </small>
                            </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                </div>
                
                <!-- CTA Card -->
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Butuh Konsultasi?</h5>
                        <p class="card-text">Hubungi kami untuk mendapatkan solusi terbaik bagi bisnis Anda.</p>
                        <a href="<?php echo $base_url; ?>#contact" class="btn btn-light">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>