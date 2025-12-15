<?php
/**
 * Video Gallery Page - UPDATED WITH PLAYABLE VIDEOS
 * /pages/video.php
 */

require_once '../includes/koneksi.php';

$page_title = 'Galeri Video | ' . $site_name;
$page_description = 'Tonton video profil perusahaan, testimoni klien, dan dokumentasi kegiatan kami.';
$page_keywords = 'video profil, galeri video, testimoni klien, ' . $site_keywords;

$query = "SELECT * FROM video_links WHERE status='aktif' ORDER BY urutan ASC, created_at DESC";
$result = mysqli_query($koneksi, $query);

include '../includes/header.php';
?>

<section class="hero-section py-5">
    <div class="container text-center">
        <h1 class="hero-title">Galeri Video</h1>
        <p class="hero-subtitle">Lihat profil perusahaan dan aktivitas kami dalam video</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php 
            if (mysqli_num_rows($result) > 0):
                $video_count = 0;
                while ($video = mysqli_fetch_assoc($result)):
                    $video_count++;
                    $video_id = get_youtube_id($video['video_url']);
                    
                    // Generate unique modal ID for each video
                    $modal_id = 'videoModal' . $video['id_video'];
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 video-card">
                    <!-- Video Thumbnail with Play Button -->
                    <div class="video-thumbnail-wrapper position-relative">
                        <?php if ($video['platform'] == 'youtube' && $video_id): ?>
                            <!-- YouTube Thumbnail -->
                            <img src="https://img.youtube.com/vi/<?php echo $video_id; ?>/hqdefault.jpg" 
                                 class="card-img-top video-thumbnail" 
                                 alt="<?php echo htmlspecialchars($video['judul']); ?>">
                        <?php elseif ($video['thumbnail']): ?>
                            <!-- Custom Thumbnail -->
                            <img src="<?php echo $base_url . 'assets/img/' . $video['thumbnail']; ?>" 
                                 class="card-img-top video-thumbnail" 
                                 alt="<?php echo htmlspecialchars($video['judul']); ?>"
                                 onerror="this.src='<?php echo $base_url; ?>assets/img/video-placeholder.jpg'">
                        <?php else: ?>
                            <!-- Default Placeholder -->
                            <img src="<?php echo $base_url; ?>assets/img/video-placeholder.jpg" 
                                 class="card-img-top video-thumbnail" 
                                 alt="<?php echo htmlspecialchars($video['judul']); ?>">
                        <?php endif; ?>
                        
                        <!-- Play Button Overlay -->
                        <div class="play-button-overlay" data-bs-toggle="modal" data-bs-target="#<?php echo $modal_id; ?>">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        
                        <?php if ($video['durasi']): ?>
                        <!-- Duration Badge -->
                        <span class="video-duration-badge">
                            <i class="fas fa-clock"></i> <?php echo $video['durasi']; ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body">
                        <h3 class="card-title h5"><?php echo htmlspecialchars($video['judul']); ?></h3>
                        <?php if ($video['deskripsi']): ?>
                        <p class="card-text text-muted"><?php echo truncate_text($video['deskripsi'], 100); ?></p>
                        <?php endif; ?>
                        
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#<?php echo $modal_id; ?>">
                            <i class="fas fa-play me-2"></i>Tonton Video
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Video Modal -->
            <div class="modal fade" id="<?php echo $modal_id; ?>" tabindex="-1" aria-labelledby="<?php echo $modal_id; ?>Label" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="<?php echo $modal_id; ?>Label">
                                <?php echo htmlspecialchars($video['judul']); ?>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                            <?php if ($video['platform'] == 'youtube' && $video_id): ?>
                                <!-- YouTube Video Player -->
                                <div class="ratio ratio-16x9">
                                    <iframe 
                                        src="https://www.youtube.com/embed/<?php echo $video_id; ?>?autoplay=0&rel=0" 
                                        title="<?php echo htmlspecialchars($video['judul']); ?>"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                        allowfullscreen
                                        class="video-player">
                                    </iframe>
                                </div>
                            <?php elseif ($video['platform'] == 'vimeo'): ?>
                                <!-- Vimeo Video Player -->
                                <?php
                                preg_match('/vimeo\.com\/(\d+)/', $video['video_url'], $vimeo_matches);
                                $vimeo_id = isset($vimeo_matches[1]) ? $vimeo_matches[1] : '';
                                ?>
                                <?php if ($vimeo_id): ?>
                                <div class="ratio ratio-16x9">
                                    <iframe 
                                        src="https://player.vimeo.com/video/<?php echo $vimeo_id; ?>?autoplay=0" 
                                        title="<?php echo htmlspecialchars($video['judul']); ?>"
                                        allow="autoplay; fullscreen; picture-in-picture" 
                                        allowfullscreen
                                        class="video-player">
                                    </iframe>
                                </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <!-- Other Video Platform or Direct Link -->
                                <div class="ratio ratio-16x9">
                                    <video controls class="video-player">
                                        <source src="<?php echo $video['video_url']; ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($video['deskripsi']): ?>
                        <div class="modal-footer">
                            <div class="text-start w-100">
                                <p class="mb-0 text-muted"><?php echo nl2br(htmlspecialchars($video['deskripsi'])); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>
                    Belum ada video tersedia saat ini.
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Additional CSS for Video Gallery -->
<style>
.video-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}

.video-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 73, 169, 0.2);
}

.video-thumbnail-wrapper {
    position: relative;
    overflow: hidden;
    cursor: pointer;
}

.video-thumbnail {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.video-thumbnail-wrapper:hover .video-thumbnail {
    transform: scale(1.1);
}

.play-button-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 4rem;
    color: white;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 2;
}

.play-button-overlay:hover {
    transform: translate(-50%, -50%) scale(1.2);
    color: #0049A9;
}

.video-thumbnail-wrapper::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.3) 100%);
    z-index: 1;
    transition: background 0.3s ease;
}

.video-thumbnail-wrapper:hover::before {
    background: linear-gradient(to bottom, transparent 0%, rgba(0, 73, 169, 0.5) 100%);
}

.video-duration-badge {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 0.875rem;
    z-index: 3;
}

.video-player {
    border: none;
}

/* Modal Improvements */
.modal-content {
    border-radius: 10px;
    overflow: hidden;
}

.modal-header {
    background-color: #0049A9;
    color: white;
    border-bottom: none;
}

.modal-header .btn-close {
    filter: invert(1);
}

.modal-body {
    padding: 0;
    background: #000;
}

/* Stop video when modal closes */
.modal.fade .modal-dialog {
    transition: transform 0.3s ease-out;
}
</style>

<!-- Additional JavaScript for Video Modal -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Stop video when modal is closed
    const videoModals = document.querySelectorAll('.modal');
    
    videoModals.forEach(function(modal) {
        modal.addEventListener('hidden.bs.modal', function() {
            // Find all iframes and videos in this modal
            const iframes = modal.querySelectorAll('iframe');
            const videos = modal.querySelectorAll('video');
            
            // Stop YouTube/Vimeo videos by reloading iframe
            iframes.forEach(function(iframe) {
                const src = iframe.src;
                iframe.src = src;
            });
            
            // Stop HTML5 videos
            videos.forEach(function(video) {
                video.pause();
                video.currentTime = 0;
            });
        });
    });
    
    // Optional: Auto-play when modal opens
    videoModals.forEach(function(modal) {
        modal.addEventListener('shown.bs.modal', function() {
            // Uncomment below to enable autoplay
            /*
            const iframes = modal.querySelectorAll('iframe');
            iframes.forEach(function(iframe) {
                const src = iframe.src;
                if (src.includes('autoplay=0')) {
                    iframe.src = src.replace('autoplay=0', 'autoplay=1');
                }
            });
            */
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>