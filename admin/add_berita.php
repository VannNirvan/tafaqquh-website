<?php
$page_title = "Tambah Berita";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$judul = $konten = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim($_POST['judul']);
    $konten = trim($_POST['konten']);
    $author_id = $_SESSION['id'];

    if (empty($judul) || empty($konten)) {
        $error_msg = "Judul dan Konten tidak boleh kosong.";
    } elseif (empty($_FILES["gambar"]["name"])) {
        $error_msg = "Gambar thumbnail wajib diunggah.";
    } else {
        $target_dir = "../assets/uploads/";
        $original_filename = basename($_FILES["gambar"]["name"]);
        $imageFileType = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));
        $new_filename = uniqid('berita_', true) . '.' . $imageFileType;
        $target_file = $target_dir . $new_filename;
        $uploadOk = 1;

        $check = getimagesize($_FILES["gambar"]["tmp_name"]);
        if($check === false) { $error_msg = "File yang diunggah bukan gambar."; $uploadOk = 0; }

        $allowed_types = ["jpg", "png", "jpeg", "gif"];
        if(!in_array($imageFileType, $allowed_types)) { $error_msg = "Maaf, hanya file JPG, JPEG, PNG & GIF yang diizinkan."; $uploadOk = 0; }

        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                $sql = "INSERT INTO berita (judul, konten, gambar_thumbnail, author_id) VALUES (?, ?, ?, ?)";
                if ($stmt = $conn->prepare($sql)) {
                    $stmt->bind_param("sssi", $judul, $konten, $new_filename, $author_id);
                    if ($stmt->execute()) {
                        header("location: manage_berita.php?status=success");
                        exit();
                    } else { $error_msg = "Gagal menyimpan data ke database."; }
                    $stmt->close();
                }
            } else { $error_msg = "Maaf, terjadi error saat mengunggah file."; }
        }
    }
    $conn->close();
}
?>

<?php if(!empty($error_msg)): ?>
    <div class="error-message"><?php echo $error_msg; ?></div>
<?php endif; ?>

<div class="form-card">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="judul">Judul Berita</label>
            <input type="text" name="judul" id="judul" class="form-control" value="<?php echo htmlspecialchars($judul); ?>" required>
        </div>
        <div class="form-group">
            <label for="konten">Konten Berita</label>
            <textarea name="konten" id="konten" class="form-control" rows="20"><?php echo htmlspecialchars($konten); ?></textarea>
        </div>
        <div class="form-group">
            <label>Gambar Thumbnail</label>
            <div class="file-input-wrapper">
                <input type="file" name="gambar" id="gambar" class="form-control-file" required onchange="document.getElementById('file-name-berita').innerHTML = this.files[0].name">
                <span><i class="fas fa-cloud-upload-alt"></i> Klik atau jatuhkan file di sini</span>
            </div>
            <p id="file-name-berita" style="margin-top: 10px; color: var(--text-muted);"></p>
            <small>Tipe file yang diizinkan: JPG, JPEG, PNG, GIF.</small>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-submit">Simpan Berita</button>
            <a href="manage_berita.php" class="btn" style="margin-left: 10px; background-color: var(--text-muted); color: white;">Batal</a>
        </div>
    </form>
</div>



<?php require_once 'footer_admin.php'; ?>