<?php
$page_title = "Edit Berita";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$berita_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($berita_id <= 0) {
    header("location: manage_berita.php");
    exit;
}

$judul = $konten = $current_gambar = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim($_POST['judul']);
    $konten = trim($_POST['konten']);
    $current_gambar = trim($_POST['current_gambar']);

    if (empty($judul) || empty($konten)) {
        $error_msg = "Judul dan Konten tidak boleh kosong.";
    } else {
        $new_gambar = $current_gambar;
        if (!empty($_FILES["gambar"]["name"])) {
            $target_dir = "../assets/uploads/";
            $original_filename = basename($_FILES["gambar"]["name"]);
            $imageFileType = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));
            $new_filename = uniqid('berita_', true) . '.' . $imageFileType;
            $target_file = $target_dir . $new_filename;
            $uploadOk = 1;

            $check = getimagesize($_FILES["gambar"]["tmp_name"]);
            if($check === false) { $error_msg = "File bukan gambar."; $uploadOk = 0; }
            $allowed_types = ["jpg", "png", "jpeg", "gif"];
            if(!in_array($imageFileType, $allowed_types)) { $error_msg = "Hanya file JPG, JPEG, PNG & GIF yang diizinkan."; $uploadOk = 0; }

            if ($uploadOk == 1) {
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    if (!empty($current_gambar) && file_exists($target_dir . $current_gambar)) {
                        unlink($target_dir . $current_gambar);
                    }
                    $new_gambar = $new_filename;
                } else {
                    $error_msg = "Gagal mengunggah gambar baru.";
                    $uploadOk = 0;
                }
            }
        }

        if (empty($error_msg)) {
            $sql = "UPDATE berita SET judul = ?, konten = ?, gambar_thumbnail = ? WHERE id = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("sssi", $judul, $konten, $new_gambar, $berita_id);
                if ($stmt->execute()) {
                    header("location: manage_berita.php?status=success");
                    exit();
                } else { $error_msg = "Gagal memperbarui data."; }
                $stmt->close();
            }
        }
    }
} else {
    $sql = "SELECT judul, konten, gambar_thumbnail FROM berita WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $berita_id);
        if ($stmt->execute()) {
            $stmt->store_result();
            if ($stmt->num_rows == 1) {
                $stmt->bind_result($judul, $konten, $current_gambar);
                $stmt->fetch();
            } else {
                header("location: manage_berita.php?status=error&message=Berita tidak ditemukan");
                exit;
            }
        } else { die("Error executing query."); }
        $stmt->close();
    }
}
$conn->close();
?>

<?php if(!empty($error_msg)) echo '<div class="error-message">'.$error_msg.'</div>'; ?>

<div class="form-card">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $berita_id; ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="current_gambar" value="<?php echo htmlspecialchars($current_gambar); ?>">
        <div class="form-group">
            <label for="judul">Judul Berita</label>
            <input type="text" name="judul" id="judul" class="form-control" value="<?php echo htmlspecialchars($judul); ?>" required>
        </div>
        <div class="form-group">
            <label for="konten">Konten Berita</label>
            <textarea name="konten" id="konten" class="form-control" rows="20"><?php echo htmlspecialchars($konten); ?></textarea>
        </div>
        <div class="form-group">
            <label>Gambar Thumbnail Saat Ini</label>
            <div>
                <?php if(!empty($current_gambar) && file_exists("../assets/uploads/" . $current_gambar)): ?>
                    <img src="../assets/uploads/<?php echo htmlspecialchars($current_gambar); ?>" alt="Thumbnail" style="max-width: 200px; height: auto; border-radius: var(--radius);">
                <?php else: ?>
                    <p style="color: var(--text-muted);">Tidak ada gambar.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group">
            <label>Ganti Gambar Thumbnail (Opsional)</label>
            <div class="file-input-wrapper">
                <input type="file" name="gambar" id="gambar" class="form-control-file" onchange="document.getElementById('file-name-edit-berita').innerHTML = this.files[0].name">
                <span><i class="fas fa-cloud-upload-alt"></i> Klik atau jatuhkan file baru di sini</span>
            </div>
            <p id="file-name-edit-berita" style="margin-top: 10px; color: var(--text-muted);"></p>
            <small>Biarkan kosong jika tidak ingin mengganti gambar.</small>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-submit">Update Berita</button>
            <a href="manage_berita.php" class="btn" style="margin-left: 10px; background-color: var(--text-muted); color: white;">Batal</a>
        </div>
    </form>
</div>



<?php require_once 'footer_admin.php'; ?>