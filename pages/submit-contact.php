<?php
/**
 * Contact Form Submission Handler
 * /pages/submit-contact.php
 */

session_start();
require_once '../includes/koneksi.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: ' . $base_url);
    exit();
}

// Get form data
$nama = clean_input($_POST['nama']);
$email = clean_input($_POST['email']);
$telepon = clean_input($_POST['telepon']);
$pesan = clean_input($_POST['pesan']);

// Basic validation
$errors = [];

if (empty($nama)) {
    $errors[] = 'Nama harus diisi';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email tidak valid';
}

if (empty($telepon)) {
    $errors[] = 'Nomor telepon harus diisi';
}

if (empty($pesan)) {
    $errors[] = 'Pesan harus diisi';
}

// If there are errors, redirect back with error message
if (!empty($errors)) {
    $_SESSION['contact_error'] = implode(', ', $errors);
    header('Location: ' . $base_url . 'index.php#contact');
    exit();
}

// Save to database (optional - create contact_messages table if needed)
// You can also just send email without saving to database

// Send email notification
$to = $site_email;
$subject = 'New Contact Form Submission - ' . $site_name;
$message = "
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #0049A9; color: white; padding: 20px; text-align: center; }
        .content { background-color: #f8f9fa; padding: 20px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #333; }
        .value { color: #666; margin-top: 5px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h2>New Contact Form Submission</h2>
        </div>
        <div class='content'>
            <div class='field'>
                <div class='label'>Nama:</div>
                <div class='value'>" . htmlspecialchars($nama) . "</div>
            </div>
            <div class='field'>
                <div class='label'>Email:</div>
                <div class='value'>" . htmlspecialchars($email) . "</div>
            </div>
            <div class='field'>
                <div class='label'>Telepon:</div>
                <div class='value'>" . htmlspecialchars($telepon) . "</div>
            </div>
            <div class='field'>
                <div class='label'>Pesan:</div>
                <div class='value'>" . nl2br(htmlspecialchars($pesan)) . "</div>
            </div>
            <div style='margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; color: #999; font-size: 12px;'>
                <p>This message was sent from the contact form on " . $site_name . "</p>
                <p>Date: " . date('d F Y, H:i:s') . "</p>
            </div>
        </div>
    </div>
</body>
</html>
";

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: " . $site_name . " <noreply@" . $_SERVER['HTTP_HOST'] . ">" . "\r\n";
$headers .= "Reply-To: " . $email . "\r\n";

// Send email
$mail_sent = mail($to, $subject, $message, $headers);

// Optional: Save to database
// Uncomment if you want to save contact form submissions
/*
$query = "INSERT INTO contact_messages (nama, email, telepon, pesan, created_at) 
          VALUES ('$nama', '$email', '$telepon', '$pesan', NOW())";
mysqli_query($koneksi, $query);
*/

// Set success message
if ($mail_sent) {
    $_SESSION['contact_success'] = 'Terima kasih! Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.';
} else {
    $_SESSION['contact_error'] = 'Maaf, terjadi kesalahan saat mengirim pesan. Silakan coba lagi atau hubungi kami melalui email/telepon.';
}

// Redirect back to homepage
header('Location: ' . $base_url . 'index.php#contact');
exit();
?>