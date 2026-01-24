<?php
// Sertakan file otentikasi utama. Ini akan menangani pengecekan sesi.
require_once 'auth.php';

// Sertakan file konfigurasi untuk mendefinisikan konstanta seperti BASE_URL
require_once '../includes/config.php';

// Mendapatkan nama file saat ini untuk menandai menu aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel'; ?> - Tafaqquh Fiddin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="h-full">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#1B5E20] text-white flex flex-col flex-shrink-0">
            <div class="bg-[#103d13] p-4 text-xl font-bold text-center">
                <a href="dashboard.php">Tafaqquh Fiddin</a>
            </div>
            <nav class="flex-grow p-2">
                <ul class="space-y-1">
                    <?php 
                        $nav_items = [
                            'dashboard.php' => ['icon' => 'fa-tachometer-alt', 'label' => 'Dashboard', 'pages' => ['dashboard.php']],
                            'manage_berita.php' => ['icon' => 'fa-newspaper', 'label' => 'Berita', 'pages' => ['manage_berita.php', 'add_berita.php', 'edit_berita.php']],
                            'manage_galeri_foto.php' => ['icon' => 'fa-images', 'label' => 'Galeri Foto', 'pages' => ['manage_galeri_foto.php']],
                            'manage_galeri_video.php' => ['icon' => 'fa-video', 'label' => 'Galeri Video', 'pages' => ['manage_galeri_video.php']],
                            'manage_pengumuman.php' => ['icon' => 'fa-bullhorn', 'label' => 'Pengumuman', 'pages' => ['manage_pengumuman.php', 'edit_pengumuman.php']],
                            'manage_konten.php' => ['icon' => 'fa-file-alt', 'label' => 'Konten Halaman', 'pages' => ['manage_konten.php']],
                        ];
                        $admin_items = [
                            'manage_users.php' => ['icon' => 'fa-users-cog', 'label' => 'Manajemen User', 'pages' => ['manage_users.php', 'add_user.php', 'edit_user.php']]
                        ];
                    ?>

                    <?php foreach ($nav_items as $url => $item): ?>
                        <?php $isActive = in_array($current_page, $item['pages']); ?>
                        <li>
                            <a href="<?php echo $url; ?>" class="flex items-center px-4 py-2.5 rounded-md transition-colors <?php echo $isActive ? 'bg-white text-[#1B5E20] font-semibold' : 'hover:bg-[#103d13]'; ?>">
                                <i class="fas <?php echo $item['icon']; ?> w-6 mr-2 text-center"></i>
                                <span><?php echo $item['label']; ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>

                    <?php if ($CURRENT_USER['role'] === 'MASTER' || $CURRENT_USER['role'] === 'developer'): ?>
                        <?php foreach ($admin_items as $url => $item): ?>
                            <?php $isActive = in_array($current_page, $item['pages']); ?>
                            <li>
                                <a href="<?php echo $url; ?>" class="flex items-center px-4 py-2.5 rounded-md transition-colors <?php echo $isActive ? 'bg-white text-[#1B5E20] font-semibold' : 'hover:bg-[#103d13]'; ?>">
                                    <i class="fas <?php echo $item['icon']; ?> w-6 mr-2 text-center"></i>
                                    <span><?php echo $item['label']; ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </nav>
            <div class="p-2 border-t border-green-700">
                 <a href="logout.php" class="flex items-center px-4 py-2.5 rounded-md hover:bg-[#103d13] transition-colors">
                    <i class="fas fa-sign-out-alt w-6 mr-2 text-center"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800"><?php echo $page_title ?? 'Dashboard'; ?></h1>
                <span class="text-gray-600">Selamat datang, <strong class="font-semibold text-gray-800"><?php echo htmlspecialchars($CURRENT_USER['nama_lengkap']); ?></strong> (<?php echo htmlspecialchars($CURRENT_USER['role']); ?>)</span>
            </header>
            
            <div class="p-6 overflow-y-auto">
