<?php
/**
 * 404 Error Page
 * /404.php
 */

require_once 'includes/koneksi.php';

$page_title = '404 - Page Not Found | ' . $site_name;
$page_description = 'The page you are looking for could not be found.';

http_response_code(404);

include 'includes/header.php';
?>

<section class="py-5 my-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="error-content">
                    <h1 class="display-1 text-primary fw-bold">404</h1>
                    <h2 class="mb-4">Oops! Page Not Found</h2>
                    <p class="lead text-muted mb-4">
                        The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
                    </p>
                    
                    <div class="mb-4">
                        <i class="fas fa-search fa-5x text-muted opacity-50"></i>
                    </div>
                    
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                        <a href="<?php echo $base_url; ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-home me-2"></i>Go to Homepage
                        </a>
                        <button onclick="history.back()" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i>Go Back
                        </button>
                    </div>
                    
                    <div class="mt-5">
                        <h5 class="mb-3">Quick Links</h5>
                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            <a href="<?php echo $base_url; ?>pages/about.php" class="btn btn-sm btn-outline-secondary">About Us</a>
                            <a href="<?php echo $base_url; ?>pages/jasa.php" class="btn btn-sm btn-outline-secondary">Services</a>
                            <a href="<?php echo $base_url; ?>pages/blog.php" class="btn btn-sm btn-outline-secondary">Blog</a>
                            <a href="<?php echo $base_url; ?>#contact" class="btn btn-sm btn-outline-secondary">Contact</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>