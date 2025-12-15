<?php
/**
 * 500 Internal Server Error Page
 * /500.php
 */

require_once 'includes/koneksi.php';

$page_title = '500 - Internal Server Error | ' . $site_name;
$page_description = 'Something went wrong on our end.';

http_response_code(500);

include 'includes/header.php';
?>

<section class="py-5 my-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="error-content">
                    <h1 class="display-1 text-warning fw-bold">500</h1>
                    <h2 class="mb-4">Internal Server Error</h2>
                    <p class="lead text-muted mb-4">
                        Oops! Something went wrong on our end. We're working to fix this issue. Please try again later.
                    </p>
                    
                    <div class="mb-4">
                        <i class="fas fa-exclamation-triangle fa-5x text-warning opacity-50"></i>
                    </div>
                    
                    <div class="alert alert-warning" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        If this problem persists, please contact our support team with the error details.
                    </div>
                    
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                        <a href="<?php echo $base_url; ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-home me-2"></i>Go to Homepage
                        </a>
                        <button onclick="location.reload()" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-redo me-2"></i>Try Again
                        </button>
                    </div>
                    
                    <div class="mt-4">
                        <p class="text-muted small">
                            Error Reference: <?php echo date('YmdHis'); ?>-<?php echo substr(md5(microtime()), 0, 8); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>