<?php
$page_title = "Arsip Berita";
// Sertakan file header (yang sudah menyertakan config.php dan db_connection.php)
include_once __DIR__ . '/../includes/header.php';
// db_connection.php sudah di-include oleh header.php

?>

<div class="container page-content">
    <h1 class="page-title"><?php echo htmlspecialchars($page_title); ?></h1>
    <div class="news-archive-wrapper">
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
                <div class="news-item">
                    <div class="news-image">
                        <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>" onerror="this.onerror=null;this.src='<?php echo BASE_URL; ?>assets/images/default_berita.jpg';">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title"><?php echo htmlspecialchars($row['judul']); ?></h3>
                        <div class="news-meta">
                            <span>Oleh: <?php echo htmlspecialchars($row['author'] ?? 'Admin'); ?></span> | 
                            <span><?php echo date('d F Y', strtotime($row['tanggal_post'])); ?></span>
                        </div>
                        <p class="news-preview"><?php echo htmlspecialchars($preview_konten); ?></p>
                        <a href="<?php echo BASE_URL; ?>pages/detail_berita.php?id=<?php echo $row['id']; ?>" class="btn-read-more">Baca Selengkapnya</a>
                    </div>
                </div>
        <?php
            endwhile;
        else:
            // Tampilkan pesan jika tidak ada berita
            echo '<p>Belum ada berita yang dipublikasikan.</p>';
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
