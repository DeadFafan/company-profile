<?php
/**
 * Admin News Management (CRUD) - admin/berita.php
 * Similar structure to blog.php
 */

session_start();
require_once '../includes/koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$page_title = 'Manage News | Admin Panel';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Delete
if ($action == 'delete' && $id > 0) {
    mysqli_query($koneksi, "DELETE FROM berita WHERE id_berita = $id");
    header('Location: berita.php?msg=deleted');
    exit();
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $judul = clean_input($_POST['judul']);
    $slug = clean_input($_POST['slug']);
    $excerpt = clean_input($_POST['excerpt']);
    $konten = $_POST['konten'];
    $kategori = clean_input($_POST['kategori']);
    $status = clean_input($_POST['status']);
    $meta_title = clean_input($_POST['meta_title']);
    $meta_description = clean_input($_POST['meta_description']);
    $tanggal_publish = clean_input($_POST['tanggal_publish']);
    
    $gambar_featured = '';
    if (isset($_FILES['gambar_featured']) && $_FILES['gambar_featured']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['gambar_featured']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            $new_filename = 'news_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['gambar_featured']['tmp_name'], '../assets/img/' . $new_filename)) {
                $gambar_featured = $new_filename;
            }
        }
    }
    
    if ($action == 'add') {
        $query = "INSERT INTO berita (judul, slug, excerpt, konten, gambar_featured, kategori, status, meta_title, meta_description, tanggal_publish, id_pengguna, penulis) 
                  VALUES ('$judul', '$slug', '$excerpt', '$konten', '$gambar_featured', '$kategori', '$status', '$meta_title', '$meta_description', '$tanggal_publish', {$_SESSION['admin_id']}, '{$_SESSION['admin_nama']}')";
        mysqli_query($koneksi, $query);
        header('Location: berita.php?msg=added');
        exit();
    } elseif ($action == 'edit' && $id > 0) {
        if (empty($gambar_featured)) {
            $existing = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT gambar_featured FROM berita WHERE id_berita = $id"));
            $gambar_featured = $existing['gambar_featured'];
        }
        $query = "UPDATE berita SET judul='$judul', slug='$slug', excerpt='$excerpt', konten='$konten', gambar_featured='$gambar_featured', kategori='$kategori', status='$status', meta_title='$meta_title', meta_description='$meta_description', tanggal_publish='$tanggal_publish' WHERE id_berita = $id";
        mysqli_query($koneksi, $query);
        header('Location: berita.php?msg=updated');
        exit();
    }
}

$news_data = null;
if ($action == 'edit' && $id > 0) {
    $result = mysqli_query($koneksi, "SELECT * FROM berita WHERE id_berita = $id");
    $news_data = mysqli_fetch_assoc($result);
}

include 'includes/admin_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin_sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?php echo $action == 'list' ? 'Manage News' : ($action == 'add' ? 'Add News' : 'Edit News'); ?></h1>
                <?php if ($action == 'list'): ?>
                <a href="?action=add" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add News</a>
                <?php endif; ?>
            </div>
            
            <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                News successfully <?php echo $_GET['msg'] == 'added' ? 'added' : ($_GET['msg'] == 'updated' ? 'updated' : 'deleted'); ?>!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if ($action == 'list'): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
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
                        $result = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY created_at DESC");
                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?php echo $row['id_berita']; ?></td>
                            <td><?php echo htmlspecialchars($row['judul']); ?></td>
                            <td><span class="badge bg-info"><?php echo $row['kategori']; ?></span></td>
                            <td><span class="badge bg-<?php echo $row['status'] == 'published' ? 'success' : 'warning'; ?>"><?php echo $row['status']; ?></span></td>
                            <td><?php echo format_tanggal($row['tanggal_publish']); ?></td>
                            <td><?php echo $row['views']; ?></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="?action=edit&id=<?php echo $row['id_berita']; ?>" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                                    <a href="?action=delete&id=<?php echo $row['id_berita']; ?>" class="btn btn-danger" onclick="return confirm('Delete this news?')"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <!-- Form similar to blog.php - omitted for brevity, use same structure -->
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Judul <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="judul" value="<?php echo $news_data ? htmlspecialchars($news_data['judul']) : ''; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Slug</label>
                                    <input type="text" class="form-control" name="slug" value="<?php echo $news_data ? htmlspecialchars($news_data['slug']) : ''; ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Excerpt</label>
                                    <textarea class="form-control" name="excerpt" rows="3"><?php echo $news_data ? htmlspecialchars($news_data['excerpt']) : ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Konten <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="konten" rows="15" required><?php echo $news_data ? $news_data['konten'] : ''; ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header"><h5>SEO Settings</h5></div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" class="form-control" name="meta_title" value="<?php echo $news_data ? htmlspecialchars($news_data['meta_title']) : ''; ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Meta Description</label>
                                    <textarea class="form-control" name="meta_description" rows="2"><?php echo $news_data ? htmlspecialchars($news_data['meta_description']) : ''; ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header"><h5>Publish</h5></div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="draft" <?php echo ($news_data && $news_data['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                        <option value="published" <?php echo ($news_data && $news_data['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Publish</label>
                                    <input type="datetime-local" class="form-control" name="tanggal_publish" value="<?php echo $news_data ? date('Y-m-d\TH:i', strtotime($news_data['tanggal_publish'])) : date('Y-m-d\TH:i'); ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Kategori</label>
                                    <input type="text" class="form-control" name="kategori" value="<?php echo $news_data ? htmlspecialchars($news_data['kategori']) : ''; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="card mb-4">
                            <div class="card-header"><h5>Featured Image</h5></div>
                            <div class="card-body">
                                <?php if ($news_data && $news_data['gambar_featured']): ?>
                                <img src="../assets/img/<?php echo $news_data['gambar_featured']; ?>" class="img-fluid mb-3">
                                <?php endif; ?>
                                <input type="file" class="form-control" name="gambar_featured" accept="image/*">
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i>Save</button>
                            <a href="berita.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
