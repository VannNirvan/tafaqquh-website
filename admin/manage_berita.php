<?php
$page_title = "Manajemen Berita";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

// Ambil semua berita dari database, diurutkan dari yang terbaru
$result = $conn->query("SELECT berita.id, berita.judul, berita.tanggal_post, berita.gambar_thumbnail, users.nama_lengkap as author FROM berita LEFT JOIN users ON berita.author_id = users.id ORDER BY berita.tanggal_post DESC");

?>

<div class="mb-6">
    <a href="add_berita.php" class="inline-flex items-center bg-[#1B5E20] hover:bg-[#103d13] text-white font-bold py-2 px-4 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i> Tambah Berita Baru
    </a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-x-auto">
    <table class="w-full min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thumbnail</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Berita</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Author</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Post</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): 
                    $image_path = '../assets/uploads/' . htmlspecialchars($row['gambar_thumbnail']);
                    if (!file_exists($image_path) || empty($row['gambar_thumbnail'])) {
                        $image_path = '../assets/images/default_berita.jpg';
                    }
                ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <img src="<?php echo $image_path; ?>" alt="Thumbnail" class="w-24 h-16 object-cover rounded-md">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['judul']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo htmlspecialchars($row['author'] ?? 'N/A'); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo date('d M Y, H:i', strtotime($row['tanggal_post'])); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="edit_berita.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-gray-800 bg-yellow-400 hover:bg-yellow-500 transition-colors">
                                    <i class="fas fa-pencil-alt mr-1"></i> Edit
                                </a>
                                <a href="delete_berita.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 transition-colors" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?');">
                                    <i class="fas fa-trash mr-1"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center py-12 text-gray-500">Belum ada berita.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>