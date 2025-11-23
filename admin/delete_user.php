<?php
require_once '../includes/db_connection.php';
require_once 'auth.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM users WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("location: manage_users.php?status=success_delete");
            exit();
        } else {
            header("location: manage_users.php?status=error&message=Gagal menghapus user.");
            exit();
        }
        $stmt->close();
    }
    $conn->close();
} else {
    header("location: manage_users.php?status=error&message=ID user tidak valid.");
    exit();
}
?>