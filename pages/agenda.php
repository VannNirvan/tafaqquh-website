<?php
$page_title = "Agenda Kegiatan";
include_once __DIR__ . '/../includes/header.php';
?>

<div class="container mx-auto my-8 md:my-12 px-4">
    <div class="bg-white rounded-lg shadow-lg p-6 md:p-8 lg:p-12 text-center">
        <h1 class="text-center text-4xl font-bold text-green-800 mb-8 md:mb-12 relative">
            <?php echo htmlspecialchars($page_title); ?>
            <span class="absolute bottom-[-10px] left-1/2 -translate-x-1/2 w-20 h-1 bg-gradient-to-r from-green-600 to-green-800"></span>
        </h1>
        <div class="text-gray-700 text-lg">
            <p>Halaman ini akan menampilkan kalender atau daftar agenda kegiatan mendatang di Tafaqquh Fiddin. Untuk saat ini, halaman masih dalam pengembangan.</p>
            <!-- Konten kalender atau daftar agenda akan ditambahkan di sini -->
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
