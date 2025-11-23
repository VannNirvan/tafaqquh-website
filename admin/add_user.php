<?php
$page_title = "Tambah User";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$nama_lengkap = $username = $password = $role = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if (empty($nama_lengkap) || empty($username) || empty($password) || empty($role)) {
        $error_msg = "Semua field wajib diisi.";
    } else {
        // Hash password (menggunakan base64_encode seperti yang ditemukan di login_process.php)
        $hashed_password = base64_encode($password);

        $sql = "INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $nama_lengkap, $username, $hashed_password, $role);
            if ($stmt->execute()) {
                header("location: manage_users.php?status=success");
                exit();
            } else {
                $error_msg = "Gagal menyimpan data ke database. Mungkin username sudah ada.";
            }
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
    <h2 class="text-xl font-bold text-gray-800 mb-6">Tambah User Baru</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="space-y-6">
        <div>
            <label for="nama_lengkap" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]" value="<?php echo htmlspecialchars($nama_lengkap); ?>" required>
        </div>
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" name="username" id="username" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]" value="<?php echo htmlspecialchars($username); ?>" required>
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password" id="password" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]" required>
        </div>
        <div>
            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
            <select name="role" id="role" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1B5E20]">
                <option value="user">User</option>
                <option value="admin">Admin</option>
                <option value="developer">Developer</option>
                <option value="MASTER">MASTER</option>
            </select>
        </div>
        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-[#1B5E20] hover:bg-[#103d13]">Simpan User</button>
            <a href="manage_users.php" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>