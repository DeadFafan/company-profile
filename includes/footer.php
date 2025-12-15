</main>
    
    <!-- Footer -->
    <footer class="site-footer bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6">
                    <h3 class="h5 mb-3"><?php echo $site_name; ?></h3>
                    <p class="text-white-50"><?php echo $site_description; ?></p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-white me-3" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white me-3" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-3 col-md-6">
                    <h4 class="h6 mb-3">Quick Links</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?php echo $base_url; ?>" class="text-white-50 text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="<?php echo $base_url; ?>pages/about.php" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="<?php echo $base_url; ?>pages/blog.php" class="text-white-50 text-decoration-none">Blog</a></li>
                        <li class="mb-2"><a href="<?php echo $base_url; ?>pages/berita.php" class="text-white-50 text-decoration-none">News</a></li>
                        <li class="mb-2"><a href="<?php echo $base_url; ?>pages/vendor.php" class="text-white-50 text-decoration-none">Become a Vendor</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div class="col-lg-2 col-md-6">
                    <h4 class="h6 mb-3">Services</h4>
                    <ul class="list-unstyled">
                        <?php
                        $query_footer_layanan = "SELECT nama_layanan, slug FROM layanan WHERE status='aktif' ORDER BY urutan ASC LIMIT 5";
                        $result_footer_layanan = mysqli_query($koneksi, $query_footer_layanan);
                        while ($footer_layanan = mysqli_fetch_assoc($result_footer_layanan)):
                        ?>
                        <li class="mb-2">
                            <a href="<?php echo $base_url; ?>pages/jasa.php?slug=<?php echo $footer_layanan['slug']; ?>" class="text-white-50 text-decoration-none">
                                <?php echo $footer_layanan['nama_layanan']; ?>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h4 class="h6 mb-3">Contact Us</h4>
                    <address class="text-white-50">
                        <p class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <?php echo $site_address; ?>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            Postal Code: <?php echo $site_postcode; ?>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            <?php echo $site_phone; ?>
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-envelope me-2"></i>
                            <a href="mailto:<?php echo $site_email; ?>" class="text-white-50 text-decoration-none"><?php echo $site_email; ?></a>
                        </p>
                    </address>
                </div>
            </div>
            
            <!-- Copyright -->
            <hr class="my-4 bg-white opacity-25">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-white-50">&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-white-50 text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-white-50 text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Sticky CTA Button -->
    <div class="sticky-cta">
        <a href="<?php echo $base_url; ?>pages/vendor.php" class="btn btn-primary btn-lg shadow-lg">
            <i class="fas fa-handshake me-2"></i> Become Our Partner
        </a>
    </div>
    
    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn" class="scroll-top-btn" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo $base_url; ?>assets/js/custom.js"></script>
</body>
</html>