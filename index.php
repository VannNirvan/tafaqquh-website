<?php
$page_title = "Selamat Datang";
include_once __DIR__ . '/includes/header.php';

// Data untuk info cards (bisa diganti dengan query database nanti)
$total_santri = "500+";
$total_alumni = "1,200+";
$total_pengajar = "50+";
$jumlah_kelas = "4";

// Ambil 3 berita terbaru
$news_query = "SELECT id, judul, konten, gambar_thumbnail, tanggal_post FROM berita ORDER BY tanggal_post DESC LIMIT 3";
$news_result = $conn->query($news_query);

// Ambil 6 foto terbaru untuk galeri
$gallery_query = "SELECT id, judul_foto, path_file FROM galeri_foto ORDER BY id DESC LIMIT 6";
$gallery_result = $conn->query($gallery_query);

?>

<!-- ========= HERO SECTION (CAROUSEL) ========= -->
<div class="hero-section">
    <div class="hero-carousel">
        <img src="assets/images/slider1.jpg" alt="Santri Mengaji">
        <img src="assets/images/slider2.jpg" alt="Al-Quran">
        <img src="assets/images/slider3.jpg" alt="Santri Belajar">
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="container">
            <h1>Lembaga Pengajian Diniah Tafaqquh Fiddin</h1>
            <p>Mencetak Generasi Qur'ani yang Berakhlak Mulia, Cerdas, dan Mampu Menjawab Tantangan Zaman.</p>
        </div>
    </div>
    <?php 
    // Ambil data untuk ticker pengumuman
    $ticker_query = "SELECT isi_pengumuman FROM pengumuman WHERE status = 'aktif' ORDER BY id DESC";
    $ticker_result = $conn->query($ticker_query);
    $announcements = [];
    if ($ticker_result && $ticker_result->num_rows > 0) {
        while ($row = $ticker_result->fetch_assoc()) {
            $announcements[] = htmlspecialchars($row['isi_pengumuman']);
        }
    }
    if (!empty($announcements)): 
    ?>
    <div class="hero-announcement-ticker">
        <div class="container ticker-container">
            <div class="ticker-label">Info Penting</div>
            <div class="ticker-content">
                <marquee onmouseover="this.stop();" onmouseout="this.start();">
                    <?php echo implode(' <span class="ticker-separator">//</span> ', $announcements); ?>
                </marquee>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- ========= MAIN INFO CARDS SECTION ========= -->
<section class="main-info-cards">
    <div class="container">
        <div class="main-content-area">
            <main class="main-content">
                <h2 class="section-title">Informasi Utama</h2>
        <div class="info-card-container">

            <!-- Card Total Santri -->
            <div class="info-card">
                <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
                <h3 class="card-title">Total Santri</h3>
                <div class="card-value"><?php echo $total_santri; ?></div>
            </div>

            <!-- Card Total Alumni -->
            <div class="info-card">
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <h3 class="card-title">Alumni Tersebar</h3>
                <div class="card-value"><?php echo $total_alumni; ?></div>
            </div>

            <!-- Card Total Pengajar -->
            <div class="info-card">
                <div class="card-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <h3 class="card-title">Tenaga Pendidik</h3>
                <div class="card-value"><?php echo $total_pengajar; ?></div>
            </div>

            <!-- Card Jumlah Kelas -->
            <div class="info-card">
                <div class="card-icon"><i class="fas fa-school"></i></div>
                <h3 class="card-title">Jumlah Jenjang</h3>
                <div class="card-value"><?php echo $jumlah_kelas; ?></div>
            </div>

        </div>
    </div>
</section>

<!-- ========= LATEST NEWS SECTION (Restored) ========= -->
<section class="section latest-news">
    <div class="container">
        <h2 class="section-title">Berita & Kegiatan Terbaru</h2>
        <div class="news-grid">
            <?php if ($news_result && $news_result->num_rows > 0): ?>
            <?php while($news_row = $news_result->fetch_assoc()): 
                    $preview_konten = substr(strip_tags($news_row['konten']), 0, 100) . '...';
                    $image_path = !empty($news_row['gambar_thumbnail']) 
                                ? BASE_URL . 'assets/uploads/' . htmlspecialchars($news_row['gambar_thumbnail']) 
                                : BASE_URL . 'assets/images/default_berita.jpg'; // Fallback image
                ?>
            <div class="news-card">
                <div class="news-card-img-wrapper">
                    <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($news_row['judul']); ?>"
                        loading="lazy">
                </div>
                <div class="news-card-body">
                    <p class="news-card-date"><?php echo date('d F Y', strtotime($news_row['tanggal_post'])); ?></p>
                    <h3 class="news-card-title"><a
                            href="<?php echo BASE_URL; ?>pages/detail_berita.php?id=<?php echo $news_row['id']; ?>"><?php echo htmlspecialchars($news_row['judul']); ?></a>
                    </h3>
                    <p><?php echo htmlspecialchars($preview_konten); ?></p>
                    <a href="<?php echo BASE_URL; ?>pages/detail_berita.php?id=<?php echo $news_row['id']; ?>"
                        class="btn-read-more">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <?php endwhile; ?>
            <?php else:
                echo '<p style="text-align: center; grid-column: 1 / -1;">Belum ada berita terbaru untuk ditampilkan.</p>';
            endif; ?>
        </div>
    </div>
</section>

<!-- ========= GALLERY PREVIEW SECTION (New) ========= -->
<section class="section gallery-preview">
    <div class="container">
        <h2 class="section-title">Galeri Foto Terbaru</h2>
        <?php if ($gallery_result && $gallery_result->num_rows > 0): ?>
        <div class="gallery-grid">
            <?php while($gallery_row = $gallery_result->fetch_assoc()):
                    $gallery_image_path = BASE_URL . 'assets/uploads/' . htmlspecialchars($gallery_row['path_file']);
                ?>
            <a href="<?php echo $gallery_image_path; ?>" class="gallery-item"
                title="<?php echo htmlspecialchars($gallery_row['judul_foto']); ?>">
                <img src="<?php echo $gallery_image_path; ?>"
                    alt="<?php echo htmlspecialchars($gallery_row['judul_foto']); ?>" loading="lazy">
                <div class="overlay">
                    <span class="overlay-title"><?php echo htmlspecialchars($gallery_row['judul_foto']); ?></span>
                </div>
            </a>
            <?php endwhile; ?>
        </div>
        <div class="text-center" style="margin-top: 2.5rem;">
            <a href="<?php echo BASE_URL; ?>pages/galeri_foto.php" class="btn-primary">Lihat Semua Foto</a>
        </div>
        <?php else:
            echo '<p style="text-align: center;">Belum ada foto di galeri.</p>';
        endif; ?>
    </div>
</section>

<aside class="sidebar">
    <div class="card">
        <div class="card-header">
            Lokasi Kami
        </div>
        <div class="card-body">
            <p><strong>Madrasah Tafaqquh Fiddin</strong></p>
            <p>Jl. Raya Pekanbaru - Bangkinang KM. 70</p>
            <p>Kecamatan Tambang, Kabupaten Kampar, Riau</p>
            <div id="map" style="height: 200px; background-color: #f0f0f0;">
                <!-- Placeholder for map -->
                <p style="text-align: center; padding-top: 80px;">Peta akan ditampilkan di sini</p>
            </div>
        </div>
    </div>
</aside>


<?php
$conn->close();
include_once __DIR__ . '/includes/footer.php';
?>

<script type="text/javascript">
$(document).ready(function() {
    $('.hero-carousel').slick({
        dots: false,
        arrows: false,
        infinite: true,
        speed: 1000,
        fade: true,
        cssEase: 'linear',
        autoplay: true,
        autoplaySpeed: 5000,
    });
});
</script>