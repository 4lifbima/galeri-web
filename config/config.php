<?php
// Mulai session di file konfigurasi agar tersedia di semua halaman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- KONFIGURASI DATABASE ---
$DB_HOST = 'localhost'; // Ganti dengan host Anda
$DB_USER = 'root';      // Ganti dengan username DB Anda
$DB_PASS = '';          // Ganti dengan password DB Anda
$DB_NAME = 'akarya-web';  // Ganti dengan nama database Anda
// ----------------------------

// Buat koneksi
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}

// Set charset ke utf8mb4 untuk dukungan karakter penuh
$conn->set_charset("utf8mb4");

?>