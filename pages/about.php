<?php
/**
 * About Us Page
 * /pages/about.php
 */
?>

<!-- about.php -->
<?php
require_once '../includes/koneksi.php';

$page_title = 'Tentang Kami - Profil Perusahaan | ' . $site_name;
$page_description = 'Kenali lebih dekat profil perusahaan, visi misi, nilai-nilai, dan tim profesional kami yang siap membantu kesuksesan bisnis Anda.';
$page_keywords = 'tentang kami, profil perusahaan, visi misi, tim profesional, ' . $site_keywords;

include '../includes/header.php';
?>

<section class="hero-section py-5">
    <div class="container text-center">
        <h1 class="hero-title">Tentang Kami</h1>
        <p class="hero-subtitle">Kenali lebih dekat siapa kami dan apa yang kami lakukan</p>
    </div>
</section>

<!-- Company Overview -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="<?php echo $base_url; ?>assets/img/about-team.jpg" 
                     alt="Tim <?php echo $site_name; ?>" 
                     class="img-fluid rounded shadow"
                     onerror="this.style.display='none'">
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4">Siapa Kami</h2>
                <p class="lead">PT Professional Business Solutions adalah perusahaan konsultan bisnis dan teknologi informasi terpercaya yang telah berpengalaman lebih dari 10 tahun melayani berbagai industri di Indonesia.</p>
                <p>Kami berkomitmen untuk memberikan solusi terbaik yang disesuaikan dengan kebutuhan unik setiap klien. Dengan tim profesional yang berpengalaman dan tersertifikasi, kami membantu perusahaan mencapai target bisnis mereka melalui pendekatan strategis, implementasi teknologi modern, dan pengembangan sumber daya manusia.</p>
                <p>Kepercayaan klien adalah aset terbesar kami. Kami bangga telah dipercaya oleh ratusan perusahaan nasional dan multinasional untuk menjadi partner strategis dalam perjalanan transformasi bisnis mereka.</p>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Visi & Misi</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <i class="fas fa-eye fa-3x text-primary"></i>
                        </div>
                        <h3 class="text-center mb-3">Visi</h3>
                        <p class="text-center">Menjadi perusahaan konsultan bisnis dan teknologi informasi terkemuka di Indonesia yang dipercaya sebagai partner strategis dalam transformasi digital dan pengembangan bisnis berkelanjutan.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <i class="fas fa-bullseye fa-3x text-primary"></i>
                        </div>
                        <h3 class="text-center mb-3">Misi</h3>
                        <ul class="mb-0">
                            <li class="mb-2">Memberikan solusi bisnis yang inovatif dan efektif</li>
                            <li class="mb-2">Mengimplementasikan teknologi terkini untuk efisiensi bisnis</li>
                            <li class="mb-2">Mengembangkan kompetensi SDM melalui pelatihan berkualitas</li>
                            <li class="mb-2">Membangun kemitraan jangka panjang dengan klien</li>
                            <li>Berkontribusi pada pertumbuhan ekonomi Indonesia</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Nilai-Nilai Kami</h2>
            <p class="lead">Prinsip yang menjadi landasan setiap tindakan kami</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Integritas</h4>
                    <p class="text-muted">Berkomitmen pada kejujuran, transparansi, dan etika profesional dalam setiap aspek bisnis</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Keunggulan</h4>
                    <p class="text-muted">Selalu berupaya memberikan hasil terbaik melalui inovasi dan peningkatan berkelanjutan</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Kolaborasi</h4>
                    <p class="text-muted">Membangun kerjasama yang kuat dengan klien, partner, dan tim internal</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Inovasi</h4>
                    <p class="text-muted">Mengembangkan solusi kreatif dan adaptif terhadap perkembangan teknologi</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4>Kepedulian</h4>
                    <p class="text-muted">Memahami kebutuhan klien dan berkomitmen pada kesuksesan mereka</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h4>Profesionalisme</h4>
                    <p class="text-muted">Menjaga standar tinggi dalam kualitas layanan dan hasil kerja</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Mengapa Memilih Kami?</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="text-center">
                    <div class="display-4 mb-3">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="h1 mb-2">500+</h3>
                    <p>Klien Terpercaya</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div class="display-4 mb-3">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <h3 class="h1 mb-2">1000+</h3>
                    <p>Proyek Sukses</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div class="display-4 mb-3">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 class="h1 mb-2">100+</h3>
                    <p>Tim Profesional</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div class="display-4 mb-3">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3 class="h1 mb-2">10+</h3>
                    <p>Tahun Pengalaman</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="mb-4">Mari Berkembang Bersama</h2>
        <p class="lead mb-4">Hubungi kami untuk konsultasi gratis dan temukan solusi terbaik untuk bisnis Anda</p>
        <a href="<?php echo $base_url; ?>#contact" class="btn btn-primary btn-lg">
            <i class="fas fa-phone me-2"></i>Hubungi Kami Sekarang
        </a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>