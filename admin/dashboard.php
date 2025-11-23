<?php 
$page_title = "Dashboard";
require_once 'header_admin.php'; 
require_once '../includes/db_connection.php';

// Ambil data statistik dari database
$total_berita = $conn->query("SELECT COUNT(id) as total FROM berita")->fetch_assoc()['total'];
$total_foto = $conn->query("SELECT COUNT(id) as total FROM galeri_foto")->fetch_assoc()['total'];
$total_video = $conn->query("SELECT COUNT(id) as total FROM galeri_video")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(id) as total FROM users")->fetch_assoc()['total'];

$stats = [
    ['title' => 'Total Berita', 'count' => $total_berita, 'icon' => 'fa-newspaper', 'colors' => 'bg-[#e7f3ff] text-[#0d6efd]'],
    ['title' => 'Total Foto', 'count' => $total_foto, 'icon' => 'fa-images', 'colors' => 'bg-[#dcfce7] text-[#198754]'],
    ['title' => 'Total Video', 'count' => $total_video, 'icon' => 'fa-video', 'colors' => 'bg-[#ffe5e7] text-[#dc3545]'],
    ['title' => 'Total User', 'count' => $total_users, 'icon' => 'fa-users', 'colors' => 'bg-[#fff3d8] text-[#ffc107]'],
];

?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <?php foreach ($stats as $stat): ?>
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center hover:shadow-lg hover:-translate-y-1 transition-all">
        <div class="text-3xl rounded-full w-16 h-16 flex items-center justify-center mr-4 <?php echo $stat['colors']; ?>">
            <i class="fas <?php echo $stat['icon']; ?>"></i>
        </div>
        <div>
            <h4 class="text-gray-500 text-sm"><?php echo $stat['title']; ?></h4>
            <p class="text-2xl font-bold text-gray-800"><?php echo $stat['count']; ?></p>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="bg-white p-8 rounded-lg shadow-md">
    <h3 class="text-xl font-semibold text-gray-800">Selamat Datang di Panel Admin</h3>
    <p class="mt-2 text-gray-600">Gunakan menu di samping untuk mengelola konten website Tafaqquh Fiddin.</p>
    <p class="mt-1 text-gray-600">Anda login sebagai <strong class="font-semibold"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong> dengan hak akses <strong class="font-semibold"><?php echo htmlspecialchars($_SESSION['role']); ?></strong>.</p>
</div>

<div class="fixed bottom-0 right-0 p-4 text-xs text-gray-500 bg-gray-100 border-t border-gray-200 w-full md:w-[calc(100%-16rem)] text-right">
    &copy; <?php echo date('Y'); ?> Tafaqquh Fiddin. All Rights Reserved.
</div>

<?php 
$conn->close();
require_once 'footer_admin.php'; 
?>