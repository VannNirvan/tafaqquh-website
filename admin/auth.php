<?php
// auth.php - Penjaga Halaman Admin

// Mulai sesi jika belum ada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Periksa apakah pengguna sudah login. Jika tidak, arahkan ke halaman login.
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Fungsi untuk memeriksa apakah role pengguna adalah MASTER
function require_master_role() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'MASTER') {
        // Jika bukan MASTER, tampilkan pesan error dan hentikan eksekusi
        http_response_code(403);
        die("<h1>403 Forbidden</h1><p>Anda tidak memiliki hak akses untuk mengunjungi halaman ini.</p><a href='dashboard.php'>Kembali ke Dashboard</a>");
    }
}

// Simpan detail pengguna ke variabel agar mudah diakses
$CURRENT_USER = [
    'id' => $_SESSION['id'] ?? null,
    'username' => $_SESSION['username'] ?? '',
    'nama_lengkap' => $_SESSION['nama_lengkap'] ?? '',
    'role' => $_SESSION['role'] ?? ''
];

?>
