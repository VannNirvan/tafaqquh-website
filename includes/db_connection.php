<?php
// Konfigurasi Database
// Ganti nilai-nilai di bawah ini dengan kredensial database Anda.

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // <-- Ganti dengan username database Anda
define('DB_PASSWORD', ''); // <-- Ganti dengan password database Anda
define('DB_NAME', 'tafaqquh_fiddin_db');

// Membuat koneksi ke database
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Memeriksa koneksi
if($conn->connect_error){
    // Jika koneksi gagal, hentikan eksekusi dan tampilkan pesan error.
    die("ERROR: Tidak dapat terhubung ke database. " . $conn->connect_error);
}

// Mengatur set karakter koneksi ke utf8mb4 untuk mendukung karakter internasional
if (!$conn->set_charset("utf8mb4")) {
    // Jika gagal, tampilkan pesan error (opsional, untuk debugging)
    // printf("Error loading character set utf8mb4: %s\n", $conn->error);
}

// Set zona waktu default untuk fungsi tanggal/waktu PHP dan MySQL
date_default_timezone_set('Asia/Jakarta');
$conn->query("SET time_zone = '+07:00'");

?>