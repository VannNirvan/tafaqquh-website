<?php
// Set judul halaman default terlebih dahulu
$page_title = "Detail Berita";

// Sertakan header HTML
include_once __DIR__ . '/../includes/header.php';

// Sertakan koneksi database SETELAH header
// db_connection.php is now included via header.php

$berita = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $berita_id = (int)$_GET['id'];

    $sql = "SELECT b.id, b.judul, b.konten, b.gambar_thumbnail, b.tanggal_post, u.nama_lengkap as author 
            FROM berita b
            LEFT JOIN users u ON b.author_id = u.id
            WHERE b.id = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $berita_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $berita = $result->fetch_assoc();
            // Kita tidak bisa mengubah judul halaman di sini karena header sudah dicetak,
            // tapi ini tidak masalah untuk fungsionalitas.
        } 
        $stmt->close();
    }
}
?>

<div class="container" style="margin-top: 2rem; margin-bottom: 2rem;">
    <div class="page-content">
        <?php if ($berita): ?>
        <article>
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--dark-gray);">
                <?php echo htmlspecialchars($berita['judul']); ?></h1>
            <div style="color: var(--text-muted); margin-bottom: 1.5rem; font-family: var(--font-heading);">
                <span>Oleh: <strong><?php echo htmlspecialchars($berita['author'] ?? 'Admin'); ?></strong></span> |
                <span><?php echo date('d F Y', strtotime($berita['tanggal_post'])); ?></span>
            </div>

            <?php 
                    $image_path = !empty($berita['gambar_thumbnail']) 
                                  ? BASE_URL . 'assets/uploads/' . htmlspecialchars($berita['gambar_thumbnail']) 
                                  : '';
                ?>
            <?php if($image_path): ?>
            <div>
                <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>"
                    style="max-width: 750px; width: 100%; height: auto; display: block; margin: 2rem auto; border-radius: var(--radius-md); box-shadow: var(--shadow-strong);">
            </div>
            <?php endif; ?>

            <div class="article-content" style="font-size: 1.1rem; line-height: 1.8;">
                <?php echo $berita['konten']; ?>
            </div>
        </article>
        <a href="<?php echo BASE_URL; ?>index.php" class="btn-primary" style="margin-top: 3rem;">&larr; Kembali ke
            Halaman Utama</a>
        <?php else: ?>
        <div style="text-align: center;">
            <h1>Berita Tidak Ditemukan</h1>
            <p style="margin-top: 1rem;">Maaf, berita yang Anda cari tidak dapat ditemukan.</p>
            <a href="<?php echo BASE_URL; ?>index.php" class="btn-primary" style="margin-top: 2rem;">Kembali ke Halaman
                Utama</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$conn->close();
include_once __DIR__ . '/../includes/footer.php'; 
?>