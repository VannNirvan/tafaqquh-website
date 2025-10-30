<?php
$page_title = "Manajemen Pengumuman";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$error_msg = $success_msg = "";

// Proses form jika di-submit (CREATE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_pengumuman'])) {
    $isi_pengumuman = trim($_POST['isi_pengumuman']);

    if (empty($isi_pengumuman)) {
        $error_msg = "Isi pengumuman tidak boleh kosong.";
    } else {
        $sql = "INSERT INTO pengumuman (isi_pengumuman, status) VALUES (?, 'nonaktif')";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $isi_pengumuman);
            if ($stmt->execute()) {
                $success_msg = "Pengumuman berhasil ditambahkan.";
            } else { $error_msg = "Gagal menyimpan data."; }
            $stmt->close();
        }
    }
}

// Ambil semua pengumuman
$result = $conn->query("SELECT id, isi_pengumuman, status FROM pengumuman ORDER BY id DESC");

?>

<?php if(!empty($error_msg)) echo '<div class="error-message">'.$error_msg.'</div>'; ?>
<?php if(!empty($success_msg)) echo '<div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem;">'.$success_msg.'</div>'; ?>

<div class="form-card">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group">
            <label for="isi_pengumuman">Isi Pengumuman</label>
            <textarea name="isi_pengumuman" id="isi_pengumuman" rows="3" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <button type="submit" name="submit_pengumuman" class="btn btn-submit">Simpan Pengumuman</button>
        </div>
    </form>
</div>

<div class="form-card" style="margin-top: 2rem;">
    <h3 style="margin-bottom: 1.5rem; font-weight: 600;">Daftar Pengumuman</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Isi Pengumuman</th>
                <th style="width: 120px;">Status</th>
                <th style="width: 280px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['isi_pengumuman']); ?></td>
                        <td>
                            <span class="btn <?php echo ($row['status'] == 'aktif') ? 'btn-success' : 'btn-secondary'; ?>" style="pointer-events: none; font-size: .8rem; padding: .3rem .6rem;">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td class="action-buttons">
                            <?php if ($row['status'] == 'nonaktif'): ?>
                                <a href="toggle_status_pengumuman.php?id=<?php echo $row['id']; ?>" class="btn btn-success" style="background-color: #28a745;"><i class="fas fa-check"></i> Aktifkan</a>
                            <?php else: ?>
                                <a href="toggle_status_pengumuman.php?id=<?php echo $row['id']; ?>" class="btn btn-warning" style="background-color: #ffc107; color: #333;"><i class="fas fa-times"></i> Nonaktifkan</a>
                            <?php endif; ?>
                            <a href="edit_pengumuman.php?id=<?php echo $row['id']; ?>" class="btn btn-edit"><i class="fas fa-pencil-alt"></i> Edit</a>
                            <a href="delete_pengumuman.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus pengumuman ini?');"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align: center;">Belum ada pengumuman.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>