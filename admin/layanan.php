<?php
/**
 * Admin Services/Layanan Management (CRUD)
 * /admin/layanan.php
 */

session_start();
require_once '../includes/koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$page_title = 'Manage Services | Admin Panel';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Delete
if ($action == 'delete' && $id > 0) {
    mysqli_query($koneksi, "DELETE FROM layanan WHERE id_layanan = $id");
    header('Location: layanan.php?msg=deleted');
    exit();
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $nama_layanan = clean_input($_POST['nama_layanan']);
    $slug = clean_input($_POST['slug']);
    $deskripsi_singkat = clean_input($_POST['deskripsi_singkat']);
    $deskripsi_lengkap = $_POST['deskripsi_lengkap'];
    $icon = clean_input($_POST['icon']);
    $urutan = (int)$_POST['urutan'];
    $status = clean_input($_POST['status']);
    $meta_title = clean_input($_POST['meta_title']);
    $meta_description = clean_input($_POST['meta_description']);
    
    // Handle image upload
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            $new_filename = 'service_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/img/' . $new_filename)) {
                $gambar = $new_filename;
            }
        }
    }
    
    if ($action == 'add') {
        $query = "INSERT INTO layanan (nama_layanan, slug, deskripsi_singkat, deskripsi_lengkap, icon, gambar, urutan, status, meta_title, meta_description) 
                  VALUES ('$nama_layanan', '$slug', '$deskripsi_singkat', '$deskripsi_lengkap', '$icon', '$gambar', $urutan, '$status', '$meta_title', '$meta_description')";
        mysqli_query($koneksi, $query);
        header('Location: layanan.php?msg=added');
        exit();
    } elseif ($action == 'edit' && $id > 0) {
        if (empty($gambar)) {
            $existing = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar FROM layanan WHERE id_layanan = $id"));
            $gambar = $existing['gambar'];
        }
        $query = "UPDATE layanan SET nama_layanan='$nama_layanan', slug='$slug', deskripsi_singkat='$deskripsi_singkat', deskripsi_lengkap='$deskripsi_lengkap', icon='$icon', gambar='$gambar', urutan=$urutan, status='$status', meta_title='$meta_title', meta_description='$meta_description' WHERE id_layanan = $id";
        mysqli_query($koneksi, $query);
        header('Location: layanan.php?msg=updated');
        exit();
    }
}

$layanan_data = null;
if ($action == 'edit' && $id > 0) {
    $result = mysqli_query($koneksi, "SELECT * FROM layanan WHERE id_layanan = $id");
    $layanan_data = mysqli_fetch_assoc($result);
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
                    if ($action == 'add') echo 'Add New Service';
                    elseif ($action == 'edit') echo 'Edit Service';
                    else echo 'Manage Services';
                    ?>
                </h1>
                <?php if ($action == 'list'): ?>
                <a href="?action=add" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Service
                </a>
                <?php endif; ?>
            </div>
            
            <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                Service successfully <?php echo $_GET['msg']; ?>!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if ($action == 'list'): ?>
                <!-- Services List -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nama Layanan</th>
                                <th>Slug</th>
                                <th>Icon</th>
                                <th>Urutan</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM layanan ORDER BY urutan ASC, id_layanan DESC";
                            $result = mysqli_query($koneksi, $query);
                            while ($row = mysqli_fetch_assoc($result)):
                            ?>
                            <tr>
                                <td><?php echo $row['id_layanan']; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['nama_layanan']); ?></strong></td>
                                <td><code><?php echo htmlspecialchars($row['slug']); ?></code></td>
                                <td><i class="fas <?php echo $row['icon']; ?> text-primary"></i></td>
                                <td><?php echo $row['urutan']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $row['status'] == 'aktif' ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="?action=edit&id=<?php echo $row['id_layanan']; ?>" class="btn btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $row['id_layanan']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Delete this service?')">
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
                                        <label for="nama_layanan" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" 
                                               value="<?php echo $layanan_data ? htmlspecialchars($layanan_data['nama_layanan']) : ''; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="slug" class="form-label">Slug (URL) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="slug" name="slug" 
                                               value="<?php echo $layanan_data ? htmlspecialchars($layanan_data['slug']) : ''; ?>" required>
                                        <small class="text-muted">Auto-generated from name if left empty</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="deskripsi_singkat" class="form-label">Deskripsi Singkat</label>
                                        <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="2"><?php echo $layanan_data ? htmlspecialchars($layanan_data['deskripsi_singkat']) : ''; ?></textarea>
                                        <small class="text-muted">Short description for cards/listings</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="deskripsi_lengkap" class="form-label">Deskripsi Lengkap</label>
                                        <textarea class="form-control" id="deskripsi_lengkap" name="deskripsi_lengkap" rows="10"><?php echo $layanan_data ? $layanan_data['deskripsi_lengkap'] : ''; ?></textarea>
                                        <small class="text-muted">Full description for detail page (HTML allowed)</small>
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
                                               value="<?php echo $layanan_data ? htmlspecialchars($layanan_data['meta_title']) : ''; ?>" 
                                               maxlength="200">
                                        <small class="text-muted">Recommended: 50-60 characters</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="meta_description" class="form-label">Meta Description</label>
                                        <textarea class="form-control" id="meta_description" name="meta_description" 
                                                  rows="2" maxlength="300"><?php echo $layanan_data ? htmlspecialchars($layanan_data['meta_description']) : ''; ?></textarea>
                                        <small class="text-muted">Recommended: 150-160 characters</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Settings</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="icon" class="form-label">Icon (Font Awesome)</label>
                                        <input type="text" class="form-control" id="icon" name="icon" 
                                               value="<?php echo $layanan_data ? htmlspecialchars($layanan_data['icon']) : 'fa-cogs'; ?>" 
                                               placeholder="fa-briefcase">
                                        <small class="text-muted">
                                            Example: fa-briefcase, fa-laptop-code
                                            <a href="https://fontawesome.com/icons" target="_blank">Browse icons</a>
                                        </small>
                                        <div class="mt-2">
                                            <span class="text-muted">Preview: </span>
                                            <i class="fas <?php echo $layanan_data ? $layanan_data['icon'] : 'fa-cogs'; ?> fa-2x text-primary" id="icon-preview"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="urutan" class="form-label">Urutan</label>
                                        <input type="number" class="form-control" id="urutan" name="urutan" 
                                               value="<?php echo $layanan_data ? $layanan_data['urutan'] : '0'; ?>">
                                        <small class="text-muted">Display order (lower number = higher priority)</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="aktif" <?php echo ($layanan_data && $layanan_data['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                            <option value="nonaktif" <?php echo ($layanan_data && $layanan_data['status'] == 'nonaktif') ? 'selected' : ''; ?>>Non-aktif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Service Image</h5>
                                </div>
                                <div class="card-body">
                                    <?php if ($layanan_data && $layanan_data['gambar']): ?>
                                    <img src="../assets/img/<?php echo $layanan_data['gambar']; ?>" class="img-fluid mb-3 rounded" alt="Current Image">
                                    <?php endif; ?>
                                    
                                    <div class="mb-3">
                                        <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                        <small class="text-muted">JPG, PNG, GIF. Max 5MB</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i>Save Service
                                </button>
                                <a href="layanan.php" class="btn btn-secondary">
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
// Auto-generate slug from service name
document.getElementById('nama_layanan')?.addEventListener('input', function() {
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

// Icon preview
document.getElementById('icon')?.addEventListener('input', function() {
    const preview = document.getElementById('icon-preview');
    preview.className = 'fas ' + this.value + ' fa-2x text-primary';
});
</script>

<?php include 'includes/admin_footer.php'; ?>