<?php
$page_title = "Edit Pengguna";
require_once 'header_admin.php';

require_master_role();

require_once '../includes/db_connection.php';

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($user_id <= 0) {
    header("location: manage_users.php");
    exit;
}

$username = $nama_lengkap = $role = "";
$error_msg = "";

// Proses form jika di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $role = trim($_POST['role']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($nama_lengkap) || empty($role)) {
        $error_msg = "Username, Nama Lengkap, dan Role tidak boleh kosong.";
    } else {
        // Cek dulu apakah username baru sudah digunakan oleh user lain
        $sql_check = "SELECT id FROM users WHERE username = ? AND id != ?";
        if ($stmt_check = $conn->prepare($sql_check)) {
            $stmt_check->bind_param("si", $username, $user_id);
            $stmt_check->execute();
            $stmt_check->store_result();
            if ($stmt_check->num_rows > 0) {
                $error_msg = "Username '" . htmlspecialchars($username) . "' sudah digunakan. Silakan pilih yang lain.";
            } else {
                // Jika username aman, lanjutkan proses update
                if (!empty($password)) {
                    $password_encoded = base64_encode($password);
                    $sql = "UPDATE users SET username = ?, nama_lengkap = ?, role = ?, password = ? WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ssssi", $username, $nama_lengkap, $role, $password_encoded, $user_id);
                } else {
                    $sql = "UPDATE users SET username = ?, nama_lengkap = ?, role = ? WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("sssi", $username, $nama_lengkap, $role, $user_id);
                }

                if ($stmt->execute()) {
                    header("location: manage_users.php?status=success");
                    exit();
                } else {
                    $error_msg = "Gagal memperbarui data pengguna.";
                }
                $stmt->close();
            }
            $stmt_check->close();
        }
    }
} else {
    // Ambil data dari DB untuk ditampilkan di form
    $sql = "SELECT username, nama_lengkap, role FROM users WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($username, $nama_lengkap, $role);
            $stmt->fetch();
        } else {
            header("location: manage_users.php?status=error&message=User tidak ditemukan");
            exit;
        }
        $stmt->close();
    }
}
$conn->close();
?>

<?php if(!empty($error_msg)) echo '<div class="error-message">'.$error_msg.'</div>'; ?>

<div class="form-card">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $user_id; ?>" method="post">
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
                <option value="ADMIN" <?php echo ($role == 'ADMIN') ? 'selected' : ''; ?>>ADMIN</option>
                <option value="MASTER" <?php echo ($role == 'MASTER') ? 'selected' : ''; ?>>MASTER</option>
            </select>
        </div>
        <div class="form-group">
            <label for="password">Password Baru (Opsional)</label>
            <input type="password" name="password" id="password" class="form-control">
            <small style="color: var(--text-muted);">Biarkan kosong jika tidak ingin mengubah password.</small>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-submit">Update Pengguna</button>
            <a href="manage_users.php" class="btn" style="margin-left: 10px; background-color: var(--text-muted); color: white;">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>