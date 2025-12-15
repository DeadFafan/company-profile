<?php
/**
 * News Detail Page
 * /pages/berita-detail.php
 * Similar to blog-detail.php
 */
?>

<!-- berita-detail.php -->
<?php
require_once '../includes/koneksi.php';

$slug = isset($_GET['slug']) ? clean_input($_GET['slug']) : '';

if (empty($slug)) {
    header('Location: berita.php');
    exit();
}

$query = "SELECT * FROM berita WHERE slug = '$slug' AND status='published'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: berita.php');
    exit();
}

$news = mysqli_fetch_assoc($result);
mysqli_query($koneksi, "UPDATE berita SET views = views + 1 WHERE id_berita = {$news['id_berita']}");

$page_title = htmlspecialchars($news['meta_title'] ?: $news['judul']) . ' | ' . $site_name;
$page_description = htmlspecialchars($news['meta_description'] ?: truncate_text(strip_tags($news['excerpt']), 160));

include '../includes/header.php';
?>

<nav aria-label="breadcrumb" class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?php echo $base_url; ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="berita.php">Berita</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo truncate_text($news['judul'], 50); ?></li>
        </ol>
    </div>
</nav>

<article class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <header class="mb-4">
                    <?php if ($news['kategori']): ?>
                    <span class="badge bg-info mb-3"><?php echo htmlspecialchars($news['kategori']); ?></span>
                    <?php endif; ?>
                    
                    <h1 class="mb-3"><?php echo htmlspecialchars($news['judul']); ?></h1>
                    
                    <div class="blog-meta text-muted mb-4">
                        <span class="me-3">
                            <i class="fas fa-calendar"></i> <?php echo format_tanggal($news['tanggal_publish']); ?>
                        </span>
                        <span>
                            <i class="fas fa-eye"></i> <?php echo $news['views']; ?> views
                        </span>
                    </div>
                    
                    <?php if ($news['gambar_featured']): ?>
                    <img src="<?php echo $base_url . 'assets/img/' . $news['gambar_featured']; ?>" 
                         class="img-fluid rounded shadow-sm mb-4" 
                         alt="<?php echo htmlspecialchars($news['judul']); ?>"
                         onerror="this.style.display='none'">
                    <?php endif; ?>
                </header>
                
                <div class="article-content mb-5">
                    <?php if ($news['excerpt']): ?>
                    <div class="lead mb-4">
                        <?php echo nl2br(htmlspecialchars($news['excerpt'])); ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="content-body">
                        <?php echo $news['konten']; ?>
                    </div>
                </div>
                
                <div class="border-top border-bottom py-4 mb-5">
                    <h5 class="mb-3">Bagikan Berita:</h5>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($base_url . 'pages/berita-detail.php?slug=' . $news['slug']); ?>" 
                           target="_blank" class="btn btn-primary" rel="noopener">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($base_url . 'pages/berita-detail.php?slug=' . $news['slug']); ?>&text=<?php echo urlencode($news['judul']); ?>" 
                           target="_blank" class="btn btn-info text-white" rel="noopener">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode($base_url . 'pages/berita-detail.php?slug=' . $news['slug']); ?>" 
                           target="_blank" class="btn btn-primary" rel="noopener">
                            <i class="fab fa-linkedin-in"></i> LinkedIn
                        </a>
                    </div>
                </div>
                
                <div class="text-center">
                    <a href="berita.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Berita
                    </a>
                </div>
            </div>
        </div>
    </div>
</article>

<?php include '../includes/footer.php'; ?>