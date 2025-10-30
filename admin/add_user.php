<?php
$page_title = "Tambah Pengguna";
require_once 'header_admin.php';

// Hanya user dengan role MASTER yang bisa mengakses halaman ini
require_master_role();

require_once '../includes/db_connection.php';

$username = $nama_lengkap = $role = "";
$error_msg = "";

// Proses form jika di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $role = trim($_POST['role']);

    if (empty($username) || empty($password) || empty($nama_lengkap) || empty($role)) {
        $error_msg = "Semua field wajib diisi.";
    } else {
        // Cek apakah username sudah ada
        $sql_check = "SELECT id FROM users WHERE username = ?";
        if ($stmt_check = $conn->prepare($sql_check)) {
            $stmt_check->bind_param("s", $username);
            $stmt_check->execute();
            $stmt_check->store_result();
            if ($stmt_check->num_rows > 0) {
                $error_msg = "Username sudah digunakan. Silakan pilih username lain.";
            } else {
                // Username tersedia, lanjutkan proses dengan encode base64
                $password_encoded = base64_encode($password);
                $sql = "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)";
                if ($stmt = $conn->prepare($sql)) {
                    $stmt->bind_param("ssss", $username, $password_encoded, $nama_lengkap, $role);
                    if ($stmt->execute()) {
                        header("location: manage_users.php?status=success");
                        exit();
                    } else {
                        $error_msg = "Gagal menyimpan data pengguna.";
                    }
                    $stmt->close();
                }
            }
            $stmt_check->close();
        }
    }
    $conn->close();
}
?>

<?php if(!empty($error_msg)) echo '<div class="error-message">'.$error_msg.'</div>'; ?>

<div class="form-card">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>" required>
        </div>
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" value="<?php echo htmlspecialchars($nama_lengkap); ?>" required>
        </div>
        <div class="form-group">
            <label for="role">Role</label>
            <select name="role" id="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <option value="ADMIN" <?php echo ($role == 'ADMIN') ? 'selected' : ''; ?>>ADMIN</option>
                <option value="MASTER" <?php echo ($role == 'MASTER') ? 'selected' : ''; ?>>MASTER</option>
            </select>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-submit">Simpan Pengguna</button>
            <a href="manage_users.php" class="btn" style="margin-left: 10px; background-color: var(--text-muted); color: white;">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>