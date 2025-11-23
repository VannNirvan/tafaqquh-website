<?php
$page_title = "Berita Tafaqquh";
// Sertakan file header (yang sudah menyertakan config.php dan db_connection.php)
include_once __DIR__ . '/../includes/header.php';
// db_connection.php sudah di-include oleh header.php

?>

<div class="container mx-auto my-8 md:my-12 px-4">
    <h1 class="text-center text-4xl font-bold text-green-800 mb-8 md:mb-12 relative">
        <?php echo htmlspecialchars($page_title); ?>
        <span class="absolute bottom-[-10px] left-1/2 -translate-x-1/2 w-20 h-1 bg-gradient-to-r from-green-600 to-green-800"></span>
    </h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php
        // Query untuk mengambil semua berita, diurutkan dari yang terbaru
        $sql = "SELECT b.id, b.judul, b.konten, b.gambar_thumbnail, b.tanggal_post, u.nama_lengkap as author 
                FROM berita b
                LEFT JOIN users u ON b.author_id = u.id
                ORDER BY b.tanggal_post DESC";
        
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0):
            // Loop melalui setiap baris hasil query
            while($row = $result->fetch_assoc()):
                // Potong konten untuk pratinjau, misalnya 150 karakter
                $preview_konten = substr(strip_tags($row['konten']), 0, 150) . '...';
                // Tentukan path gambar, asumsikan gambar ada di assets/uploads/
                // Sediakan gambar default jika nama file gambar kosong
                $image_path = !empty($row['gambar_thumbnail']) 
                              ? BASE_URL . 'assets/uploads/' . htmlspecialchars($row['gambar_thumbnail']) 
                              : BASE_URL . 'assets/images/default_berita.jpg';
        ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <div class="w-full h-48 overflow-hidden">
                        <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>" 
                             class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-500 ease-in-out" 
                             onerror="this.onerror=null;this.src='<?php echo BASE_URL; ?>assets/images/default_berita.jpg';" loading="lazy">
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="text-xl font-bold text-gray-800 mb-3">
                            <a href="<?php echo BASE_URL; ?>pages/detail_berita.php?id=<?php echo $row['id']; ?>" class="hover:text-green-700 transition-colors duration-300">
                                <?php echo htmlspecialchars($row['judul']); ?>
                            </a>
                        </h3>
                        <div class="text-sm text-gray-500 mb-4">
                            <span class="font-semibold">Oleh: <?php echo htmlspecialchars($row['author'] ?? 'Admin'); ?></span> | 
                            <span><?php echo date('d F Y', strtotime($row['tanggal_post'])); ?></span>
                        </div>
                        <p class="text-gray-700 text-base mb-4 flex-grow"><?php echo htmlspecialchars($preview_konten); ?></p>
                        <a href="<?php echo BASE_URL; ?>pages/detail_berita.php?id=<?php echo $row['id']; ?>" 
                           class="inline-block bg-green-700 text-white font-semibold px-5 py-2 rounded-md text-sm self-start hover:bg-yellow-600 hover:text-gray-800 transition-all duration-300">
                            Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
        <?php
            endwhile;
        else:
            // Tampilkan pesan jika tidak ada berita
            echo '<div class="col-span-full text-center py-12">\n                <p class="text-gray-600 text-lg">Belum ada berita yang dipublikasikan.</p>\n            </div>';
        endif;
        
        // Tutup koneksi
        if(isset($conn)) {
            $conn->close();
        }
        ?>
    </div>
</div>

<?php
// Sertakan file footer
include_once __DIR__ . '/../includes/footer.php'; 
?>
