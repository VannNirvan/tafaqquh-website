<?php
$page_title = "Galeri Foto";
include_once __DIR__ . '/../includes/header.php';
// db_connection.php is now included via header.php
?>

<div class="container" style="margin-top: 4rem; margin-bottom: 4rem;">
    <div class="page-content">
        <h1 style="text-align: center; margin-bottom: 2rem;"><?php echo htmlspecialchars($page_title); ?></h1>
        <p style="text-align: center; max-width: 700px; margin: 0 auto 3rem auto;">Dokumentasi visual berbagai kegiatan dan momen berharga di Lembaga Pengajian Diniah Tafaqquh Fiddin.</p>
        
        <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
            <?php
            $sql = "SELECT id, judul_foto, path_file, tanggal_upload FROM galeri_foto ORDER BY tanggal_upload DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0):
                while($foto = $result->fetch_assoc()):
                    $image_path = BASE_URL . 'assets/uploads/' . htmlspecialchars($foto['path_file']);
            ?>
                    <div class="gallery-item" style="border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm); position: relative;">
                        <a href="<?php echo $image_path; ?>" target="_blank" title="<?php echo htmlspecialchars($foto['judul_foto']); ?>">
                            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($foto['judul_foto']); ?>" loading="lazy" style="width: 100%; height: 250px; object-fit: cover; display: block; transition: transform .3s ease;">
                            <div class="overlay" style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); padding: 2rem 1rem 1rem 1rem; color: white;">
                                <p style="margin: 0; font-weight: 600; font-family: var(--font-heading); transform: translateY(10px); transition: transform .3s ease;"><?php echo htmlspecialchars($foto['judul_foto']); ?></p>
                            </div>
                        </a>
                    </div>
            <?php
                endwhile;
            else:
                echo '<p style="grid-column: 1 / -1; text-align: center;">Belum ada foto di galeri.</p>';
            endif;
            $conn->close();
            ?>
        </div>
    </div>
</div>

<style>
.gallery-item a:hover img { transform: scale(1.1); }
.gallery-item a:hover .overlay p { transform: translateY(0); }
</style>

<?php 
include_once __DIR__ . '/../includes/footer.php'; 
?>