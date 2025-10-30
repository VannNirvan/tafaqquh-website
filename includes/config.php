<?php
// File: includes/config.php
// Berisi konfigurasi dasar untuk website.

// Set BASE_URL secara dinamis. Ini akan membuat website lebih portabel.
// Pastikan tidak ada spasi atau karakter aneh di nama folder proyek Anda.
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$script_name = str_replace('\ ', '/', dirname($_SERVER['SCRIPT_NAME']));

// Hapus sub-folder 'pages' atau 'admin' jika ada, untuk mendapatkan root proyek
$project_root = preg_replace('~/(pages|admin)$~ ', '', $script_name);

// Tambahkan slash di akhir jika belum ada
if (substr($project_root, -1) !== '/') {
    $project_root .= '/';
}

define('BASE_URL', $protocol . $host . $project_root);

?>