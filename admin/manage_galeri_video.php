<?php
$page_title = "Manajemen Galeri Video";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$error_msg = $success_msg = "";

// Fungsi untuk mengubah URL YouTube menjadi URL embed
function getYouTubeEmbedUrl($url) {
    if (preg_match('/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_\-]+)/i', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }
    return $url; // Kembalikan URL asli jika tidak cocok, mungkin sudah embed URL
}

// Proses form jika di-submit (CREATE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_video'])) {
    $judul_video = trim($_POST['judul_video']);
    $url_input = trim($_POST['url_embed_video']);

    if (empty($judul_video) || empty($url_input)) {
        $error_msg = "Judul Video dan URL tidak boleh kosong.";
    } else {
        $embed_url = getYouTubeEmbedUrl($url_input);

        $sql = "INSERT INTO galeri_video (judul_video, url_embed_video) VALUES (?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ss", $judul_video, $embed_url);
            if ($stmt->execute()) {
                $success_msg = "Video berhasil ditambahkan.";
            } else { $error_msg = "Gagal menyimpan data ke database."; }
            $stmt->close();
        }
    }
}

// Ambil semua video dari database
$result = $conn->query("SELECT id, judul_video, url_embed_video, tanggal_upload FROM galeri_video ORDER BY tanggal_upload DESC");

?>

<?php if(!empty($error_msg)) echo '<div class="error-message">'.$error_msg.'</div>'; ?>
<?php if(!empty($success_msg)) echo '<div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem;">'.$success_msg.'</div>'; ?>

<div class="form-card">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group">
            <label for="judul_video">Judul Video</label>
            <input type="text" name="judul_video" id="judul_video" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="url_embed_video">URL Video YouTube</label>
            <input type="text" name="url_embed_video" id="url_embed_video" class="form-control" placeholder="Contoh: https://www.youtube.com/watch?v=xxxxxxxxxxx" required>
        </div>
        <div class="form-group">
            <button type="submit" name="submit_video" class="btn btn-submit">Simpan Video</button>
        </div>
    </form>
</div>

<div class="form-card" style="margin-top: 2rem;">
    <h3 style="margin-bottom: 1.5rem; font-weight: 600;">Daftar Video di Galeri</h3>
    <table class="table">
        <thead>
            <tr>
                <th style="width: 20%;">Preview Video</th>
                <th>Judul</th>
                <th>Tanggal Upload</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div style="width:150px; height:84px; background:#000; border-radius:var(--radius); overflow:hidden;">
                                <iframe src="<?php echo htmlspecialchars($row['url_embed_video']); ?>" frameborder="0" allowfullscreen style="width:100%; height:100%;"></iframe>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($row['judul_video']); ?></td>
                        <td><?php echo date('d M Y', strtotime($row['tanggal_upload'])); ?></td>
                        <td class="action-buttons">
                            <a href="delete_galeri_video.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus video ini?');"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada video di galeri.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>