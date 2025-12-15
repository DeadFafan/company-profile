<?php
/**
 * Admin Blog Management (CRUD) - UPDATED WITH IMAGE PREVIEW
 * /admin/blog.php
 */

session_start();
require_once '../includes/koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$page_title = 'Manage Blog | Admin Panel';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$success_message = '';
$error_message = '';

// Handle Delete
if ($action == 'delete' && $id > 0) {
    // Get image filename before deleting
    $img_query = mysqli_query($koneksi, "SELECT gambar_featured FROM blog WHERE id_blog = $id");
    $img_data = mysqli_fetch_assoc($img_query);
    
    // Delete from database
    $delete_query = "DELETE FROM blog WHERE id_blog = $id";
    if (mysqli_query($koneksi, $delete_query)) {
        // Delete image file if exists
        if ($img_data['gambar_featured'] && file_exists('../assets/img/' . $img_data['gambar_featured'])) {
            unlink('../assets/img/' . $img_data['gambar_featured']);
        }
        $success_message = 'Blog berhasil dihapus!';
    } else {
        $error_message = 'Gagal menghapus blog!';
    }
    $action = 'list';
}

// Handle Form Submission (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $judul = clean_input($_POST['judul']);
    $slug = clean_input($_POST['slug']);
    $excerpt = clean_input($_POST['excerpt']);
    $konten = $_POST['konten'];
    $kategori = clean_input($_POST['kategori']);
    $tags = clean_input($_POST['tags']);
    $status = clean_input($_POST['status']);
    $meta_title = clean_input($_POST['meta_title']);
    $meta_description = clean_input($_POST['meta_description']);
    $tanggal_publish = clean_input($_POST['tanggal_publish']);
    
    // Handle image upload
    $gambar_featured = '';
    $upload_error = '';
    
    if (isset($_FILES['gambar_featured']) && $_FILES['gambar_featured']['error'] == 0) {
        $allowed = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        $filename = $_FILES['gambar_featured']['name'];
        $filesize = $_FILES['gambar_featured']['size'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        // Validate file type
        if (!in_array($ext, $allowed)) {
            $upload_error = 'Format file tidak didukung. Gunakan: JPG, PNG, GIF, atau WebP';
        }
        // Validate file size (max 5MB)
        elseif ($filesize > 5242880) {
            $upload_error = 'Ukuran file terlalu besar. Maksimal 5MB';
        }
        else {
            // Generate unique filename
            $new_filename = 'blog_' . time() . '_' . uniqid() . '.' . $ext;
            $upload_path = '../assets/img/' . $new_filename;
            
            if (move_uploaded_file($_FILES['gambar_featured']['tmp_name'], $upload_path)) {
                $gambar_featured = $new_filename;
                
                // Delete old image if updating
                if ($action == 'edit' && $id > 0) {
                    $old_img_query = mysqli_query($koneksi, "SELECT gambar_featured FROM blog WHERE id_blog = $id");
                    $old_img = mysqli_fetch_assoc($old_img_query);
                    if ($old_img['gambar_featured'] && file_exists('../assets/img/' . $old_img['gambar_featured'])) {
                        unlink('../assets/img/' . $old_img['gambar_featured']);
                    }
                }
            } else {
                $upload_error = 'Gagal mengupload file';
            }
        }
    }
    
    if (empty($upload_error)) {
        if ($action == 'add') {
            $img_field = $gambar_featured ? "'$gambar_featured'" : "NULL";
            $query = "INSERT INTO blog (judul, slug, excerpt, konten, gambar_featured, kategori, tags, status, meta_title, meta_description, tanggal_publish, id_pengguna, penulis) 
                      VALUES ('$judul', '$slug', '$excerpt', '$konten', $img_field, '$kategori', '$tags', '$status', '$meta_title', '$meta_description', '$tanggal_publish', {$_SESSION['admin_id']}, '{$_SESSION['admin_nama']}')";
            
            if (mysqli_query($koneksi, $query)) {
                $success_message = 'Blog berhasil ditambahkan!';
                $action = 'list';
            } else {
                $error_message = 'Gagal menambahkan blog!';
            }
        } elseif ($action == 'edit' && $id > 0) {
            // Get existing image if no new upload
            if (empty($gambar_featured)) {
                $existing = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar_featured FROM blog WHERE id_blog = $id"));
                $gambar_featured = $existing['gambar_featured'];
            }
            
            $img_field = $gambar_featured ? "'$gambar_featured'" : "NULL";
            $query = "UPDATE blog SET judul='$judul', slug='$slug', excerpt='$excerpt', konten='$konten', gambar_featured=$img_field, 
                      kategori='$kategori', tags='$tags', status='$status', meta_title='$meta_title', meta_description='$meta_description', 
                      tanggal_publish='$tanggal_publish' WHERE id_blog = $id";
            
            if (mysqli_query($koneksi, $query)) {
                $success_message = 'Blog berhasil diupdate!';
                $action = 'list';
            } else {
                $error_message = 'Gagal mengupdate blog!';
            }
        }
    } else {
        $error_message = $upload_error;
    }
}

// Get blog data for editing
$blog_data = null;
if ($action == 'edit' && $id > 0) {
    $query = "SELECT * FROM blog WHERE id_blog = $id";
    $result = mysqli_query($koneksi, $query);
    $blog_data = mysqli_fetch_assoc($result);
}

include 'includes/admin_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin_sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <?php 
                    if ($action == 'add') echo 'Tambah Blog Baru';
                    elseif ($action == 'edit') echo 'Edit Blog';
                    else echo 'Manage Blog Posts';
                    ?>
                </h1>
                <?php if ($action == 'list'): ?>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="?action=add" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Blog
                    </a>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if ($action == 'list'): ?>
                <!-- Blog List -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Thumbnail</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Views</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM blog ORDER BY created_at DESC";
                            $result = mysqli_query($koneksi, $query);
                            while ($row = mysqli_fetch_assoc($result)):
                            ?>
                            <tr>
                                <td>
                                    <?php if ($row['gambar_featured']): ?>
                                    <img src="../assets/img/<?php echo $row['gambar_featured']; ?>" 
                                         alt="Thumbnail" 
                                         class="img-thumbnail" 
                                         style="width: 80px; height: 60px; object-fit: cover;"
                                         onerror="this.src='../assets/img/placeholder.jpg'">
                                    <?php else: ?>
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                         style="width: 80px; height: 60px; font-size: 0.75rem;">
                                        No Image
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['judul']); ?></strong>
                                    <br><small class="text-muted">by <?php echo $row['penulis']; ?></small>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo $row['kategori']; ?></span></td>
                                <td>
                                    <span class="badge bg-<?php echo $row['status'] == 'published' ? 'success' : 'warning'; ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo format_tanggal($row['tanggal_publish']); ?></td>
                                <td><?php echo $row['views']; ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="?action=edit&id=<?php echo $row['id_blog']; ?>" class="btn btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $row['id_blog']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus blog ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            
            <?php elseif ($action == 'add' || $action == 'edit'): ?>
                <!-- Add/Edit Form -->
                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="judul" class="form-label">Judul Blog <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="judul" name="judul" 
                                               value="<?php echo $blog_data ? htmlspecialchars($blog_data['judul']) : ''; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="slug" class="form-label">Slug (URL) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="slug" name="slug" 
                                               value="<?php echo $blog_data ? htmlspecialchars($blog_data['slug']) : ''; ?>" required>
                                        <small class="text-muted">Auto-generated from title if left empty</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="excerpt" class="form-label">Excerpt (Ringkasan)</label>
                                        <textarea class="form-control" id="excerpt" name="excerpt" rows="3"><?php echo $blog_data ? htmlspecialchars($blog_data['excerpt']) : ''; ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="konten" class="form-label">Konten <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="konten" name="konten" rows="15" required><?php echo $blog_data ? $blog_data['konten'] : ''; ?></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- SEO Section -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-search me-2"></i>SEO Settings</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="meta_title" class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" id="meta_title" name="meta_title" 
                                               value="<?php echo $blog_data ? htmlspecialchars($blog_data['meta_title']) : ''; ?>" 
                                               maxlength="200">
                                        <small class="text-muted">Recommended: 50-60 characters</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="meta_description" class="form-label">Meta Description</label>
                                        <textarea class="form-control" id="meta_description" name="meta_description" 
                                                  rows="2" maxlength="300"><?php echo $blog_data ? htmlspecialchars($blog_data['meta_description']) : ''; ?></textarea>
                                        <small class="text-muted">Recommended: 150-160 characters</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Publish Settings</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="draft" <?php echo ($blog_data && $blog_data['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                            <option value="published" <?php echo ($blog_data && $blog_data['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="tanggal_publish" class="form-label">Tanggal Publish</label>
                                        <input type="datetime-local" class="form-control" id="tanggal_publish" name="tanggal_publish" 
                                               value="<?php echo $blog_data ? date('Y-m-d\TH:i', strtotime($blog_data['tanggal_publish'])) : date('Y-m-d\TH:i'); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="kategori" class="form-label">Kategori</label>
                                        <input type="text" class="form-control" id="kategori" name="kategori" 
                                               value="<?php echo $blog_data ? htmlspecialchars($blog_data['kategori']) : ''; ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="tags" class="form-label">Tags</label>
                                        <input type="text" class="form-control" id="tags" name="tags" 
                                               value="<?php echo $blog_data ? htmlspecialchars($blog_data['tags']) : ''; ?>" 
                                               placeholder="tag1, tag2, tag3">
                                        <small class="text-muted">Separate with commas</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-image me-2"></i>Featured Image (Thumbnail)</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Current Image Preview -->
                                    <div id="currentImagePreview" class="mb-3">
                                        <?php if ($blog_data && $blog_data['gambar_featured']): ?>
                                        <img src="../assets/img/<?php echo $blog_data['gambar_featured']; ?>" 
                                             class="img-fluid rounded" 
                                             alt="Current Image"
                                             id="currentImg">
                                        <div class="mt-2">
                                            <small class="text-muted">Current: <?php echo $blog_data['gambar_featured']; ?></small>
                                        </div>
                                        <?php else: ?>
                                        <div class="bg-light p-4 text-center rounded" id="noImagePlaceholder">
                                            <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                            <p class="text-muted mb-0">No image uploaded</p>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- New Image Preview -->
                                    <div id="newImagePreview" class="mb-3" style="display: none;">
                                        <img id="previewImg" class="img-fluid rounded" alt="Preview">
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-sm btn-danger" onclick="clearImagePreview()">
                                                <i class="fas fa-times me-1"></i>Remove
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- File Input -->
                                    <div class="mb-3">
                                        <label for="gambar_featured" class="form-label">Upload New Image</label>
                                        <input type="file" 
                                               class="form-control" 
                                               id="gambar_featured" 
                                               name="gambar_featured" 
                                               accept="image/jpeg,image/png,image/gif,image/webp"
                                               onchange="previewImage(this)">
                                        <small class="text-muted d-block mt-1">
                                            <i class="fas fa-info-circle me-1"></i>
                                            JPG, PNG, GIF, WebP. Max 5MB
                                        </small>
                                    </div>
                                    
                                    <!-- Image Guidelines -->
                                    <div class="alert alert-info p-2">
                                        <small>
                                            <strong>Recommended:</strong><br>
                                            • Resolution: 1200x630px<br>
                                            • Aspect Ratio: 16:9<br>
                                            • File size: Under 1MB
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i>Save Blog
                                </button>
                                <a href="blog.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </main>
    </div>
</div>

<script>
// Auto-generate slug from title
document.getElementById('judul')?.addEventListener('input', function() {
    if (!document.getElementById('slug').value || document.getElementById('slug').dataset.auto !== 'false') {
        const slug = this.value.toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/--+/g, '-')
            .trim();
        document.getElementById('slug').value = slug;
    }
});

document.getElementById('slug')?.addEventListener('input', function() {
    this.dataset.auto = 'false';
});

// Image Preview Function
function previewImage(input) {
    const file = input.files[0];
    const newPreview = document.getElementById('newImagePreview');
    const currentPreview = document.getElementById('currentImagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (file) {
        // Validate file size (5MB = 5242880 bytes)
        if (file.size > 5242880) {
            alert('File size too large! Maximum 5MB allowed.');
            input.value = '';
            return;
        }
        
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            alert('Invalid file type! Please use JPG, PNG, GIF, or WebP.');
            input.value = '';
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            newPreview.style.display = 'block';
            currentPreview.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}

// Clear Image Preview
function clearImagePreview() {
    const input = document.getElementById('gambar_featured');
    const newPreview = document.getElementById('newImagePreview');
    const currentPreview = document.getElementById('currentImagePreview');
    
    input.value = '';
    newPreview.style.display = 'none';
    currentPreview.style.display = 'block';
}
</script>

<?php include 'includes/admin_footer.php'; ?>