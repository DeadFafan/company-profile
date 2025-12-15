<?php
/**
 * Admin Video Management - UPDATED WITH THUMBNAIL UPLOAD
 * /admin/video.php
 */

session_start();
require_once '../includes/koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$page_title = 'Manage Videos | Admin Panel';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Delete
if ($action == 'delete' && $id > 0) {
    // Get thumbnail before deleting
    $img_query = mysqli_query($koneksi, "SELECT thumbnail FROM video_links WHERE id_video = $id");
    $img_data = mysqli_fetch_assoc($img_query);
    
    mysqli_query($koneksi, "DELETE FROM video_links WHERE id_video = $id");
    
    // Delete thumbnail if exists
    if ($img_data['thumbnail'] && file_exists('../assets/img/' . $img_data['thumbnail'])) {
        unlink('../assets/img/' . $img_data['thumbnail']);
    }
    
    header('Location: video.php?msg=deleted');
    exit();
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $judul = clean_input($_POST['judul']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $video_url = clean_input($_POST['video_url']);
    $platform = clean_input($_POST['platform']);
    $durasi = clean_input($_POST['durasi']);
    $urutan = (int)$_POST['urutan'];
    $status = clean_input($_POST['status']);
    
    // Handle thumbnail upload
    $thumbnail = '';
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        $filename = $_FILES['thumbnail']['name'];
        $filesize = $_FILES['thumbnail']['size'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed) && $filesize <= 5242880) {
            $new_filename = 'video_thumb_' . time() . '_' . uniqid() . '.' . $ext;
            $upload_path = '../assets/img/' . $new_filename;
            
            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $upload_path)) {
                $thumbnail = $new_filename;
                
                // Delete old thumbnail if updating
                if ($action == 'edit' && $id > 0) {
                    $old_img_query = mysqli_query($koneksi, "SELECT thumbnail FROM video_links WHERE id_video = $id");
                    $old_img = mysqli_fetch_assoc($old_img_query);
                    if ($old_img['thumbnail'] && file_exists('../assets/img/' . $old_img['thumbnail'])) {
                        unlink('../assets/img/' . $old_img['thumbnail']);
                    }
                }
            }
        }
    }
    
    if ($action == 'add') {
        $thumb_field = $thumbnail ? "'$thumbnail'" : "NULL";
        $query = "INSERT INTO video_links (judul, deskripsi, video_url, thumbnail, platform, durasi, urutan, status) 
                  VALUES ('$judul', '$deskripsi', '$video_url', $thumb_field, '$platform', '$durasi', $urutan, '$status')";
        mysqli_query($koneksi, $query);
        header('Location: video.php?msg=added');
        exit();
    } elseif ($action == 'edit' && $id > 0) {
        if (empty($thumbnail)) {
            $existing = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT thumbnail FROM video_links WHERE id_video = $id"));
            $thumbnail = $existing['thumbnail'];
        }
        $thumb_field = $thumbnail ? "'$thumbnail'" : "NULL";
        $query = "UPDATE video_links SET judul='$judul', deskripsi='$deskripsi', video_url='$video_url', thumbnail=$thumb_field, platform='$platform', durasi='$durasi', urutan=$urutan, status='$status' WHERE id_video = $id";
        mysqli_query($koneksi, $query);
        header('Location: video.php?msg=updated');
        exit();
    }
}

$video_data = null;
if ($action == 'edit' && $id > 0) {
    $result = mysqli_query($koneksi, "SELECT * FROM video_links WHERE id_video = $id");
    $video_data = mysqli_fetch_assoc($result);
}

include 'includes/admin_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin_sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?php echo $action == 'list' ? 'Manage Videos' : ($action == 'add' ? 'Add Video' : 'Edit Video'); ?></h1>
                <?php if ($action == 'list'): ?>
                <a href="?action=add" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Video</a>
                <?php endif; ?>
            </div>
            
            <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Video successfully <?php echo $_GET['msg']; ?>!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if ($action == 'list'): ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Thumbnail</th>
                            <th>Judul</th>
                            <th>Platform</th>
                            <th>Durasi</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($koneksi, "SELECT * FROM video_links ORDER BY urutan ASC");
                        while ($row = mysqli_fetch_assoc($result)):
                            $yt_id = get_youtube_id($row['video_url']);
                        ?>
                        <tr>
                            <td>
                                <?php if ($row['thumbnail']): ?>
                                    <img src="../assets/img/<?php echo $row['thumbnail']; ?>" 
                                         class="img-thumbnail" 
                                         style="width: 120px; height: 80px; object-fit: cover;"
                                         alt="Thumbnail">
                                <?php elseif ($row['platform'] == 'youtube' && $yt_id): ?>
                                    <img src="https://img.youtube.com/vi/<?php echo $yt_id; ?>/default.jpg" 
                                         class="img-thumbnail" 
                                         style="width: 120px; height: 80px; object-fit: cover;"
                                         alt="YouTube Thumbnail">
                                <?php else: ?>
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                         style="width: 120px; height: 80px; font-size: 0.75rem;">
                                        <i class="fas fa-video fa-2x"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['judul']); ?></td>
                            <td><span class="badge bg-info"><?php echo $row['platform']; ?></span></td>
                            <td><?php echo $row['durasi'] ?: '-'; ?></td>
                            <td><?php echo $row['urutan']; ?></td>
                            <td><span class="badge bg-<?php echo $row['status'] == 'aktif' ? 'success' : 'secondary'; ?>"><?php echo $row['status']; ?></span></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="?action=edit&id=<?php echo $row['id_video']; ?>" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                                    <a href="?action=delete&id=<?php echo $row['id_video']; ?>" class="btn btn-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Judul Video <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="judul" value="<?php echo $video_data ? htmlspecialchars($video_data['judul']) : ''; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea class="form-control" name="deskripsi" rows="3"><?php echo $video_data ? htmlspecialchars($video_data['deskripsi']) : ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Video URL <span class="text-danger">*</span></label>
                                    <input type="url" class="form-control" name="video_url" value="<?php echo $video_data ? htmlspecialchars($video_data['video_url']) : ''; ?>" required placeholder="https://www.youtube.com/watch?v=...">
                                    <small class="text-muted">YouTube, Vimeo, or direct video URL</small>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Platform</label>
                                        <select class="form-select" name="platform">
                                            <option value="youtube" <?php echo ($video_data && $video_data['platform'] == 'youtube') ? 'selected' : ''; ?>>YouTube</option>
                                            <option value="vimeo" <?php echo ($video_data && $video_data['platform'] == 'vimeo') ? 'selected' : ''; ?>>Vimeo</option>
                                            <option value="other" <?php echo ($video_data && $video_data['platform'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Durasi</label>
                                        <input type="text" class="form-control" name="durasi" value="<?php echo $video_data ? htmlspecialchars($video_data['durasi']) : ''; ?>" placeholder="3:45">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Urutan</label>
                                        <input type="number" class="form-control" name="urutan" value="<?php echo $video_data ? $video_data['urutan'] : '0'; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0"><i class="fas fa-image me-2"></i>Custom Thumbnail</h5></div>
                            <div class="card-body">
                                <div id="currentImagePreview" class="mb-3">
                                    <?php if ($video_data && $video_data['thumbnail']): ?>
                                    <img src="../assets/img/<?php echo $video_data['thumbnail']; ?>" class="img-fluid rounded" id="currentImg">
                                    <div class="mt-2"><small class="text-muted">Current: <?php echo $video_data['thumbnail']; ?></small></div>
                                    <?php elseif ($video_data && $video_data['platform'] == 'youtube'): ?>
                                    <?php $yt_id = get_youtube_id($video_data['video_url']); ?>
                                    <?php if ($yt_id): ?>
                                    <img src="https://img.youtube.com/vi/<?php echo $yt_id; ?>/hqdefault.jpg" class="img-fluid rounded">
                                    <div class="mt-2"><small class="text-muted">YouTube auto-thumbnail</small></div>
                                    <?php endif; ?>
                                    <?php else: ?>
                                    <div class="bg-light p-4 text-center rounded">
                                        <i class="fas fa-video fa-3x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">No thumbnail</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div id="newImagePreview" class="mb-3" style="display: none;">
                                    <img id="previewImg" class="img-fluid rounded">
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-danger" onclick="clearImagePreview()">
                                            <i class="fas fa-times me-1"></i>Remove
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Upload Custom Thumbnail</label>
                                    <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*" onchange="previewImage(this)">
                                    <small class="text-muted">Optional. JPG, PNG, GIF. Max 5MB<br>If not uploaded, YouTube thumbnail will be used.</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="aktif" <?php echo ($video_data && $video_data['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                        <option value="nonaktif" <?php echo ($video_data && $video_data['status'] == 'nonaktif') ? 'selected' : ''; ?>>Non-aktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" name="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i>Save</button>
                            <a href="video.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
            <?php endif; ?>
        </main>
    </div>
</div>

<script>
function previewImage(input) {
    const file = input.files[0];
    const newPreview = document.getElementById('newImagePreview');
    const currentPreview = document.getElementById('currentImagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (file) {
        if (file.size > 5242880) {
            alert('File too large! Max 5MB.');
            input.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            newPreview.style.display = 'block';
            currentPreview.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}

function clearImagePreview() {
    document.getElementById('thumbnail').value = '';
    document.getElementById('newImagePreview').style.display = 'none';
    document.getElementById('currentImagePreview').style.display = 'block';
}
</script>

<?php include 'includes/admin_footer.php'; ?>