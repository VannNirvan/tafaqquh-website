<?php
$page_title = "Manajemen Pengguna";
require_once 'header_admin.php';

// Hanya user dengan role MASTER yang bisa mengakses halaman ini
require_master_role();

require_once '../includes/db_connection.php';

// Ambil semua data pengguna dari database
$result = $conn->query("SELECT id, username, nama_lengkap, role FROM users ORDER BY role, username ASC");

?>

<?php if(isset($_GET['status']) && $_GET['status'] == 'success') echo '<div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem;">Aksi berhasil dilaksanakan.</div>'; ?>
<?php if(isset($_GET['status']) && $_GET['status'] == 'error') echo '<div class="error-message">'.htmlspecialchars($_GET['message']).'</div>'; ?>


<div style="margin-bottom: 1.5rem;">
    <a href="add_user.php" class="btn btn-add"><i class="fas fa-plus"></i> Tambah Pengguna Baru</a>
</div>

<div class="form-card">
    <table class="table">
        <thead>
            <tr>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td>
                            <span class="btn <?php echo ($row['role'] == 'MASTER') ? 'btn-edit' : 'btn-secondary'; ?>" style="pointer-events: none; font-size: .8rem; padding: .3rem .6rem;">
                                <?php echo htmlspecialchars($row['role']); ?>
                            </span>
                        </td>
                        <td class="action-buttons">
                            <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-edit"><i class="fas fa-pencil-alt"></i> Edit</a>
                            <?php // User tidak bisa menghapus dirinya sendiri
                            if ($_SESSION['id'] != $row['id']): ?>
                                <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus pengguna ini? Tindakan ini tidak bisa dibatalkan.');"><i class="fas fa-trash"></i> Hapus</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Tidak ada data pengguna.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>