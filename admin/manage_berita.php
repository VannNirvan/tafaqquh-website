<?php
$page_title = "Manajemen Berita";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

// Ambil semua berita dari database, diurutkan dari yang terbaru
$result = $conn->query("SELECT berita.id, berita.judul, berita.tanggal_post, berita.gambar_thumbnail, users.nama_lengkap as author FROM berita LEFT JOIN users ON berita.author_id = users.id ORDER BY berita.tanggal_post DESC");

?>

<a href="add_berita.php" class="btn btn-add"><i class="fas fa-plus"></i> Tambah Berita Baru</a>

<div class="form-card">
    <table class="table">
        <thead>
            <tr>
                <th>Thumbnail</th>
                <th>Judul Berita</th>
                <th>Author</th>
                <th>Tanggal Post</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): 
                    $image_path = '../assets/uploads/' . htmlspecialchars($row['gambar_thumbnail']);
                    if (!file_exists($image_path) || empty($row['gambar_thumbnail'])) {
                        $image_path = '../assets/images/default_berita.jpg';
                    }
                ?>
                    <tr>
                        <td><img src="<?php echo $image_path; ?>" alt="Thumbnail" class="thumbnail"></td>
                        <td><?php echo htmlspecialchars($row['judul']); ?></td>
                        <td><?php echo htmlspecialchars($row['author'] ?? 'N/A'); ?></td>
                        <td><?php echo date('d M Y, H:i', strtotime($row['tanggal_post'])); ?></td>
                        <td class="action-buttons">
                            <a href="edit_berita.php?id=<?php echo $row['id']; ?>" class="btn btn-edit"><i class="fas fa-pencil-alt"></i> Edit</a>
                            <a href="delete_berita.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?');"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada berita.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>