<?php
require_once 'config.php'; 

// Cek jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['email'];
    $password = $_POST['password'];

    // Gunakan prepared statements untuk keamanan
    $stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Password benar! Buat session
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['email'];
            
            // Redirect ke halaman admin
            header("Location: ../dashboard");
            exit;
        } else {
            // Password salah
            header("Location: ../login.php?error=1");
            exit;
        }
    } else {
        // Username tidak ditemukan
        header("Location: ../login.php?error=1");
        exit;
    }

    $stmt->close();
    $conn->close();

} else {
    // Jika diakses langsung, redirect ke login
    header("Location: login.php");
    exit;
}
?>
