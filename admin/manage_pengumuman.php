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

<!-- Add Announcement Form -->
<div class="bg-white p-8 rounded-lg shadow-md mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Tambah Pengumuman Baru</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="space-y-6">
        <div>
            <label for="isi_pengumuman" class="block text-sm font-medium text-gray-700">Isi Pengumuman</label>
            <textarea name="isi_pengumuman" id="isi_pengumuman" rows="3" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]" required></textarea>
        </div>
        <div>
            <button type="submit" name="submit_pengumuman" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-[#1B5E20] hover:bg-[#103d13]">Simpan Pengumuman</button>
        </div>
    </form>
</div>

<!-- Announcement List -->
<div class="bg-white rounded-lg shadow-md overflow-x-auto">
    <h3 class="text-xl font-bold text-gray-800 p-6">Daftar Pengumuman</h3>
    <table class="w-full min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Isi Pengumuman</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-800"><?php echo nl2br(htmlspecialchars($row['isi_pengumuman'])); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($row['status'] == 'aktif'): ?>
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Aktif</span>
                            <?php else: ?>
                                <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <?php if ($row['status'] == 'nonaktif'): ?>
                                    <a href="toggle_status_pengumuman.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-green-600 hover:bg-green-700">Aktifkan</a>
                                <?php else: ?>
                                    <a href="toggle_status_pengumuman.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded-md text-gray-800 bg-yellow-400 hover:bg-yellow-500">Nonaktifkan</a>
                                <?php endif; ?>
                                <a href="edit_pengumuman.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded-md text-gray-800 bg-yellow-400 hover:bg-yellow-500">Edit</a>
                                <a href="delete_pengumuman.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700" onclick="return confirm('Yakin ingin menghapus pengumuman ini?');">Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center py-12 text-gray-500">Belum ada pengumuman.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>