<?php
$page_title = "Manajemen User";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

// Ambil semua user dari database
$result = $conn->query("SELECT id, nama_lengkap, username, role FROM users ORDER BY id DESC");

?>

<div class="mb-6">
    <a href="add_user.php" class="inline-flex items-center bg-[#1B5E20] hover:bg-[#103d13] text-white font-bold py-2 px-4 rounded-lg transition-colors">
        <i class="fas fa-plus mr-2"></i> Tambah User Baru
    </a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-x-auto">
    <h3 class="text-xl font-bold text-gray-800 p-6">Daftar User</h3>
    <table class="w-full min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo htmlspecialchars($row['username']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo htmlspecialchars($row['role']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-gray-800 bg-yellow-400 hover:bg-yellow-500 transition-colors">
                                    <i class="fas fa-pencil-alt mr-1"></i> Edit
                                </a>
                                <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 transition-colors" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                    <i class="fas fa-trash mr-1"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center py-12 text-gray-500">Belum ada user.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>