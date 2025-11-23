<?php
$page_title = "Edit Pengumuman";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$id = $_GET['id'] ?? 0;
$isi_pengumuman = "";
$error_msg = "";

// Ambil data pengumuman yang akan diedit
if ($id > 0) {
    $sql = "SELECT isi_pengumuman FROM pengumuman WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($isi_pengumuman);
        $stmt->fetch();
        $stmt->close();
    } else {
        $error_msg = "Pengumuman tidak ditemukan.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isi_pengumuman = trim($_POST['isi_pengumuman']);

    if (empty($isi_pengumuman)) {
        $error_msg = "Isi pengumuman tidak boleh kosong.";
    } else {
        $sql = "UPDATE pengumuman SET isi_pengumuman = ? WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("si", $isi_pengumuman, $id);
            if ($stmt->execute()) {
                header("location: manage_pengumuman.php?status=success_edit");
                exit();
            } else { $error_msg = "Gagal menyimpan perubahan ke database."; }
            $stmt->close();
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
    <h2 class="text-xl font-bold text-gray-800 mb-6">Edit Pengumuman</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $id; ?>" method="post" class="space-y-6">
        <div>
            <label for="isi_pengumuman" class="block text-sm font-medium text-gray-700">Isi Pengumuman</label>
            <textarea name="isi_pengumuman" id="isi_pengumuman" rows="3" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]" required><?php echo htmlspecialchars($isi_pengumuman); ?></textarea>
        </div>
        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-[#1B5E20] hover:bg-[#103d13]">Simpan Perubahan</button>
            <a href="manage_pengumuman.php" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>