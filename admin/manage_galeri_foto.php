<?php
$page_title = "Manajemen Galeri Foto";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$error_msg = $success_msg = "";

// Proses form jika di-submit (CREATE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_foto'])) {
    $judul_foto = trim($_POST['judul_foto']);

    if (empty($judul_foto) || empty($_FILES["gambar"]["name"])) {
        $error_msg = "Judul Foto dan File Gambar tidak boleh kosong.";
    } else {
        $target_dir = "../assets/uploads/";
        $original_filename = basename($_FILES["gambar"]["name"]);
        $imageFileType = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));
        $new_filename = uniqid('galeri_', true) . '.' . $imageFileType;
        $target_file = $target_dir . $new_filename;
        $uploadOk = 1;

        $check = getimagesize($_FILES["gambar"]["tmp_name"]);
        if($check === false) { $error_msg = "File bukan gambar."; $uploadOk = 0; }
        $allowed_types = ["jpg", "png", "jpeg", "gif"];
        if(!in_array($imageFileType, $allowed_types)) { $error_msg = "Hanya file JPG, JPEG, PNG & GIF yang diizinkan."; $uploadOk = 0; }

        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                $sql = "INSERT INTO galeri_foto (judul_foto, path_file) VALUES (?, ?)";
                if ($stmt = $conn->prepare($sql)) {
                    $stmt->bind_param("ss", $judul_foto, $new_filename);
                    if ($stmt->execute()) {
                        $success_msg = "Foto berhasil diunggah.";
                    } else { $error_msg = "Gagal menyimpan data ke database."; }
                    $stmt->close();
                }
            } else { $error_msg = "Maaf, terjadi error saat mengunggah file."; }
        }
    }
}

// Ambil semua foto dari database
$result = $conn->query("SELECT id, judul_foto, path_file, tanggal_upload FROM galeri_foto ORDER BY tanggal_upload DESC");

?>

<?php if(!empty($error_msg)) echo '<div class="error-message">'.$error_msg.'</div>'; ?>
<?php if(!empty($success_msg)) echo '<div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: var(--radius); margin-bottom: 1.5rem;">'.$success_msg.'</div>'; ?>

<div class="form-card">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="judul_foto">Judul Foto</label>
            <input type="text" name="judul_foto" id="judul_foto" class="form-control" required>
        </div>
        <div class="form-group">
            <label>File Gambar</label>
            <div class="file-input-wrapper">
                <input type="file" name="gambar" id="gambar" class="form-control-file" required onchange="document.getElementById('file-name').innerHTML = this.files[0].name">
                <span><i class="fas fa-cloud-upload-alt"></i> Klik atau jatuhkan file di sini</span>
            </div>
            <p id="file-name" style="margin-top: 10px; color: var(--text-muted);"></p>
        </div>
        <div class="form-group">
            <button type="submit" name="submit_foto" class="btn btn-submit">Unggah Foto</button>
        </div>
    </form>
</div>

<div class="form-card" style="margin-top: 2rem;">
    <h3 style="margin-bottom: 1.5rem; font-weight: 600;">Daftar Foto di Galeri</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Judul</th>
                <th>Tanggal Upload</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><img src="../assets/uploads/<?php echo htmlspecialchars($row['path_file']); ?>" alt="<?php echo htmlspecialchars($row['judul_foto']); ?>" class="thumbnail"></td>
                        <td><?php echo htmlspecialchars($row['judul_foto']); ?></td>
                        <td><?php echo date('d M Y', strtotime($row['tanggal_upload'])); ?></td>
                        <td class="action-buttons">
                            <a href="delete_galeri_foto.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus foto ini?');"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Belum ada foto di galeri.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>