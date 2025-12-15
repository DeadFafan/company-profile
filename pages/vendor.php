<?php
/**
 * Vendor Registration Page
 * /pages/vendor.php
 */

require_once '../includes/koneksi.php';

$page_title = 'Vendor Management - Daftar Menjadi Mitra | ' . $site_name;
$page_description = 'Daftarkan perusahaan Anda sebagai mitra vendor kami. Bergabunglah dengan jaringan vendor profesional dan kembangkan bisnis bersama kami.';
$page_keywords = 'daftar vendor, kemitraan bisnis, mitra vendor jakarta, ' . $site_keywords;

$success_message = '';
$error_message = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_perusahaan = clean_input($_POST['nama_perusahaan']);
    $bidang_usaha = clean_input($_POST['bidang_usaha']);
    $nama_pic = clean_input($_POST['nama_pic']);
    $jabatan_pic = clean_input($_POST['jabatan_pic']);
    $email = clean_input($_POST['email']);
    $telepon = clean_input($_POST['telepon']);
    $alamat = clean_input($_POST['alamat']);
    $kota = clean_input($_POST['kota']);
    $provinsi = clean_input($_POST['provinsi']);
    $kode_pos = clean_input($_POST['kode_pos']);
    $website = clean_input($_POST['website']);
    $deskripsi_perusahaan = clean_input($_POST['deskripsi_perusahaan']);
    
    // Handle file upload
    $file_dokumen = '';
    if (isset($_FILES['file_dokumen']) && $_FILES['file_dokumen']['error'] == 0) {
        $allowed = array('pdf', 'doc', 'docx');
        $filename = $_FILES['file_dokumen']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'vendor_' . time() . '.' . $ext;
            $upload_path = '../assets/uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['file_dokumen']['tmp_name'], $upload_path)) {
                $file_dokumen = $new_filename;
            }
        }
    }
    
    // Insert to database
    $query = "INSERT INTO mitra_vendor (nama_perusahaan, bidang_usaha, nama_pic, jabatan_pic, email, telepon, alamat, kota, provinsi, kode_pos, website, deskripsi_perusahaan, file_dokumen) 
              VALUES ('$nama_perusahaan', '$bidang_usaha', '$nama_pic', '$jabatan_pic', '$email', '$telepon', '$alamat', '$kota', '$provinsi', '$kode_pos', '$website', '$deskripsi_perusahaan', '$file_dokumen')";
    
    if (mysqli_query($koneksi, $query)) {
        $success_message = 'Terima kasih! Pendaftaran vendor Anda telah berhasil dikirim. Tim kami akan menghubungi Anda dalam 3-5 hari kerja.';
    } else {
        $error_message = 'Maaf, terjadi kesalahan. Silakan coba lagi nanti.';
    }
}

include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container text-center">
        <h1 class="hero-title">Vendor Management</h1>
        <p class="hero-subtitle">Bergabunglah dengan jaringan mitra vendor profesional kami</p>
    </div>
</section>

<!-- Vendor Registration Form -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $success_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h2 class="card-title mb-4">Formulir Pendaftaran Vendor</h2>
                        <p class="text-muted mb-4">Lengkapi formulir di bawah ini untuk mendaftarkan perusahaan Anda sebagai vendor partner kami.</p>
                        
                        <form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
                            <h4 class="mb-3">Informasi Perusahaan</h4>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama_perusahaan" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" required>
                                    <div class="invalid-feedback">Mohon isi nama perusahaan.</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="bidang_usaha" class="form-label">Bidang Usaha <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="bidang_usaha" name="bidang_usaha" required>
                                    <div class="invalid-feedback">Mohon isi bidang usaha.</div>
                                </div>
                                
                                <div class="col-12">
                                    <label for="deskripsi_perusahaan" class="form-label">Deskripsi Perusahaan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="deskripsi_perusahaan" name="deskripsi_perusahaan" rows="4" required></textarea>
                                    <div class="invalid-feedback">Mohon isi deskripsi perusahaan.</div>
                                </div>
                                
                                <div class="col-12">
                                    <label for="website" class="form-label">Website</label>
                                    <input type="url" class="form-control" id="website" name="website" placeholder="https://">
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            <h4 class="mb-3">Person In Charge (PIC)</h4>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama_pic" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama_pic" name="nama_pic" required>
                                    <div class="invalid-feedback">Mohon isi nama PIC.</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="jabatan_pic" class="form-label">Jabatan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="jabatan_pic" name="jabatan_pic" required>
                                    <div class="invalid-feedback">Mohon isi jabatan PIC.</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                    <div class="invalid-feedback">Mohon isi email yang valid.</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="telepon" name="telepon" required>
                                    <div class="invalid-feedback">Mohon isi nomor telepon.</div>
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            <h4 class="mb-3">Alamat Perusahaan</h4>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                                    <div class="invalid-feedback">Mohon isi alamat lengkap.</div>
                                </div>
                                
                                <div class="col-md-4">
                                    <label for="kota" class="form-label">Kota <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="kota" name="kota" required>
                                    <div class="invalid-feedback">Mohon isi kota.</div>
                                </div>
                                
                                <div class="col-md-4">
                                    <label for="provinsi" class="form-label">Provinsi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="provinsi" name="provinsi" required>
                                    <div class="invalid-feedback">Mohon isi provinsi.</div>
                                </div>
                                
                                <div class="col-md-4">
                                    <label for="kode_pos" class="form-label">Kode Pos <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="kode_pos" name="kode_pos" required>
                                    <div class="invalid-feedback">Mohon isi kode pos.</div>
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            <h4 class="mb-3">Dokumen Pendukung</h4>
                            
                            <div class="mb-3">
                                <label for="file_dokumen" class="form-label">Upload Dokumen Perusahaan (PDF, DOC, DOCX)</label>
                                <input type="file" class="form-control" id="file_dokumen" name="file_dokumen" accept=".pdf,.doc,.docx">
                                <small class="text-muted">Upload dokumen seperti profil perusahaan, sertifikat, atau dokumen legal lainnya. Max 5MB.</small>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="agreement" required>
                                <label class="form-check-label" for="agreement">
                                    Saya menyetujui bahwa data yang saya berikan adalah benar dan dapat diverifikasi. <span class="text-danger">*</span>
                                </label>
                                <div class="invalid-feedback">Anda harus menyetujui persyaratan.</div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-paper-plane me-2"></i> Kirim Pendaftaran
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Info Section -->
                <div class="card mt-4 bg-primary-light border-0">
                    <div class="card-body">
                        <h4 class="card-title">Mengapa Menjadi Vendor Partner Kami?</h4>
                        <ul class="mb-0">
                            <li>Akses ke proyek-proyek berkualitas tinggi</li>
                            <li>Pembayaran tepat waktu sesuai kesepakatan</li>
                            <li>Kesempatan kolaborasi jangka panjang</li>
                            <li>Networking dengan profesional industri</li>
                            <li>Dukungan teknis dan operasional</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>