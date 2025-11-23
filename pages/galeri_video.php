<?php
$page_title = "Galeri Video";
// Header sudah menyertakan db_connection.php
include_once __DIR__ . '/../includes/header.php';
?>

<div class="bg-[#F7F5F2] py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-[#1B5E20]"><?php echo htmlspecialchars($page_title); ?></h1>
            <p class="mt-4 text-lg text-gray-600 max-w-3xl mx-auto">Kumpulan video dokumentasi, ceramah, dan profil Lembaga Pengajian Diniah Tafaqquh Fiddin.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $sql = "SELECT id, judul_video, url_embed_video, tanggal_upload FROM galeri_video ORDER BY tanggal_upload DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0):
                while($video = $result->fetch_assoc()):
            ?>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
                        <div class="aspect-w-16 aspect-h-9">
                            <iframe src="<?php echo htmlspecialchars($video['url_embed_video']); ?>" 
                                    title="<?php echo htmlspecialchars($video['judul_video']); ?>" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen
                                    class="w-full h-full">
                            </iframe>
                        </div>
                        <div class="p-4 flex-grow">
                            <h3 class="text-md font-semibold text-[#333333]"><?php echo htmlspecialchars($video['judul_video']); ?></h3>
                        </div>
                    </div>
            <?php
                endwhile;
            else:
                echo '<p class="col-span-full text-center text-gray-500 py-12">Belum ada video di galeri.</p>';
            endif;
            $conn->close();
            ?>
        </div>
    </div>
</div>

<?php 
include_once __DIR__ . '/../includes/footer.php'; 
?>