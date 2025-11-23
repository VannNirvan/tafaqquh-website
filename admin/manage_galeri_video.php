<?php
$page_title = "Manajemen Galeri Video";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';

$error_msg = $success_msg = "";

// Fungsi untuk mengubah URL YouTube menjadi URL embed
function getYouTubeEmbedUrl($url) {
    if (preg_match('/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_\-]+)/i', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }
    return $url; // Kembalikan URL asli jika tidak cocok, mungkin sudah embed URL
}

// Proses form jika di-submit (CREATE)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_video'])) {
    $judul_video = trim($_POST['judul_video']);
    $url_input = trim($_POST['url_embed_video']);

    if (empty($judul_video) || empty($url_input)) {
        $error_msg = "Judul Video dan URL tidak boleh kosong.";
    } else {
        $embed_url = getYouTubeEmbedUrl($url_input);

        $sql = "INSERT INTO galeri_video (judul_video, url_embed_video) VALUES (?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ss", $judul_video, $embed_url);
            if ($stmt->execute()) {
                $success_msg = "Video berhasil ditambahkan.";
            } else { $error_msg = "Gagal menyimpan data ke database."; }
            $stmt->close();
        }
    }
}

// Ambil semua video dari database
$result = $conn->query("SELECT id, judul_video, url_embed_video, tanggal_upload FROM galeri_video ORDER BY tanggal_upload DESC");

?>

<?php if(!empty($error_msg)): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
        <span class="block sm:inline"><?php echo $error_msg; ?></span>
    </div>
<?php endif; ?>
<?php if(!empty($success_msg)): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
        <span class="block sm:inline"><?php echo $success_msg; ?></span>
    </div>
<?php endif; ?>

<!-- Add Video Form -->
<div class="bg-white p-8 rounded-lg shadow-md mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Tambah Video Baru</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="space-y-6">
        <div>
            <label for="judul_video" class="block text-sm font-medium text-gray-700">Judul Video</label>
            <input type="text" name="judul_video" id="judul_video" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]" required>
        </div>
        <div>
            <label for="url_embed_video" class="block text-sm font-medium text-gray-700">URL Video YouTube</label>
            <input type="text" name="url_embed_video" id="url_embed_video" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#1B5E20]" placeholder="Contoh: https://www.youtube.com/watch?v=xxxxxxxxxxx" required>
        </div>
        <div>
            <button type="submit" name="submit_video" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-[#1B5E20] hover:bg-[#103d13]">Simpan Video</button>
        </div>
    </form>
</div>

<!-- Video List -->
<div class="bg-white rounded-lg shadow-md overflow-x-auto">
    <h3 class="text-xl font-bold text-gray-800 p-6">Daftar Video di Galeri</h3>
    <table class="w-full min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preview</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Upload</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="w-32 aspect-w-16 aspect-h-9 rounded-md overflow-hidden">
                                <iframe src="<?php echo htmlspecialchars($row['url_embed_video']); ?>" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-800 align-top"><?php echo htmlspecialchars($row['judul_video']); ?></td>
                        <td class="px-6 py-4 text-sm text-gray-600 align-top"><?php echo date('d M Y', strtotime($row['tanggal_upload'])); ?></td>
                        <td class="px-6 py-4 align-top">
                            <a href="delete_galeri_video.php?id=<?php echo $row['id']; ?>" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700" onclick="return confirm('Yakin ingin menghapus video ini?');">
                                <i class="fas fa-trash mr-1"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center py-12 text-gray-500">Belum ada video di galeri.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>