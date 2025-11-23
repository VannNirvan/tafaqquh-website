<?php
$page_title = "Edit User";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$id = $_GET['id'] ?? 0;
$nama_lengkap = $username = $role = "";
$error_msg = "";

// Ambil data user yang akan diedit
if ($id > 0) {
    $sql = "SELECT nama_lengkap, username, role FROM users WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($nama_lengkap, $username, $role);
        $stmt->fetch();
        $stmt->close();
    } else {
        $error_msg = "User tidak ditemukan.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']); // Password bisa kosong jika tidak diubah
    $role = trim($_POST['role']);

    if (empty($nama_lengkap) || empty($username) || empty($role)) {
        $error_msg = "Nama Lengkap, Username, dan Role tidak boleh kosong.";
    } else {
        if (!empty($password)) {
            // Hash password jika diisi
            $hashed_password = base64_encode($password);
            $sql = "UPDATE users SET nama_lengkap = ?, username = ?, password = ?, role = ? WHERE id = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("ssssi", $nama_lengkap, $username, $hashed_password, $role, $id);
            }
        } else {
            // Update tanpa mengubah password
            $sql = "UPDATE users SET nama_lengkap = ?, username = ?, role = ? WHERE id = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("sssi", $nama_lengkap, $username, $role, $id);
            }
        }

        if (isset($stmt) && $stmt->execute()) {
            header("location: manage_users.php?status=success_edit");
            exit();
        } else {
            $error_msg = "Gagal menyimpan perubahan ke database. Mungkin username sudah ada.";
        }
        $stmt->close();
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
    <h2 class="text-xl font-bold text-gray-800 mb-6">Edit User</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $id; ?>" method="post" class="space-y-6">
        <div>
            <label for="nama_lengkap" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]" value="<?php echo htmlspecialchars($nama_lengkap); ?>" required>
        </div>
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" name="username" id="username" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]" value="<?php echo htmlspecialchars($username); ?>" required>
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password Baru (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" id="password" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]">
        </div>
        <div>
            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
            <select name="role" id="role" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1B5E20]">
                <option value="user" <?php echo ($role == 'user') ? 'selected' : ''; ?>>User</option>
                <option value="admin" <?php echo ($role == 'admin') ? 'selected' : ''; ?>>Admin</option>
                <option value="developer" <?php echo ($role == 'developer') ? 'selected' : ''; ?>>Developer</option>
                <option value="MASTER" <?php echo ($role == 'MASTER') ? 'selected' : ''; ?>>MASTER</option>
            </select>
        </div>
        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-[#1B5E20] hover:bg-[#103d13]">Simpan Perubahan</button>
            <a href="manage_users.php" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>