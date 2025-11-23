<?php
require_once '../includes/db_connection.php';
require_once 'auth.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama file gambar sebelum menghapus record dari database
    $sql_select_image = "SELECT path_file FROM galeri_foto WHERE id = ?";
    if ($stmt_select = $conn->prepare($sql_select_image)) {
        $stmt_select->bind_param("i", $id);
        $stmt_select->execute();
        $stmt_select->bind_result($path_file);
        $stmt_select->fetch();
        $stmt_select->close();

        // Hapus record dari database
        $sql_delete = "DELETE FROM galeri_foto WHERE id = ?";
        if ($stmt_delete = $conn->prepare($sql_delete)) {
            $stmt_delete->bind_param("i", $id);
            if ($stmt_delete->execute()) {
                // Jika penghapusan dari database berhasil, hapus file gambar fisik
                if (!empty($path_file) && file_exists('../assets/uploads/' . $path_file)) {
                    unlink('../assets/uploads/' . $path_file);
                }
                header("location: manage_galeri_foto.php?status=success_delete");
                exit();
            } else {
                // Handle error
                header("location: manage_galeri_foto.php?status=error&message=Gagal menghapus foto dari database.");
                exit();
            }
            $stmt_delete->close();
        }
    } else {
        header("location: manage_galeri_foto.php?status=error&message=Gagal mengambil informasi gambar.");
        exit();
    }
    $conn->close();
} else {
    header("location: manage_galeri_foto.php?status=error&message=ID foto tidak valid.");
    exit();
}
?>