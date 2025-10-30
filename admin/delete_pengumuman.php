<?php
session_start();
require_once '../includes/db_connection.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

$pengumuman_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($pengumuman_id <= 0) {
    header("location: manage_pengumuman.php");
    exit;
}

// Hapus data dari database
$sql_delete = "DELETE FROM pengumuman WHERE id = ?";
if ($stmt_delete = $conn->prepare($sql_delete)) {
    $stmt_delete->bind_param("i", $pengumuman_id);
    if ($stmt_delete->execute()) {
        header("location: manage_pengumuman.php?status=success");
    } else {
        header("location: manage_pengumuman.php?status=error");
    }
    $stmt_delete->close();
} else {
    header("location: manage_pengumuman.php?status=error");
}

$conn->close();
exit;
?>