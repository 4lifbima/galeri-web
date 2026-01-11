<?php
require_once 'config.php'; // Panggil koneksi DB dan session

// Direktori target untuk upload
$thumbnail_dir = "../uploads/thumbnails/";
$file_dir = "../uploads/files/";

// Batas ukuran file (misal: 2MB untuk gambar, 10MB untuk zip)
$max_thumb_size = 2 * 1024 * 1024; // 2 MB
$max_file_size = 10 * 1024 * 1024; // 10 MB

// Tipe file yang diizinkan
$allowed_thumb_types = ['jpg', 'jpeg', 'png', 'gif'];
$allowed_file_types = ['zip', 'rar'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ambil data dari form
    $nama_pengirim = $_POST['nama_pengirim'];
    $judul_karya = $_POST['judul_karya'];
    $deskripsi = $_POST['deskripsi'] ?? ''; // Deskripsi opsional

    // 2. Validasi Input Dasar
    if (empty($nama_pengirim) || empty($judul_karya) || empty($_FILES['thumbnail']) || empty($_FILES['file_zip'])) {
        $_SESSION['upload_error'] = "Semua bidang wajib diisi.";
        header("Location: upload.php");
        exit;
    }

    // --- 3. Proses Upload Thumbnail ---
    $thumbnail_name = $_FILES['thumbnail']['name'];
    $thumbnail_size = $_FILES['thumbnail']['size'];
    $thumbnail_tmp = $_FILES['thumbnail']['tmp_name'];
    $thumbnail_ext = strtolower(pathinfo($thumbnail_name, PATHINFO_EXTENSION));

    if (!in_array($thumbnail_ext, $allowed_thumb_types)) {
        $_SESSION['upload_error'] = "Format thumbnail tidak valid. Hanya JPG, PNG, GIF diizinkan.";
        header("Location: ../upload.php");
        exit;
    }
    if ($thumbnail_size > $max_thumb_size) {
        $_SESSION['upload_error'] = "Ukuran thumbnail terlalu besar. Maksimal 2MB.";
        header("Location: ../upload.php");
        exit;
    }

    // Buat nama file unik
    $thumbnail_new_name = uniqid('thumb_', true) . '.' . $thumbnail_ext;
    $thumbnail_path = $thumbnail_dir . $thumbnail_new_name;

    // Pindahkan file thumbnail
    if (!move_uploaded_file($thumbnail_tmp, $thumbnail_path)) {
        $_SESSION['upload_error'] = "Gagal memindahkan thumbnail.";
        header("Location: ../upload.php");
        exit;
    }

    // --- 4. Proses Upload File ZIP/RAR ---
    $file_name = $_FILES['file_zip']['name'];
    $file_size = $_FILES['file_zip']['size'];
    $file_tmp = $_FILES['file_zip']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_file_types)) {
        $_SESSION['upload_error'] = "Format file proyek tidak valid. Hanya ZIP, RAR diizinkan.";
        unlink($thumbnail_path); // Hapus thumbnail yang sudah terlanjur diupload
        header("Location: ../upload.php");
        exit;
    }
    if ($file_size > $max_file_size) {
        $_SESSION['upload_error'] = "Ukuran file proyek terlalu besar. Maksimal 10MB.";
        unlink($thumbnail_path); // Hapus thumbnail
        header("Location: ../upload.php");
        exit;
    }

    // Buat nama file unik
    $file_new_name = uniqid('file_', true) . '.' . $file_ext;
    $file_path = $file_dir . $file_new_name;

    // Pindahkan file zip
    if (!move_uploaded_file($file_tmp, $file_path)) {
        $_SESSION['upload_error'] = "Gagal memindahkan file proyek.";
        unlink($thumbnail_path); // Hapus thumbnail
        header("Location: ../upload.php");
        exit;
    }

    // --- 5. Insert ke Database ---
    // Semua file berhasil di-upload, sekarang masukkan ke DB
    $stmt = $conn->prepare("INSERT INTO karya (nama_pengirim, judul_karya, deskripsi, file_zip_path, thumbnail_path, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sssss", $nama_pengirim, $judul_karya, $deskripsi, $file_path, $thumbnail_path);

    if ($stmt->execute()) {
        // Berhasil! Set session untuk toast notifikasi
        $_SESSION['upload_success'] = true;
        
        // Redirect ke halaman index
        header("Location: ../");
        exit;
    } else {
        // Gagal insert DB
        $_SESSION['upload_error'] = "Terjadi kesalahan database. Coba lagi.";
        unlink($thumbnail_path); // Hapus file yang sudah diupload
        unlink($file_path);      // Hapus file yang sudah diupload
        header("Location: ../upload.php");
        exit;
    }

    $stmt->close();
    $conn->close();

} else {
    // Jika diakses langsung
    header("Location: ../upload.php");
    exit;
}
?>
