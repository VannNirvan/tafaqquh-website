<?php
$page_title = "Edit Berita";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$id = $_GET['id'] ?? 0;
$judul = $konten = $gambar_thumbnail_lama = "";
$error_msg = "";

// Ambil data berita yang akan diedit
if ($id > 0) {
    $sql = "SELECT judul, konten, gambar_thumbnail FROM berita WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($judul, $konten, $gambar_thumbnail_lama);
        $stmt->fetch();
        $stmt->close();
    } else {
        $error_msg = "Berita tidak ditemukan.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim($_POST['judul']);
    $konten = trim($_POST['konten']);
    $author_id = $_SESSION['id']; // Pastikan author_id diambil dari sesi

    if (empty($judul) || empty($konten)) {
        $error_msg = "Judul dan Konten tidak boleh kosong.";
    } else {
        $new_filename = $gambar_thumbnail_lama; // Default ke gambar lama

        // Proses upload gambar baru jika ada
        if (isset($_FILES["gambar"]) && $_FILES["gambar"]["name"]) {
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
                    // Hapus gambar lama jika ada dan berbeda dengan yang baru
                    if (!empty($gambar_thumbnail_lama) && file_exists($target_dir . $gambar_thumbnail_lama)) {
                        unlink($target_dir . $gambar_thumbnail_lama);
                    }
                } else { $error_msg = "Maaf, terjadi error saat mengunggah file baru."; }
            }
        }

        if (empty($error_msg)) {
            $sql = "UPDATE berita SET judul = ?, konten = ?, gambar_thumbnail = ? WHERE id = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("sssi", $judul, $konten, $new_filename, $id);
                if ($stmt->execute()) {
                    header("location: manage_berita.php?status=success_edit");
                    exit();
                } else { $error_msg = "Gagal menyimpan perubahan ke database."; }
                $stmt->close();
            }
        }
    }
    $conn->close();
}
?>

<?php if(!empty($error_msg)): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
        <span class="block sm:inline"><?php echo $error_msg; ?></span>
    </div>
<?php endif; ?>

<div class="bg-white p-8 rounded-lg shadow-md">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $id; ?>" method="post" enctype="multipart/form-data" class="space-y-6">
        <div>
            <label for="judul" class="block text-sm font-medium text-gray-700">Judul Berita</label>
            <input type="text" name="judul" id="judul" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20] focus:border-[#1B5E20]" value="<?php echo htmlspecialchars($judul); ?>" required>
        </div>
        
        <div>
            <label for="konten" class="block text-sm font-medium text-gray-700">Konten Berita</label>
            <textarea name="konten" id="konten" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20] focus:border-[#1B5E20]" rows="15"><?php echo htmlspecialchars($konten); ?></textarea>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Gambar Thumbnail</label>
            <?php if (!empty($gambar_thumbnail_lama)): ?>
                <div class="mt-2 mb-4">
                    <p class="text-sm text-gray-600">Gambar saat ini:</p>
                    <img src="../assets/uploads/<?php echo htmlspecialchars($gambar_thumbnail_lama); ?>" alt="Thumbnail Lama" class="w-32 h-auto rounded-md">
                </div>
            <?php endif; ?>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                <div class="space-y-1 text-center">
                    <i class="fas fa-cloud-upload-alt mx-auto h-12 w-12 text-gray-400"></i>
                    <div class="flex text-sm text-gray-600">
                        <label for="gambar" class="relative cursor-pointer bg-white rounded-md font-medium text-[#1B5E20] hover:text-[#103d13] focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-[#1B5E20]">
                            <span>Unggah gambar baru</span>
                            <input type="file" name="gambar" id="gambar" class="sr-only" onchange="document.getElementById('file-name-berita').innerHTML = this.files[0].name">
                        </label>
                        <p class="pl-1">atau jatuhkan di sini</p>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 10MB</p>
                    <p id="file-name-berita" class="text-sm text-gray-800 font-semibold"></p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-[#1B5E20] hover:bg-[#103d13] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1B5E20]">Simpan Perubahan</button>
            <a href="manage_berita.php" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>