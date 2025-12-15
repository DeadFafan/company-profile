<?php
/**
 * Homepage - UPDATED VERSION
 * /index.php
 * WITH SESSION MESSAGES FOR CONTACT FORM
 */

session_start(); // Start session for contact form messages

// SEO Meta Data
$page_title = 'Professional Business Solutions & IT Consulting Jakarta | PT Persona Prima Utama';
$page_description = 'Perusahaan konsultan bisnis dan teknologi informasi terpercaya di Jakarta. Layanan konsultasi bisnis, implementasi IT, dan pelatihan profesional tersertifikasi.';
$page_keywords = 'konsultan bisnis jakarta, solusi IT, pelatihan profesional, konsultan teknologi, business consulting indonesia';

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title">Solusi Bisnis & Teknologi Terpercaya</h1>
                <p class="hero-subtitle">Kami membantu perusahaan mencapai target bisnis melalui konsultasi strategis, implementasi teknologi, dan pengembangan SDM profesional.</p>
                <div class="mt-4">
                    <a href="#layanan" class="btn btn-primary btn-lg me-3">Lihat Layanan Kami</a>
                    <a href="<?php echo $base_url; ?>pages/vendor.php" class="btn btn-outline-light btn-lg">Become a Partner</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="<?php echo $base_url; ?>assets/img/hero-image.png" alt="PT. Persona Prima Utama" class="img-fluid" onerror="this.style.display='none'">
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="<?php echo $base_url; ?>assets/img/about-company.jpg" alt="About <?php echo $site_name; ?>" class="img-fluid rounded shadow" onerror="this.style.display='none'">
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4">Tentang Kami</h2>
                <p class="lead">PT Professional Business Solutions adalah perusahaan konsultan bisnis dan teknologi informasi yang berpengalaman lebih dari 10 tahun melayani berbagai perusahaan di Indonesia.</p>
                <p>Dengan tim profesional yang berpengalaman dan tersertifikasi, kami berkomitmen memberikan solusi terbaik untuk mengembangkan bisnis klien kami. Kami memahami setiap industri memiliki tantangan unik, dan kami siap memberikan pendekatan yang tepat dan terukur.</p>
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="service-icon me-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <h5>10+ Tahun Pengalaman</h5>
                                <p class="mb-0 text-muted">Melayani ratusan klien</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="service-icon me-3">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <h5>Tim Profesional</h5>
                                <p class="mb-0 text-muted">Tersertifikasi internasional</p>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="<?php echo $base_url; ?>pages/about.php" class="btn btn-primary mt-3">Selengkapnya</a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="layanan" class="py-5">
    <div class="container">
        <div class="section-title">
            <h2>Produk & Layanan Kami</h2>
            <p class="lead">Solusi lengkap untuk mengembangkan bisnis Anda</p>
        </div>
        
        <div class="row g-4">
            <?php
            $query_services = "SELECT * FROM layanan WHERE status='aktif' ORDER BY urutan ASC LIMIT 6";
            $result_services = mysqli_query($koneksi, $query_services);
            
            if (mysqli_num_rows($result_services) > 0):
                while ($service = mysqli_fetch_assoc($result_services)):
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="service-card h-100">
                    <div class="service-icon">
                        <i class="fas <?php echo $service['icon'] ?: 'fa-cogs'; ?>"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($service['nama_layanan']); ?></h3>
                    <p><?php echo htmlspecialchars($service['deskripsi_singkat']); ?></p>
                    <a href="<?php echo $base_url; ?>pages/jasa.php?slug=<?php echo $service['slug']; ?>" class="btn btn-outline-primary">Selengkapnya</a>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada layanan tersedia.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-5 bg-primary-light">
    <div class="container">
        <div class="section-title">
            <h2>Mengapa Memilih Kami?</h2>
            <p class="lead">Keunggulan yang membedakan kami dari yang lain</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4 bg-white rounded shadow-sm h-100">
                    <div class="service-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4>Berpengalaman</h4>
                    <p class="text-muted">Lebih dari 10 tahun melayani berbagai industri di Indonesia</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4 bg-white rounded shadow-sm h-100">
                    <div class="service-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h4>Tersertifikasi</h4>
                    <p class="text-muted">Tim dengan sertifikasi internasional dan standar industri</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4 bg-white rounded shadow-sm h-100">
                    <div class="service-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4>Terpercaya</h4>
                    <p class="text-muted">Dipercaya oleh ratusan perusahaan nasional dan multinasional</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="text-center p-4 bg-white rounded shadow-sm h-100">
                    <div class="service-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4>Support 24/7</h4>
                    <p class="text-muted">Dukungan teknis dan konsultasi tersedia kapan saja</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Blog Section -->
<section id="blog" class="py-5">
    <div class="container">
        <div class="section-title">
            <h2>Artikel & Blog Terbaru</h2>
            <p class="lead">Insight dan tips bisnis untuk Anda</p>
        </div>
        
        <div class="row g-4">
            <?php
            $query_blog = "SELECT * FROM blog WHERE status='published' ORDER BY tanggal_publish DESC LIMIT 3";
            $result_blog = mysqli_query($koneksi, $query_blog);
            
            if (mysqli_num_rows($result_blog) > 0):
                while ($blog = mysqli_fetch_assoc($result_blog)):
            ?>
            <div class="col-lg-4 col-md-6">
                <article class="card h-100">
                    <img src="<?php echo $base_url . 'assets/img/' . ($blog['gambar_featured'] ?: 'blog-default.jpg'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($blog['judul']); ?>" onerror="this.src='<?php echo $base_url; ?>assets/img/placeholder.jpg'">
                    <div class="card-body">
                        <div class="blog-meta">
                            <i class="fas fa-calendar"></i> <?php echo format_tanggal($blog['tanggal_publish']); ?>
                            <span class="ms-2"><i class="fas fa-tag"></i> <?php echo $blog['kategori']; ?></span>
                        </div>
                        <h3 class="card-title h5">
                            <a href="<?php echo $base_url; ?>pages/blog-detail.php?slug=<?php echo $blog['slug']; ?>" class="text-decoration-none text-dark">
                                <?php echo htmlspecialchars($blog['judul']); ?>
                            </a>
                        </h3>
                        <p class="card-text"><?php echo truncate_text(strip_tags($blog['excerpt']), 120); ?></p>
                        <a href="<?php echo $base_url; ?>pages/blog-detail.php?slug=<?php echo $blog['slug']; ?>" class="btn btn-sm btn-outline-primary">Baca Selengkapnya</a>
                    </div>
                </article>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada artikel tersedia.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo $base_url; ?>pages/blog.php" class="btn btn-primary">Lihat Semua Artikel</a>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section id="news" class="py-5 bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Berita Terkini</h2>
            <p class="lead">Update terbaru dari perusahaan kami</p>
        </div>
        
        <div class="row g-4">
            <?php
            $query_news = "SELECT * FROM berita WHERE status='published' ORDER BY tanggal_publish DESC LIMIT 3";
            $result_news = mysqli_query($koneksi, $query_news);
            
            if (mysqli_num_rows($result_news) > 0):
                while ($news = mysqli_fetch_assoc($result_news)):
            ?>
            <div class="col-lg-4 col-md-6">
                <article class="card h-100">
                    <img src="<?php echo $base_url . 'assets/img/' . ($news['gambar_featured'] ?: 'news-default.jpg'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($news['judul']); ?>" onerror="this.src='<?php echo $base_url; ?>assets/img/placeholder.jpg'">
                    <div class="card-body">
                        <div class="blog-meta">
                            <i class="fas fa-calendar"></i> <?php echo format_tanggal($news['tanggal_publish']); ?>
                            <?php if ($news['kategori']): ?>
                            <span class="badge bg-primary ms-2"><?php echo $news['kategori']; ?></span>
                            <?php endif; ?>
                        </div>
                        <h3 class="card-title h5">
                            <a href="<?php echo $base_url; ?>pages/berita-detail.php?slug=<?php echo $news['slug']; ?>" class="text-decoration-none text-dark">
                                <?php echo htmlspecialchars($news['judul']); ?>
                            </a>
                        </h3>
                        <p class="card-text"><?php echo truncate_text(strip_tags($news['excerpt']), 120); ?></p>
                        <a href="<?php echo $base_url; ?>pages/berita-detail.php?slug=<?php echo $news['slug']; ?>" class="btn btn-sm btn-outline-primary">Baca Selengkapnya</a>
                    </div>
                </article>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada berita tersedia.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo $base_url; ?>pages/berita.php" class="btn btn-primary">Lihat Semua Berita</a>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5">
    <div class="container">
        <div class="section-title">
            <h2>Hubungi Kami</h2>
            <p class="lead">Dapatkan konsultasi gratis untuk bisnis Anda</p>
        </div>
        
        <?php if (isset($_SESSION['contact_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['contact_success']; unset($_SESSION['contact_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['contact_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $_SESSION['contact_error']; unset($_SESSION['contact_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-6">
                <form method="POST" action="<?php echo $base_url; ?>pages/submit-contact.php" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                        <div class="invalid-feedback">Mohon isi nama lengkap Anda.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                        <div class="invalid-feedback">Mohon isi email yang valid.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="telepon" name="telepon" required>
                        <div class="invalid-feedback">Mohon isi nomor telepon Anda.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="5" required></textarea>
                        <div class="invalid-feedback">Mohon isi pesan Anda.</div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                    </button>
                </form>
            </div>
            
            <!-- Contact Info & Map -->
            <div class="col-lg-6">
                <div class="contact-info mb-4">
                    <h3 class="mb-4">Informasi Kontak</h3>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h5>Alamat</h5>
                            <p class="mb-0"><?php echo $site_address; ?><br>Kode Pos: <?php echo $site_postcode; ?></p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h5>Telepon</h5>
                            <p class="mb-0"><a href="tel:<?php echo str_replace(' ', '', $site_phone); ?>" class="text-decoration-none"><?php echo $site_phone; ?></a></p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h5>Email</h5>
                            <p class="mb-0"><a href="mailto:<?php echo $site_email; ?>" class="text-decoration-none"><?php echo $site_email; ?></a></p>
                        </div>
                    </div>
                </div>
                
                <!-- Google Map -->
                <!-- Note: Replace with actual Google Maps API Key -->
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.8!2d106.84!3d-6.25!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTUnMDAuMCJTIDEwNsKwNTAnMjQuMCJF!5e0!3m2!1sen!2sid!4v1234567890" 
                        class="google-map" 
                        allowfullscreen="" 
                        loading="lazy"
                        title="<?php echo $site_name; ?> Location Map">
                    </iframe>
                    <!-- Google Maps API Key required for accurate location display -->
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>