<?php
$page_title = "Edit Pengumuman";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$pengumuman_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($pengumuman_id <= 0) {
    header("location: manage_pengumuman.php");
    exit;
}

$isi_pengumuman = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isi_pengumuman = trim($_POST['isi_pengumuman']);

    if (empty($isi_pengumuman)) {
        $error_msg = "Isi pengumuman tidak boleh kosong.";
    } else {
        $sql = "UPDATE pengumuman SET isi_pengumuman = ? WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("si", $isi_pengumuman, $pengumuman_id);
            if ($stmt->execute()) {
                header("location: manage_pengumuman.php?status=success");
                exit();
            } else { $error_msg = "Gagal memperbarui data."; }
            $stmt->close();
        }
    }
} else {
    $sql = "SELECT isi_pengumuman FROM pengumuman WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $pengumuman_id);
        if ($stmt->execute()) {
            $stmt->store_result();
            if ($stmt->num_rows == 1) {
                $stmt->bind_result($isi_pengumuman);
                $stmt->fetch();
            } else {
                header("location: manage_pengumuman.php?status=error&message=Data tidak ditemukan");
                exit;
            }
        } else { die("Error executing query."); }
        $stmt->close();
    }
}
$conn->close();
?>

<?php if(!empty($error_msg)) echo '<div class="error-message">'.$error_msg.'</div>'; ?>

<div class="form-card">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $pengumuman_id; ?>" method="post">
        <div class="form-group">
            <label for="isi_pengumuman">Isi Pengumuman</label>
            <textarea name="isi_pengumuman" id="isi_pengumuman" rows="4" class="form-control" required><?php echo htmlspecialchars($isi_pengumuman); ?></textarea>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-submit">Update Pengumuman</button>
            <a href="manage_pengumuman.php" class="btn" style="margin-left: 10px; background-color: var(--text-muted); color: white;">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>