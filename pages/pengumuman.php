<?php
$page_title = "Semua Pengumuman";
// Header sudah menyertakan db_connection.php, jadi tidak perlu include lagi.
include_once __DIR__ . '/../includes/header.php'; 
?>

<div class="container page-content">
    <h1 class="page-title"><?php echo htmlspecialchars($page_title); ?></h1>
    <p>Arsip seluruh pengumuman penting dari lembaga.</p>

    <div class="announcement-list">
        <?php
        // Query untuk mengambil semua pengumuman, diurutkan berdasarkan status lalu ID terbaru
        $sql = "SELECT isi_pengumuman, status FROM pengumuman ORDER BY status ASC, id DESC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0):
            while($ann = $result->fetch_assoc()):
        ?>
                <div class="announcement-item status-<?php echo htmlspecialchars($ann['status']); ?>">
                    <span class="announcement-status">Status: <?php echo htmlspecialchars(ucfirst($ann['status'])); ?></span>
                    <div class="announcement-content">
                        <p><?php echo htmlspecialchars($ann['isi_pengumuman']); ?></p>
                    </div>
                </div>
        <?php 
            endwhile;
        else:
            echo "<p>Belum ada pengumuman yang dibuat.</p>";
        endif;
        
        // Koneksi ditutup di footer jika perlu
        ?>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>