<?php
require_once '../includes/db_connection.php';
require_once 'auth.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil status saat ini
    $sql_select = "SELECT status FROM pengumuman WHERE id = ?";
    if ($stmt_select = $conn->prepare($sql_select)) {
        $stmt_select->bind_param("i", $id);
        $stmt_select->execute();
        $stmt_select->bind_result($current_status);
        $stmt_select->fetch();
        $stmt_select->close();

        $new_status = ($current_status == 'aktif') ? 'nonaktif' : 'aktif';

        // Update status
        $sql_update = "UPDATE pengumuman SET status = ? WHERE id = ?";
        if ($stmt_update = $conn->prepare($sql_update)) {
            $stmt_update->bind_param("si", $new_status, $id);
            if ($stmt_update->execute()) {
                header("location: manage_pengumuman.php?status=success_status_update");
                exit();
            } else {
                header("location: manage_pengumuman.php?status=error&message=Gagal mengubah status pengumuman.");
                exit();
            }
            $stmt_update->close();
        }
    } else {
        header("location: manage_pengumuman.php?status=error&message=Gagal mengambil status pengumuman.");
        exit();
    }
    $conn->close();
} else {
    header("location: manage_pengumuman.php?status=error&message=ID pengumuman tidak valid.");
    exit();
}
?>