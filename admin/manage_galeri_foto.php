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

<?php if(!empty($error_msg)): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
        <span class="block sm:inline"><?php echo $error_msg; ?></span>
    </div>
<?php endif; ?>
<?php if(!empty($success_msg)): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
        <span class="block sm:inline"><?php echo $success_msg; ?></span>
    </div>
<?php endif; ?>

<!-- Upload Form -->
<div class="bg-white p-8 rounded-lg shadow-md mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Unggah Foto Baru</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data" class="space-y-6">
        <div>
            <label for="judul_foto" class="block text-sm font-medium text-gray-700">Judul Foto</label>
            <input type="text" name="judul_foto" id="judul_foto" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">File Gambar</label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                <div class="space-y-1 text-center">
                    <i class="fas fa-cloud-upload-alt mx-auto h-12 w-12 text-gray-400"></i>
                    <div class="flex text-sm text-gray-600">
                        <label for="gambar" class="relative cursor-pointer bg-white rounded-md font-medium text-[#1B5E20] hover:text-[#103d13] focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-[#1B5E20]">
                            <span>Unggah sebuah file</span>
                            <input type="file" name="gambar" id="gambar" class="sr-only" required onchange="document.getElementById('file-name').innerHTML = this.files[0].name">
                        </label>
                        <p class="pl-1">atau jatuhkan di sini</p>
                    </div>
                    <p id="file-name" class="text-sm text-gray-800 font-semibold"></p>
                </div>
            </div>
        </div>
        <div>
            <button type="submit" name="submit_foto" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-[#1B5E20] hover:bg-[#103d13]">Unggah Foto</button>
        </div>
    </form>
</div>

<!-- Photo List -->
<div class="bg-white rounded-lg shadow-md overflow-x-auto">
    <h3 class="text-xl font-bold text-gray-800 p-6">Daftar Foto di Galeri</h3>
    <table class="w-full min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Upload</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4"><img src="../assets/uploads/<?php echo htmlspecialchars($row['path_file']); ?>" alt="<?php echo htmlspecialchars($row['judul_foto']); ?>" class="w-24 h-16 object-cover rounded-md"></td>
                        <td class="px-6 py-4 text-sm text-gray-800"><?php echo htmlspecialchars($row['judul_foto']); ?></td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?php echo date('d M Y', strtotime($row['tanggal_upload'])); ?></td>
                        <td class="px-6 py-4">
                            <a href="delete_galeri_foto.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700" onclick="return confirm('Yakin ingin menghapus foto ini?');">
                                <i class="fas fa-trash mr-1"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center py-12 text-gray-500">Belum ada foto di galeri.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>