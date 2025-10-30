<?php
// Sertakan file otentikasi utama. Ini akan menangani pengecekan sesi.
require_once 'auth.php';

// Mendapatkan nama file saat ini untuk menandai menu aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel'; ?> - Tafaqquh Fiddin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Tafaqquh Fiddin</h3>
            </div>
            <ul class="sidebar-nav">
                <li class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                </li>
                <li class="<?php echo ($current_page == 'manage_berita.php' || $current_page == 'add_berita.php' || $current_page == 'edit_berita.php') ? 'active' : ''; ?>">
                    <a href="manage_berita.php"><i class="fas fa-newspaper"></i> Berita</a>
                </li>
                <li class="<?php echo ($current_page == 'manage_galeri_foto.php') ? 'active' : ''; ?>">
                    <a href="manage_galeri_foto.php"><i class="fas fa-images"></i> Galeri Foto</a>
                </li>
                <li class="<?php echo ($current_page == 'manage_galeri_video.php') ? 'active' : ''; ?>">
                    <a href="manage_galeri_video.php"><i class="fas fa-video"></i> Galeri Video</a>
                </li>
                <li class="<?php echo ($current_page == 'manage_pengumuman.php') ? 'active' : ''; ?>">
                    <a href="manage_pengumuman.php"><i class="fas fa-bullhorn"></i> Pengumuman</a>
                </li>
                
                <?php if ($CURRENT_USER['role'] === 'MASTER'): ?>
                    <li class="<?php echo ($current_page == 'manage_users.php' || $current_page == 'add_user.php' || $current_page == 'edit_user.php') ? 'active' : ''; ?>">
                        <a href="manage_users.php"><i class="fas fa-users-cog"></i> Manajemen User</a>
                    </li>
                <?php endif; ?>

                <li>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </li>
            </ul>
        </aside>
        <main class="main-content">
            <header class="admin-header">
                <h1><?php echo $page_title ?? 'Dashboard'; ?></h1>
                <span>Selamat datang, <strong><?php echo htmlspecialchars($CURRENT_USER['nama_lengkap']); ?></strong> (<?php echo htmlspecialchars($CURRENT_USER['role']); ?>)</span>
            </header>
            <div class="content-area">
