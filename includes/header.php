<?php 
require_once __DIR__ . '/config.php'; 
require_once __DIR__ . '/db_connection.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - ' : ''; ?>Tafaqquh Fiddin</title>
    <meta name="description" content="Website resmi Lembaga Pengajian Diniah Tafaqquh Fiddin.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Times+New+Roman&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Main Stylesheet with Cache Buster -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo time(); ?>">

    <!-- Slick Carousel for Hero Slider -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    
    <!-- Favicon -->
    <link rel="icon" href="<?php echo BASE_URL; ?>assets/images/favicon.png" type="image/png">
</head>
<body>

<header class="main-header">
    <nav class="navbar container">
        <a href="<?php echo BASE_URL; ?>index.php" class="navbar-brand">
            <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Logo Tafaqquh Fiddin" class="logo">
            <span>Tafaqquh Fiddin</span>
        </a>
        
        <div class="navbar-menu" id="navbarMenu">
            <ul class="navbar-nav">
                <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                <li class="nav-item dropdown">
                    <a href="#" class="dropdown-toggle">Profile <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo BASE_URL; ?>pages/sejarah.php">Sejarah</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/visi_misi.php">Visi dan Misi</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/biografi.php">Biografi Pimpinan</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/sambutan.php">Sambutan</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/struktural.php">Struktural Anggota</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="dropdown-toggle">Akademik <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo BASE_URL; ?>pages/ulya.php">Ulya</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/wustho.php">Wustho</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/ula.php">Ula</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/idatz.php">I'datz</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="dropdown-toggle">Galeri <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo BASE_URL; ?>pages/galeri_foto.php">Foto</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/galeri_video.php">Video</a></li>
                    </ul>
                </li>
                <li><a href="<?php echo BASE_URL; ?>pages/bantuan.php">Bantuan</a></li>
                <li><a href="<?php echo BASE_URL; ?>pages/pengumuman.php">Pengumuman</a></li>
            </ul>
        </div>
        
        <button class="hamburger-menu" id="hamburgerMenu" aria-label="Toggle Menu">
            <i class="fas fa-bars"></i>
        </button>
    </nav>
</header>

<main class="main-content">