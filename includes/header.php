<?php 
require_once __DIR__ . '/config.php'; 
require_once __DIR__ . '/db_connection.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>assets/images/logo.png">
    <title>Tafaqquh Fiddin</title>
    <meta name="description" content="Website resmi Lembaga Pengajian Diniah Tafaqquh Fiddin.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Georgia:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS CDN for rapid prototyping and development -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Slick Carousel for Hero Slider -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    <link rel="st"> </link>
    <style>
        .aspect-w-16 {
            position: relative;
            padding-bottom: 56.25%;
        }
        .aspect-h-9 {
            height: 0;
        }
        .aspect-w-16 iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        #news-scroll-container::-webkit-scrollbar {
            display: none;
        }
        #news-scroll-container {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body>

<header class="bg-white/95 backdrop-blur-sm shadow-md sticky top-0 z-50">
    <nav class="container mx-auto px-4 flex justify-between items-center h-20">
        <a href="<?php echo BASE_URL; ?>index.php" class="flex items-center gap-3 text-2xl font-bold text-[#1B5E20]">
            <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Logo Tafaqquh Fiddin" class="h-14 w-auto hover:scale-105 transition-transform">
            <span>MTF - DU</span>
        </a>
        
        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center">
            <ul class="flex items-center space-x-2">
                <li><a href="<?php echo BASE_URL; ?>index.php" class="block px-4 py-2 text-[#333333] font-semibold hover:text-[#1B5E20] transition-colors">Beranda</a></li>
                
                <!-- Profile Dropdown -->
                <li class="relative group">
                    <a href="#" class="flex items-center px-4 py-2 text-[#333333] font-semibold hover:text-[#1B5E20] transition-colors">
                        <span>Profil</span>
                        <i class="fas fa-chevron-down ml-2 text-xs transform group-hover:rotate-180 transition-transform"></i>
                    </a>
                    <ul class="absolute top-full left-0 bg-white shadow-lg rounded-b-md border-t-2 border-[#C09553] min-w-[220px] opacity-0 group-hover:opacity-100 transform -translate-y-4 group-hover:translate-y-0 transition-all duration-300 invisible group-hover:visible">
                        <li><a href="<?php echo BASE_URL; ?>pages/sejarah.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">Sejarah</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/visi_misi.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">Visi dan Misi</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/biografi.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">Biografi Pimpinan</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/sambutan.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">Sambutan</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/struktural.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">Struktural Anggota</a></li>
                    </ul>
                </li>

                <!-- Akademik Dropdown -->
                <li class="relative group">
                    <a href="#" class="flex items-center px-4 py-2 text-[#333333] font-semibold hover:text-[#1B5E20] transition-colors">
                        <span>Akademik</span>
                        <i class="fas fa-chevron-down ml-2 text-xs transform group-hover:rotate-180 transition-transform"></i>
                    </a>
                    <ul class="absolute top-full left-0 bg-white shadow-lg rounded-b-md border-t-2 border-[#C09553] min-w-[220px] opacity-0 group-hover:opacity-100 transform -translate-y-4 group-hover:translate-y-0 transition-all duration-300 invisible group-hover:visible">
                        <li><a href="<?php echo BASE_URL; ?>pages/ulya.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">Ulya</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/wustho.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">Wustho</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/ula.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">Ula</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/idatz.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">I'datz</a></li>
                    </ul>
                </li>

                <!-- Galeri Dropdown -->
                <li class="relative group">
                    <a href="#" class="flex items-center px-4 py-2 text-[#333333] font-semibold hover:text-[#1B5E20] transition-colors">
                        <span>Galeri</span>
                        <i class="fas fa-chevron-down ml-2 text-xs transform group-hover:rotate-180 transition-transform"></i>
                    </a>
                    <ul class="absolute top-full left-0 bg-white shadow-lg rounded-b-md border-t-2 border-[#C09553] min-w-[220px] opacity-0 group-hover:opacity-100 transform -translate-y-4 group-hover:translate-y-0 transition-all duration-300 invisible group-hover:visible">
                        <li><a href="<?php echo BASE_URL; ?>pages/galeri_foto.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">Foto</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/galeri_video.php" class="block px-5 py-3 text-[#333333] hover:bg-[#1B5E20] hover:text-white transition-colors">Video</a></li>
                    </ul>
                </li>

                <li><a href="<?php echo BASE_URL; ?>pages/bantuan.php" class="block px-4 py-2 text-[#333333] font-semibold hover:text-[#1B5E20] transition-colors">Bantuan</a></li>
                <li><a href="<?php echo BASE_URL; ?>pages/pengumuman.php" class="block px-4 py-2 text-[#333333] font-semibold hover:text-[#1B5E20] transition-colors">Pengumuman</a></li>
            </ul>
        </div>
        
        <!-- Hamburger Button -->
        <button class="md:hidden text-2xl text-[#1B5E20]" id="hamburgerMenu" aria-label="Toggle Menu">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <!-- Mobile Menu -->
    <div class="hidden md:hidden absolute top-full left-0 w-full bg-white shadow-lg" id="navbarMenu">
        <ul class="flex flex-col">
            <li><a href="<?php echo BASE_URL; ?>index.php" class="block px-6 py-4 text-[#333333] font-semibold hover:bg-gray-100">Home</a></li>
            
            <!-- Mobile Dropdowns can be handled with a little JS to toggle a 'hidden' class on the sub-menu -->
            <li>
                <a href="#" class="flex justify-between items-center px-6 py-4 text-[#333333] font-semibold hover:bg-gray-100" onclick="this.nextElementSibling.classList.toggle('hidden')">
                    <span>Profile</span>
                    <i class="fas fa-chevron-down ml-2 text-xs"></i>
                </a>
                <ul class="hidden bg-gray-50 pl-8">
                    <li><a href="<?php echo BASE_URL; ?>pages/sejarah.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">Sejarah</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/visi_misi.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">Visi dan Misi</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/biografi.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">Biografi Pimpinan</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/sambutan.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">Sambutan</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/struktural.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">Struktural Anggota</a></li>
                </ul>
            </li>
            <li>
                <a href="#" class="flex justify-between items-center px-6 py-4 text-[#333333] font-semibold hover:bg-gray-100" onclick="this.nextElementSibling.classList.toggle('hidden')">
                    <span>Akademik</span>
                    <i class="fas fa-chevron-down ml-2 text-xs"></i>
                </a>
                <ul class="hidden bg-gray-50 pl-8">
                    <li><a href="<?php echo BASE_URL; ?>pages/ulya.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">Ulya</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/wustho.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">Wustho</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/ula.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">Ula</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/idatz.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">I'datz</a></li>
                </ul>
            </li>
            <li>
                <a href="#" class="flex justify-between items-center px-6 py-4 text-[#333333] font-semibold hover:bg-gray-100" onclick="this.nextElementSibling.classList.toggle('hidden')">
                    <span>Galeri</span>
                    <i class="fas fa-chevron-down ml-2 text-xs"></i>
                </a>
                <ul class="hidden bg-gray-50 pl-8">
                    <li><a href="<?php echo BASE_URL; ?>pages/galeri_foto.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">Foto</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/galeri_video.php" class="block py-3 text-sm text-gray-600 hover:bg-gray-200">Video</a></li>
                </ul>
            </li>

            <li><a href="<?php echo BASE_URL; ?>pages/bantuan.php" class="block px-6 py-4 text-[#333333] font-semibold hover:bg-gray-100">Bantuan</a></li>
            <li><a href="<?php echo BASE_URL; ?>pages/pengumuman.php" class="block px-6 py-4 text-[#333333] font-semibold hover:bg-gray-100">Pengumuman</a></li>
        </ul>
    </div>
</header>

<main class="main-content">