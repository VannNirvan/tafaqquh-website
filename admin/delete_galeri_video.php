<?php
require_once '../includes/db_connection.php';
require_once 'auth.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus record dari database
    $sql_delete = "DELETE FROM galeri_video WHERE id = ?";
    if ($stmt_delete = $conn->prepare($sql_delete)) {
        $stmt_delete->bind_param("i", $id);
        if ($stmt_delete->execute()) {
            header("location: manage_galeri_video.php?status=success_delete");
            exit();
        } else {
            // Handle error
            header("location: manage_galeri_video.php?status=error&message=Gagal menghapus video dari database.");
            exit();
        }
        $stmt_delete->close();
    }
    $conn->close();
} else {
    header("location: manage_galeri_video.php?status=error&message=ID video tidak valid.");
    exit();
}
?>