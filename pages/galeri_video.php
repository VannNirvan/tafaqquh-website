<?php
$page_title = "Galeri Video";
// Header sudah menyertakan db_connection.php
include_once __DIR__ . '/../includes/header.php';
?>

<div class="container page-content">
    <h1 class="page-title"><?php echo htmlspecialchars($page_title); ?></h1>
    <p>Kumpulan video dokumentasi, ceramah, dan profil Lembaga Pengajian Diniah Tafaqquh Fiddin.</p>

    <div class="video-gallery-grid">
        <?php
        // Query untuk mengambil semua data video, diurutkan dari yang terbaru
        $sql = "SELECT id, judul_video, url_embed_video, tanggal_upload FROM galeri_video ORDER BY tanggal_upload DESC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0):
            while($video = $result->fetch_assoc()):
        ?>
                <div class="video-item">
                    <div class="video-embed-wrapper">
                        <iframe src="<?php echo htmlspecialchars($video['url_embed_video']); ?>" 
                                title="<?php echo htmlspecialchars($video['judul_video']); ?>" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                        </iframe>
                    </div>
                    <h3 class="video-title"><?php echo htmlspecialchars($video['judul_video']); ?></h3>
                </div>
        <?php
            endwhile;
        else:
            echo '<p>Belum ada video di galeri.</p>';
        endif;
        ?>
    </div>
</div>

<?php 
include_once __DIR__ . '/../includes/footer.php'; 
?>