<?php
session_start();
require_once '../includes/db_connection.php';

// Periksa otentikasi dan otorisasi
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

$berita_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($berita_id <= 0) {
    header("location: manage_berita.php");
    exit;
}

// Ambil nama file gambar sebelum menghapus data dari DB
$sql_select = "SELECT gambar_thumbnail FROM berita WHERE id = ?";
if ($stmt_select = $conn->prepare($sql_select)) {
    $stmt_select->bind_param("i", $berita_id);
    $stmt_select->execute();
    $stmt_select->bind_result($gambar_thumbnail);
    $stmt_select->fetch();
    $stmt_select->close();

    // Hapus file gambar jika ada
    if (!empty($gambar_thumbnail)) {
        $file_path = "../assets/uploads/" . $gambar_thumbnail;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
}

// Hapus data dari database
$sql_delete = "DELETE FROM berita WHERE id = ?";
if ($stmt_delete = $conn->prepare($sql_delete)) {
    $stmt_delete->bind_param("i", $berita_id);
    if ($stmt_delete->execute()) {
        header("location: manage_berita.php?status=success");
    } else {
        header("location: manage_berita.php?status=error");
    }
    $stmt_delete->close();
} else {
    header("location: manage_berita.php?status=error");
}

$conn->close();
exit;
?>