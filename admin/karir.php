<?php
/**
 * Admin Career Management - admin/karir.php
 */

session_start();
require_once '../includes/koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$page_title = 'Manage Careers | Admin Panel';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action == 'delete' && $id > 0) {
    mysqli_query($koneksi, "DELETE FROM karir WHERE id_karir = $id");
    header('Location: karir.php?msg=deleted');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $posisi = clean_input($_POST['posisi']);
    $slug = clean_input($_POST['slug']);
    $departemen = clean_input($_POST['departemen']);
    $lokasi = clean_input($_POST['lokasi']);
    $tipe_pekerjaan = clean_input($_POST['tipe_pekerjaan']);
    $level = clean_input($_POST['level']);
    $deskripsi = $_POST['deskripsi'];
    $persyaratan = $_POST['persyaratan'];
    $tanggung_jawab = $_POST['tanggung_jawab'];
    $benefit = clean_input($_POST['benefit']);
    $batas_lamaran = clean_input($_POST['batas_lamaran']);
    $status = clean_input($_POST['status']);
    
    if ($action == 'add') {
        $query = "INSERT INTO karir (posisi, slug, departemen, lokasi, tipe_pekerjaan, level, deskripsi, persyaratan, tanggung_jawab, benefit, batas_lamaran, status) 
                  VALUES ('$posisi', '$slug', '$departemen', '$lokasi', '$tipe_pekerjaan', '$level', '$deskripsi', '$persyaratan', '$tanggung_jawab', '$benefit', '$batas_lamaran', '$status')";
        mysqli_query($koneksi, $query);
        header('Location: karir.php?msg=added');
        exit();
    } elseif ($action == 'edit' && $id > 0) {
        $query = "UPDATE karir SET posisi='$posisi', slug='$slug', departemen='$departemen', lokasi='$lokasi', tipe_pekerjaan='$tipe_pekerjaan', level='$level', deskripsi='$deskripsi', persyaratan='$persyaratan', tanggung_jawab='$tanggung_jawab', benefit='$benefit', batas_lamaran='$batas_lamaran', status='$status' WHERE id_karir = $id";
        mysqli_query($koneksi, $query);
        header('Location: karir.php?msg=updated');
        exit();
    }
}

$karir_data = null;
if ($action == 'edit' && $id > 0) {
    $result = mysqli_query($koneksi, "SELECT * FROM karir WHERE id_karir = $id");
    $karir_data = mysqli_fetch_assoc($result);
}

include 'includes/admin_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin_sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?php echo $action == 'list' ? 'Manage Job Postings' : ($action == 'add' ? 'Add Job' : 'Edit Job'); ?></h1>
                <?php if ($action == 'list'): ?>
                <a href="?action=add" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Job</a>
                <?php endif; ?>
            </div>
            
            <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Job posting successfully <?php echo $_GET['msg']; ?>!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if ($action == 'list'): ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Posisi</th>
                            <th>Departemen</th>
                            <th>Lokasi</th>
                            <th>Tipe</th>
                            <th>Batas Lamaran</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($koneksi, "SELECT * FROM karir ORDER BY created_at DESC");
                        while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?php echo $row['id_karir']; ?></td>
                            <td><?php echo htmlspecialchars($row['posisi']); ?></td>
                            <td><?php echo htmlspecialchars($row['departemen']); ?></td>
                            <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                            <td><span class="badge bg-info"><?php echo str_replace('_', ' ', $row['tipe_pekerjaan']); ?></span></td>
                            <td><?php echo date('d M Y', strtotime($row['batas_lamaran'])); ?></td>
                            <td><span class="badge bg-<?php echo $row['status'] == 'open' ? 'success' : 'secondary'; ?>"><?php echo $row['status']; ?></span></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="?action=edit&id=<?php echo $row['id_karir']; ?>" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                                    <a href="?action=delete&id=<?php echo $row['id_karir']; ?>" class="btn btn-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <form method="POST" class="needs-validation" novalidate>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Posisi/Jabatan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="posisi" value="<?php echo $karir_data ? htmlspecialchars($karir_data['posisi']) : ''; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Slug</label>
                                    <input type="text" class="form-control" name="slug" value="<?php echo $karir_data ? htmlspecialchars($karir_data['slug']) : ''; ?>">
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Departemen</label>
                                        <input type="text" class="form-control" name="departemen" value="<?php echo $karir_data ? htmlspecialchars($karir_data['departemen']) : ''; ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Lokasi</label>
                                        <input type="text" class="form-control" name="lokasi" value="<?php echo $karir_data ? htmlspecialchars($karir_data['lokasi']) : ''; ?>">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="deskripsi" rows="4" required><?php echo $karir_data ? $karir_data['deskripsi'] : ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Persyaratan</label>
                                    <textarea class="form-control" name="persyaratan" rows="5"><?php echo $karir_data ? $karir_data['persyaratan'] : ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tanggung Jawab</label>
                                    <textarea class="form-control" name="tanggung_jawab" rows="5"><?php echo $karir_data ? $karir_data['tanggung_jawab'] : ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Benefit</label>
                                    <textarea class="form-control" name="benefit" rows="3"><?php echo $karir_data ? htmlspecialchars($karir_data['benefit']) : ''; ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header"><h5>Job Details</h5></div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Tipe Pekerjaan</label>
                                    <select class="form-select" name="tipe_pekerjaan">
                                        <option value="full_time" <?php echo ($karir_data && $karir_data['tipe_pekerjaan'] == 'full_time') ? 'selected' : ''; ?>>Full Time</option>
                                        <option value="part_time" <?php echo ($karir_data && $karir_data['tipe_pekerjaan'] == 'part_time') ? 'selected' : ''; ?>>Part Time</option>
                                        <option value="contract" <?php echo ($karir_data && $karir_data['tipe_pekerjaan'] == 'contract') ? 'selected' : ''; ?>>Contract</option>
                                        <option value="internship" <?php echo ($karir_data && $karir_data['tipe_pekerjaan'] == 'internship') ? 'selected' : ''; ?>>Internship</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Level</label>
                                    <select class="form-select" name="level">
                                        <option value="entry" <?php echo ($karir_data && $karir_data['level'] == 'entry') ? 'selected' : ''; ?>>Entry Level</option>
                                        <option value="junior" <?php echo ($karir_data && $karir_data['level'] == 'junior') ? 'selected' : ''; ?>>Junior</option>
                                        <option value="senior" <?php echo ($karir_data && $karir_data['level'] == 'senior') ? 'selected' : ''; ?>>Senior</option>
                                        <option value="manager" <?php echo ($karir_data && $karir_data['level'] == 'manager') ? 'selected' : ''; ?>>Manager</option>
                                        <option value="director" <?php echo ($karir_data && $karir_data['level'] == 'director') ? 'selected' : ''; ?>>Director</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Batas Lamaran</label>
                                    <input type="date" class="form-control" name="batas_lamaran" value="<?php echo $karir_data ? $karir_data['batas_lamaran'] : ''; ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="open" <?php echo ($karir_data && $karir_data['status'] == 'open') ? 'selected' : ''; ?>>Open</option>
                                        <option value="closed" <?php echo ($karir_data && $karir_data['status'] == 'closed') ? 'selected' : ''; ?>>Closed</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i>Save</button>
                            <a href="karir.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>