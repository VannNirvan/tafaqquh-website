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

// Ambil status saat ini
$current_status = '';
$sql_select = "SELECT status FROM pengumuman WHERE id = ?";
if ($stmt_select = $conn->prepare($sql_select)) {
    $stmt_select->bind_param("i", $pengumuman_id);
    $stmt_select->execute();
    $stmt_select->bind_result($current_status);
    $stmt_select->fetch();
    $stmt_select->close();
}

if (empty($current_status)) {
    header("location: manage_pengumuman.php?status=error");
    exit;
}

// Tentukan status baru
$new_status = ($current_status == 'aktif') ? 'nonaktif' : 'aktif';

// Update status di database
$sql_update = "UPDATE pengumuman SET status = ? WHERE id = ?";
if ($stmt_update = $conn->prepare($sql_update)) {
    $stmt_update->bind_param("si", $new_status, $pengumuman_id);
    if ($stmt_update->execute()) {
        header("location: manage_pengumuman.php?status=success");
    } else {
        header("location: manage_pengumuman.php?status=error");
    }
    $stmt_update->close();
} else {
    header("location: manage_pengumuman.php?status=error");
}

$conn->close();
exit;
?>