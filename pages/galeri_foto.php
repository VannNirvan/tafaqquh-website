<?php
$page_title = "Galeri Foto";
include_once __DIR__ . '/../includes/header.php';
// db_connection.php is now included via header.php
?>

<div class="bg-[#F7F5F2] py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-[#1B5E20]"><?php echo htmlspecialchars($page_title); ?></h1>
            <p class="mt-4 text-lg text-gray-600 max-w-3xl mx-auto">Dokumentasi visual berbagai kegiatan dan momen berharga di Lembaga Pengajian Diniah Tafaqquh Fiddin.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php
            $sql = "SELECT id, judul_foto, path_file, tanggal_upload FROM galeri_foto ORDER BY tanggal_upload DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0):
                while($foto = $result->fetch_assoc()):
                    $image_path = BASE_URL . 'assets/uploads/' . htmlspecialchars($foto['path_file']);
            ?>
                    <a href="<?php echo $image_path; ?>" target="_blank" title="<?php echo htmlspecialchars($foto['judul_foto']); ?>" class="group relative block rounded-lg overflow-hidden shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#C09553]">
                        <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($foto['judul_foto']); ?>" loading="lazy" class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-500 ease-in-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <p class="text-white font-semibold transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300"><?php echo htmlspecialchars($foto['judul_foto']); ?></p>
                        </div>
                    </a>
            <?php
                endwhile;
            else:
                echo '<p class="col-span-full text-center text-gray-500 py-12">Belum ada foto di galeri.</p>';
            endif;
            $conn->close();
            ?>
        </div>
    </div>
</div>

<?php 
include_once __DIR__ . '/../includes/footer.php'; 
?>