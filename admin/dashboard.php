<?php 
$page_title = "Dashboard";
require_once 'header_admin.php'; 
require_once '../includes/db_connection.php';

// Ambil data statistik dari database
$total_berita = $conn->query("SELECT COUNT(id) as total FROM berita")->fetch_assoc()['total'];
$total_foto = $conn->query("SELECT COUNT(id) as total FROM galeri_foto")->fetch_assoc()['total'];
$total_video = $conn->query("SELECT COUNT(id) as total FROM galeri_video")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(id) as total FROM users")->fetch_assoc()['total'];

?>

<div class="stats-grid">
    <!-- Card Berita -->
    <div class="stat-card berita">
        <div class="icon"><i class="fas fa-newspaper"></i></div>
        <div class="info">
            <h4>Total Berita</h4>
            <p><?php echo $total_berita; ?></p>
        </div>
    </div>

    <!-- Card Galeri Foto -->
    <div class="stat-card foto">
        <div class="icon"><i class="fas fa-images"></i></div>
        <div class="info">
            <h4>Total Foto</h4>
            <p><?php echo $total_foto; ?></p>
        </div>
    </div>

    <!-- Card Galeri Video -->
    <div class="stat-card video">
        <div class="icon"><i class="fas fa-video"></i></div>
        <div class="info">
            <h4>Total Video</h4>
            <p><?php echo $total_video; ?></p>
        </div>
    </div>

    <!-- Card User -->
    <div class="stat-card users">
        <div class="icon"><i class="fas fa-users"></i></div>
        <div class="info">
            <h4>Total User</h4>
            <p><?php echo $total_users; ?></p>
        </div>
    </div>
</div>

<div class="form-card">
    <h3>Selamat Datang di Panel Admin</h3>
    <p style="margin-top: 1rem; color: var(--text-muted);">Gunakan menu di samping untuk mengelola konten website Tafaqquh Fiddin.</p>
    <p style="margin-top: 0.5rem; color: var(--text-muted);">Anda login sebagai <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong> dengan hak akses <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong>.</p>
</div>

<?php 
$conn->close();
require_once 'footer_admin.php'; 
?>