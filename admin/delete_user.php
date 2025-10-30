<?php
require_once 'auth.php';
require_master_role();

$user_id_to_delete = isset($_GET['id']) ? intval($_GET['id']) : 0;

// --- SECURITY CHECK: TIDAK BISA HAPUS DIRI SENDIRI ---
if ($user_id_to_delete === $_SESSION['id']) {
    header("location: manage_users.php?status=error&message=Anda tidak dapat menghapus akun Anda sendiri.");
    exit;
}

if ($user_id_to_delete <= 0) {
    header("location: manage_users.php");
    exit;
}

// Hapus data dari database
$sql = "DELETE FROM users WHERE id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $user_id_to_delete);
    if ($stmt->execute()) {
        header("location: manage_users.php?status=success");
    } else {
        header("location: manage_users.php?status=error&message=Gagal menghapus pengguna.");
    }
    $stmt->close();
} else {
    header("location: manage_users.php?status=error&message=Query error.");
}

$conn->close();
exit;
?>