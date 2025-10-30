<?php
session_start();
require_once '../includes/db_connection.php';

// Periksa otentikasi
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

$video_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($video_id <= 0) {
    header("location: manage_galeri_video.php");
    exit;
}

// Hapus data dari database
$sql_delete = "DELETE FROM galeri_video WHERE id = ?";
if ($stmt_delete = $conn->prepare($sql_delete)) {
    $stmt_delete->bind_param("i", $video_id);
    if ($stmt_delete->execute()) {
        header("location: manage_galeri_video.php?status=success");
    } else {
        header("location: manage_galeri_video.php?status=error");
    }
    $stmt_delete->close();
} else {
    header("location: manage_galeri_video.php?status=error");
}

$conn->close();
exit;
?>