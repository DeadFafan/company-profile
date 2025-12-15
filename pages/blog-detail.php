<?php
/**
 * Blog Detail Page
 * /pages/blog-detail.php
 */

require_once '../includes/koneksi.php';

// Get blog by slug
$slug = isset($_GET['slug']) ? clean_input($_GET['slug']) : '';

if (empty($slug)) {
    header('Location: blog.php');
    exit();
}

$query = "SELECT * FROM blog WHERE slug = '$slug' AND status='published'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: blog.php');
    exit();
}

$blog = mysqli_fetch_assoc($result);

// Update views
mysqli_query($koneksi, "UPDATE blog SET views = views + 1 WHERE id_blog = {$blog['id_blog']}");

// SEO Meta
$page_title = htmlspecialchars($blog['meta_title'] ?: $blog['judul']) . ' | ' . $site_name;
$page_description = htmlspecialchars($blog['meta_description'] ?: truncate_text(strip_tags($blog['excerpt']), 160));
$page_keywords = $blog['tags'] . ', ' . $site_keywords;

// Get related posts
$related_query = "SELECT * FROM blog WHERE id_blog != {$blog['id_blog']} AND status='published' AND (kategori = '{$blog['kategori']}' OR tags LIKE '%{$blog['kategori']}%') ORDER BY RAND() LIMIT 3";
$related_result = mysqli_query($koneksi, $related_query);

include '../includes/header.php';
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?php echo $base_url; ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
            <?php if ($blog['kategori']): ?>
            <li class="breadcrumb-item"><a href="blog.php?kategori=<?php echo urlencode($blog['kategori']); ?>"><?php echo htmlspecialchars($blog['kategori']); ?></a></li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page"><?php echo truncate_text($blog['judul'], 50); ?></li>
        </ol>
    </div>
</nav>

<!-- Blog Detail -->
<article class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Article Header -->
                <header class="mb-4">
                    <?php if ($blog['kategori']): ?>
                    <span class="badge bg-primary mb-3"><?php echo htmlspecialchars($blog['kategori']); ?></span>
                    <?php endif; ?>
                    
                    <h1 class="mb-3"><?php echo htmlspecialchars($blog['judul']); ?></h1>
                    
                    <div class="blog-meta text-muted mb-4">
                        <span class="me-3">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($blog['penulis']); ?>
                        </span>
                        <span class="me-3">
                            <i class="fas fa-calendar"></i> <?php echo format_tanggal($blog['tanggal_publish']); ?>
                        </span>
                        <span>
                            <i class="fas fa-eye"></i> <?php echo $blog['views']; ?> views
                        </span>
                    </div>
                    
                    <?php if ($blog['gambar_featured']): ?>
                    <img src="<?php echo $base_url . 'assets/img/' . $blog['gambar_featured']; ?>" 
                         class="img-fluid rounded shadow-sm mb-4" 
                         alt="<?php echo htmlspecialchars($blog['judul']); ?>"
                         onerror="this.style.display='none'">
                    <?php endif; ?>
                </header>
                
                <!-- Article Content -->
                <div class="article-content mb-5">
                    <?php if ($blog['excerpt']): ?>
                    <div class="lead mb-4">
                        <?php echo nl2br(htmlspecialchars($blog['excerpt'])); ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="content-body">
                        <?php echo $blog['konten']; ?>
                    </div>
                </div>
                
                <!-- Tags -->
                <?php if ($blog['tags']): ?>
                <div class="mb-4">
                    <h5>Tags:</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <?php 
                        $tags = explode(',', $blog['tags']);
                        foreach ($tags as $tag):
                            $tag = trim($tag);
                        ?>
                        <a href="blog.php?q=<?php echo urlencode($tag); ?>" class="badge bg-secondary text-decoration-none">
                            #<?php echo htmlspecialchars($tag); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Share Buttons -->
                <div class="border-top border-bottom py-4 mb-5">
                    <h5 class="mb-3">Bagikan Artikel:</h5>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($base_url . 'pages/blog-detail.php?slug=' . $blog['slug']); ?>" 
                           target="_blank" class="btn btn-primary" rel="noopener">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($base_url . 'pages/blog-detail.php?slug=' . $blog['slug']); ?>&text=<?php echo urlencode($blog['judul']); ?>" 
                           target="_blank" class="btn btn-info text-white" rel="noopener">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode($base_url . 'pages/blog-detail.php?slug=' . $blog['slug']); ?>&title=<?php echo urlencode($blog['judul']); ?>" 
                           target="_blank" class="btn btn-primary" rel="noopener">
                            <i class="fab fa-linkedin-in"></i> LinkedIn
                        </a>
                        <a href="https://wa.me/?text=<?php echo urlencode($blog['judul'] . ' ' . $base_url . 'pages/blog-detail.php?slug=' . $blog['slug']); ?>" 
                           target="_blank" class="btn btn-success" rel="noopener">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
                
                <!-- Author Bio (Optional) -->
                <div class="card bg-light mb-5">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-user-circle fa-3x text-primary"></i>
                            </div>
                            <div>
                                <h5 class="mb-1"><?php echo htmlspecialchars($blog['penulis']); ?></h5>
                                <p class="text-muted mb-0">Penulis artikel di <?php echo $site_name; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Related Posts -->
                <?php if (mysqli_num_rows($related_result) > 0): ?>
                <section class="related-posts">
                    <h3 class="mb-4">Artikel Terkait</h3>
                    <div class="row g-4">
                        <?php while ($related = mysqli_fetch_assoc($related_result)): ?>
                        <div class="col-md-4">
                            <div class="card h-100">
                                <img src="<?php echo $base_url . 'assets/img/' . ($related['gambar_featured'] ?: 'blog-default.jpg'); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($related['judul']); ?>"
                                     onerror="this.src='<?php echo $base_url; ?>assets/img/placeholder.jpg'">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="blog-detail.php?slug=<?php echo $related['slug']; ?>" class="text-decoration-none text-dark">
                                            <?php echo htmlspecialchars($related['judul']); ?>
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted">
                                        <?php echo truncate_text(strip_tags($related['excerpt']), 80); ?>
                                    </p>
                                    <a href="blog-detail.php?slug=<?php echo $related['slug']; ?>" class="btn btn-sm btn-outline-primary">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </section>
                <?php endif; ?>
            </div>
        </div>
    </div>
</article>

<!-- CTA Section -->
<section class="bg-primary text-white py-5">
    <div class="container text-center">
        <h2 class="mb-3">Butuh Solusi untuk Bisnis Anda?</h2>
        <p class="lead mb-4">Konsultasikan kebutuhan bisnis Anda dengan tim profesional kami</p>
        <a href="<?php echo $base_url; ?>#contact" class="btn btn-light btn-lg">
            <i class="fas fa-phone me-2"></i>Hubungi Kami
        </a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>