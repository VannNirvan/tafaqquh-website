<?php
session_start();
require_once '../includes/db_connection.php';

// Periksa otentikasi
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

$foto_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($foto_id <= 0) {
    header("location: manage_galeri_foto.php");
    exit;
}

// Ambil nama file gambar sebelum menghapus data dari DB
$sql_select = "SELECT path_file FROM galeri_foto WHERE id = ?";
if ($stmt_select = $conn->prepare($sql_select)) {
    $stmt_select->bind_param("i", $foto_id);
    $stmt_select->execute();
    $stmt_select->bind_result($path_file);
    $stmt_select->fetch();
    $stmt_select->close();

    // Hapus file gambar jika ada
    if (!empty($path_file)) {
        $file_path = "../assets/uploads/" . $path_file;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
}

// Hapus data dari database
$sql_delete = "DELETE FROM galeri_foto WHERE id = ?";
if ($stmt_delete = $conn->prepare($sql_delete)) {
    $stmt_delete->bind_param("i", $foto_id);
    if ($stmt_delete->execute()) {
        header("location: manage_galeri_foto.php?status=success");
    } else {
        header("location: manage_galeri_foto.php?status=error");
    }
    $stmt_delete->close();
} else {
    header("location: manage_galeri_foto.php?status=error");
}

$conn->close();
exit;
?>