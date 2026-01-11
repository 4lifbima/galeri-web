<?php
require_once 'config.php';

// Proteksi: Hanya admin yang bisa akses
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah 'action' dan 'id' ada di URL
if (isset($_GET['action']) && isset($_GET['id'])) {
    
    $action = $_GET['action'];
    $id = (int)$_GET['id']; // Casting ke integer untuk keamanan

    if ($action == 'approve') {
        // --- AKSI APPROVE ---
        $stmt = $conn->prepare("UPDATE karya SET status = 'approved' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

    } elseif ($action == 'delete') {
        // --- AKSI DELETE ---

        // 1. Ambil path file sebelum dihapus dari DB
        $stmt = $conn->prepare("SELECT thumbnail_path, file_zip_path FROM karya WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $thumbnail_path = $row['thumbnail_path'];
            $file_zip_path = $row['file_zip_path'];

            // 2. Hapus data dari Database
            $stmt_delete = $conn->prepare("DELETE FROM karya WHERE id = ?");
            $stmt_delete->bind_param("i", $id);
            
            if ($stmt_delete->execute()) {
                // 3. Jika berhasil hapus DB, hapus file fisik dari server
                if (file_exists($thumbnail_path)) {
                    unlink($thumbnail_path);
                }
                if (file_exists($file_zip_path)) {
                    unlink($file_zip_path);
                }
            }
            $stmt_delete->close();
        }
        $stmt->close();
    }

    $conn->close();
}

// Setelah selesai, kembalikan ke halaman admin
header("Location: ../dashboard");
exit;
?>
