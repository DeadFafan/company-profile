<?php
/**
 * 403 Forbidden Error Page
 * /403.php
 */

require_once 'includes/koneksi.php';

$page_title = '403 - Access Forbidden | ' . $site_name;
$page_description = 'You do not have permission to access this resource.';

http_response_code(403);

include 'includes/header.php';
?>

<section class="py-5 my-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="error-content">
                    <h1 class="display-1 text-danger fw-bold">403</h1>
                    <h2 class="mb-4">Access Forbidden</h2>
                    <p class="lead text-muted mb-4">
                        You do not have permission to access this resource. If you believe this is an error, please contact the administrator.
                    </p>
                    
                    <div class="mb-4">
                        <i class="fas fa-ban fa-5x text-danger opacity-50"></i>
                    </div>
                    
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                        <a href="<?php echo $base_url; ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-home me-2"></i>Go to Homepage
                        </a>
                        <a href="<?php echo $base_url; ?>#contact" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-envelope me-2"></i>Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>