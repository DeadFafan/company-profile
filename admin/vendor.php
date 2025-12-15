<?php
/**
 * Admin Vendor List (Read Only) - admin/vendor.php
 */
?>

<!-- vendor.php -->
<?php
session_start();
require_once '../includes/koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$page_title = 'Vendor Registrations | Admin Panel';

// Handle status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'approve') {
        mysqli_query($koneksi, "UPDATE mitra_vendor SET status='approved' WHERE id_vendor=$id");
        header('Location: vendor.php?msg=approved');
        exit();
    } elseif ($action == 'reject') {
        mysqli_query($koneksi, "UPDATE mitra_vendor SET status='rejected' WHERE id_vendor=$id");
        header('Location: vendor.php?msg=rejected');
        exit();
    }
}

include 'includes/admin_header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin_sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Vendor Registrations</h1>
            </div>
            
            <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Vendor application <?php echo $_GET['msg']; ?> successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Filter Tabs -->
            <ul class="nav nav-tabs mb-3">
                <li class="nav-item">
                    <a class="nav-link <?php echo !isset($_GET['status']) ? 'active' : ''; ?>" href="vendor.php">All (<?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT id_vendor FROM mitra_vendor")); ?>)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'active' : ''; ?>" href="?status=pending">Pending (<?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT id_vendor FROM mitra_vendor WHERE status='pending'")); ?>)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['status']) && $_GET['status'] == 'approved') ? 'active' : ''; ?>" href="?status=approved">Approved (<?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT id_vendor FROM mitra_vendor WHERE status='approved'")); ?>)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['status']) && $_GET['status'] == 'rejected') ? 'active' : ''; ?>" href="?status=rejected">Rejected (<?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT id_vendor FROM mitra_vendor WHERE status='rejected'")); ?>)</a>
                </li>
            </ul>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama Perusahaan</th>
                            <th>Bidang Usaha</th>
                            <th>PIC</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $where = isset($_GET['status']) ? "WHERE status='" . clean_input($_GET['status']) . "'" : "";
                        $query = "SELECT * FROM mitra_vendor $where ORDER BY created_at DESC";
                        $result = mysqli_query($koneksi, $query);
                        
                        if (mysqli_num_rows($result) > 0):
                            while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?php echo $row['id_vendor']; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['nama_perusahaan']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['bidang_usaha']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pic']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['telepon']); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $row['status'] == 'pending' ? 'warning' : 
                                         ($row['status'] == 'approved' ? 'success' : 'danger'); 
                                ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['id_vendor']; ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <?php if ($row['status'] == 'pending'): ?>
                                    <a href="?action=approve&id=<?php echo $row['id_vendor']; ?>" class="btn btn-success" onclick="return confirm('Approve this vendor?')">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <a href="?action=reject&id=<?php echo $row['id_vendor']; ?>" class="btn btn-danger" onclick="return confirm('Reject this vendor?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        
                        <!-- Detail Modal -->
                        <div class="modal fade" id="detailModal<?php echo $row['id_vendor']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Vendor Details - <?php echo htmlspecialchars($row['nama_perusahaan']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <strong>Nama Perusahaan:</strong><br>
                                                <?php echo htmlspecialchars($row['nama_perusahaan']); ?>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <strong>Bidang Usaha:</strong><br>
                                                <?php echo htmlspecialchars($row['bidang_usaha']); ?>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <strong>PIC:</strong><br>
                                                <?php echo htmlspecialchars($row['nama_pic']); ?> (<?php echo htmlspecialchars($row['jabatan_pic']); ?>)
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <strong>Email:</strong><br>
                                                <a href="mailto:<?php echo $row['email']; ?>"><?php echo htmlspecialchars($row['email']); ?></a>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <strong>Telepon:</strong><br>
                                                <?php echo htmlspecialchars($row['telepon']); ?>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <strong>Website:</strong><br>
                                                <?php echo $row['website'] ? '<a href="' . htmlspecialchars($row['website']) . '" target="_blank">' . htmlspecialchars($row['website']) . '</a>' : '-'; ?>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <strong>Alamat:</strong><br>
                                                <?php echo htmlspecialchars($row['alamat']); ?><br>
                                                <?php echo htmlspecialchars($row['kota'] . ', ' . $row['provinsi'] . ' ' . $row['kode_pos']); ?>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <strong>Deskripsi Perusahaan:</strong><br>
                                                <?php echo nl2br(htmlspecialchars($row['deskripsi_perusahaan'])); ?>
                                            </div>
                                            <?php if ($row['file_dokumen']): ?>
                                            <div class="col-12 mb-3">
                                                <strong>Dokumen:</strong><br>
                                                <a href="../assets/uploads/<?php echo $row['file_dokumen']; ?>" class="btn btn-sm btn-primary" download>
                                                    <i class="fas fa-download me-2"></i>Download Document
                                                </a>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="9" class="text-center">No vendor registrations found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>