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

<div class="container mx-auto my-8 md:my-12">
    <div class="bg-white rounded-lg shadow-lg p-6 md:p-8 lg:p-12">
        <?php if ($berita): ?>
        <article class="prose lg:prose-xl max-w-none">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                <?php echo htmlspecialchars($berita['judul']); ?>
            </h1>
            <div class="text-gray-600 mb-6">
                <span class="font-semibold">Oleh: <?php echo htmlspecialchars($berita['author'] ?? 'Admin'); ?></span> |
                <span><?php echo date('d F Y', strtotime($berita['tanggal_post'])); ?></span>
            </div>

            <?php 
                $image_path = !empty($berita['gambar_thumbnail']) 
                              ? BASE_URL . 'assets/uploads/' . htmlspecialchars($berita['gambar_thumbnail']) 
                              : '';
            ?>
            <?php if($image_path): ?>
            <div class="my-8">
                <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>"
                    class="rounded-lg shadow-md mx-auto w-full md:w-2/3">
            </div>
            <?php endif; ?>

            <div class="article-content">
                <?php echo $berita['konten']; ?>
            </div>
        </article>
        <div class="mt-8 pt-8 border-t">
            <a href="<?php echo BASE_URL; ?>index.php" class="inline-block bg-green-700 text-white font-semibold px-6 py-3 rounded-md hover:bg-green-800 transition-colors">&larr; Kembali ke Halaman Utama</a>
        </div>
        <?php else: ?>
        <div class="text-center py-12">
            <h1 class="text-3xl font-bold text-gray-700">Berita Tidak Ditemukan</h1>
            <p class="mt-4 text-gray-500">Maaf, berita yang Anda cari tidak dapat ditemukan.</p>
            <div class="mt-8">
                <a href="<?php echo BASE_URL; ?>index.php" class="inline-block bg-green-700 text-white font-semibold px-6 py-3 rounded-md hover:bg-green-800 transition-colors">Kembali ke Halaman Utama</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$conn->close();
include_once __DIR__ . '/../includes/footer.php'; 
?>