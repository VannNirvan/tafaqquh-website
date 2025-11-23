<?php
require_once '../includes/db_connection.php';
require_once 'auth.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM pengumuman WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("location: manage_pengumuman.php?status=success_delete");
            exit();
        } else {
            header("location: manage_pengumuman.php?status=error&message=Gagal menghapus pengumuman.");
            exit();
        }
        $stmt->close();
    }
    $conn->close();
} else {
    header("location: manage_pengumuman.php?status=error&message=ID pengumuman tidak valid.");
    exit();
}
?>