<?php
$page_title = "Kelola Konten Halaman Depan";
require_once 'header_admin.php';
require_once '../includes/db_connection.php';
require_once '../includes/queries.php'; // Nanti kita akan tambahkan fungsi di sini

// Ambil semua pengaturan konten saat ini
$content_settings = get_all_content_settings($conn);

$message = '';
$message_type = ''; // 'success' or 'error'

// Proses form jika ada data yang di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Inisialisasi prepared statement
    $stmt = $conn->prepare("UPDATE content_settings SET setting_value = ? WHERE setting_key = ?");
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($conn->error));
    }

    $updated_count = 0;
    $error_count = 0;

    // Loop melalui semua data yang dikirim dari form
    foreach ($_POST as $key => $value) {
        if (array_key_exists($key, $content_settings)) {
            $stmt->bind_param('ss', $value, $key);
            if ($stmt->execute()) {
                $updated_count++;
            } else {
                $error_count++;
            }
        }
    }
    $stmt->close();

    // Proses file yang di-upload
    foreach ($_FILES as $key => $file) {
        if (isset($file) && $file['error'] == UPLOAD_ERR_OK) {
            
            // Tentukan direktori upload
            $upload_dir = '../assets/uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Buat nama file unik
            $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $new_filename = 'content_' . $key . '_' . time() . '.' . $file_extension;
            $target_path = $upload_dir . $new_filename;

            // Validasi tipe file (opsional tapi direkomendasikan)
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array(strtolower($file_extension), $allowed_types)) {
                $error_count++;
                continue; // Lanjut ke file berikutnya jika tipe tidak diizinkan
            }

            // Pindahkan file ke direktori upload
            if (move_uploaded_file($file['tmp_name'], $target_path)) {
                // Hapus file lama jika ada (dan bukan placeholder)
                $old_file_path = '../' . $content_settings[$key];
                if (file_exists($old_file_path) && strpos($old_file_path, 'via.placeholder.com') === false) {
                    @unlink($old_file_path);
                }

                // Update path file baru di database
                $db_path = 'assets/uploads/' . $new_filename;
                $update_stmt = $conn->prepare("UPDATE content_settings SET setting_value = ? WHERE setting_key = ?");
                $update_stmt->bind_param('ss', $db_path, $key);
                if($update_stmt->execute()){
                    $updated_count++;
                } else {
                    $error_count++;
                }
                $update_stmt->close();
            } else {
                $error_count++;
            }
        }
    }

    if ($error_count > 0) {
        $message = "Terjadi $error_count kesalahan saat memperbarui data.";
        $message_type = 'error';
    } else {
        $message = "Berhasil memperbarui $updated_count data konten.";
        $message_type = 'success';
    }

    // Refresh data setelah update
    $content_settings = get_all_content_settings($conn);
}

// Helper function untuk render form field
function render_field($key, $settings) {
    // Pastikan key ada di $settings
    if (!isset($settings[$key])) {
        // Jika tidak ada, berikan nilai default untuk menghindari error
        $setting = [
            'keterangan' => ucwords(str_replace('_', ' ', $key)), // Default label
            'setting_value' => '',
            'type' => 'text'
        ];
    } else {
        $setting = $settings[$key];
    }

    $label = htmlspecialchars($setting['keterangan'] ?? ucwords(str_replace('_', ' ', $key)));
    $value = htmlspecialchars($setting['setting_value'] ?? '');
    $type = $setting['type'] ?? 'text';

    echo '<div class="mb-6">';
    echo "<label for='$key' class='block text-gray-700 text-sm font-bold mb-2'>$label</label>";

    switch ($type) {
        case 'textarea':
            echo "<textarea id='$key' name='$key' rows='4' class='shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline'>$value</textarea>";
            break;
        case 'image':
            echo "<input id='$key' name='$key' type='file' class='shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline'>";
            if ($value) {
                echo "<div class='mt-2'>Gambar saat ini: <img src='" . BASE_URL . "$value' class='w-32 h-auto mt-1 border rounded'></div>";
            }
            break;
        case 'video_id':
             echo "<input id='$key' name='$key' type='text' value='$value' class='shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline'>";
             if($value){
                echo "<div class='mt-2'>Preview: <img src='https://img.youtube.com/vi/$value/maxresdefault.jpg' class='w-32 h-auto mt-1 border rounded'></div>";
             }
            break;
        default: // text
            echo "<input id='$key' name='$key' type='text' value='$value' class='shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline'>";
            break;
    }

    echo '</div>';
}
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6"><?php echo $page_title; ?></h1>

    <?php if ($message): ?>
    <div class="mb-6 px-4 py-3 rounded relative <?php echo $message_type === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700'; ?>" role="alert">
        <span class="block sm:inline"><?php echo $message; ?></span>
    </div>
    <?php endif; ?>

    <form action="manage_konten.php" method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">

        <!-- Hero Section -->
        <div class="mb-8 border-b pb-4">
            <h2 class="text-2xl font-semibold mb-4 text-gray-700">Bagian Hero</h2>
            <?php render_field('hero_title', $content_settings); ?>
            <?php render_field('hero_subtitle', $content_settings); ?>
            <?php render_field('hero_slider_1', $content_settings); ?>
            <?php render_field('hero_slider_2', $content_settings); ?>
            <?php render_field('hero_slider_3', $content_settings); ?>
        </div>

        <!-- Welcome Section -->
        <div class="mb-8 border-b pb-4">
            <h2 class="text-2xl font-semibold mb-4 text-gray-700">Bagian Sambutan</h2>
            <?php render_field('welcome_title', $content_settings); ?>
            <?php render_field('welcome_head_name', $content_settings); ?>
            <?php render_field('welcome_head_photo', $content_settings); ?>
            <?php render_field('welcome_p1', $content_settings); ?>
            <?php render_field('welcome_p2', $content_settings); ?>
            <?php render_field('welcome_p3', $content_settings); ?>
            <?php render_field('welcome_p4', $content_settings); ?>
            <?php render_field('welcome_p5', $content_settings); ?>
            <?php render_field('welcome_p6', $content_settings); ?>
        </div>

        <!-- Background/History Section -->
        <div class="mb-8 border-b pb-4">
            <h2 class="text-2xl font-semibold mb-4 text-gray-700">Bagian Historigrafi & Video</h2>
            <?php render_field('background_title', $content_settings); ?>
            <?php render_field('youtube_video_id', $content_settings); ?>
            <?php render_field('background_p1', $content_settings); ?>
            <?php render_field('background_p2', $content_settings); ?>
            <?php render_field('background_p3', $content_settings); ?>
            <?php render_field('background_p4', $content_settings); ?>
            <?php render_field('background_p5', $content_settings); ?>
        </div>
        
        <!-- Other Titles Section -->
        <div class="mb-8 border-b pb-4">
            <h2 class="text-2xl font-semibold mb-4 text-gray-700">Judul Bagian Lain</h2>
            <?php render_field('news_title', $content_settings); ?>
            <?php render_field('gallery_title', $content_settings); ?>
            <?php render_field('testimonial_title', $content_settings); ?>
             <?php render_field('stats_card_1_title', $content_settings); ?>
            <?php render_field('stats_card_2_title', $content_settings); ?>
            <?php render_field('stats_card_3_title', $content_settings); ?>
        </div>

        <!-- Testimonials Section -->
        <div class="mb-8 border-b pb-4">
            <h2 class="text-2xl font-semibold mb-4 text-gray-700">Bagian Testimoni</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h3 class="font-bold text-lg mb-2">Testimoni 1</h3>
                    <?php render_field('testimonial_1_quote', $content_settings); ?>
                    <?php render_field('testimonial_1_author', $content_settings); ?>
                    <?php render_field('testimonial_1_name', $content_settings); ?>
                    <?php render_field('testimonial_1_photo', $content_settings); ?>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-2">Testimoni 2</h3>
                    <?php render_field('testimonial_2_quote', $content_settings); ?>
                    <?php render_field('testimonial_2_author', $content_settings); ?>
                    <?php render_field('testimonial_2_name', $content_settings); ?>
                    <?php render_field('testimonial_2_photo', $content_settings); ?>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-2">Testimoni 3</h3>
                    <?php render_field('testimonial_3_quote', $content_settings); ?>
                    <?php render_field('testimonial_3_author', $content_settings); ?>
                    <?php render_field('testimonial_3_name', $content_settings); ?>
                    <?php render_field('testimonial_3_photo', $content_settings); ?>
                </div>
            </div>
        </div>
        
        <!-- Location Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-semibold mb-4 text-gray-700">Bagian Lokasi</h2>
            <?php render_field('location_title', $content_settings); ?>
            <?php render_field('location_name', $content_settings); ?>
            <?php render_field('location_address_1', $content_settings); ?>
            <?php render_field('location_address_2', $content_settings); ?>
            <?php render_field('location_map_embed_src', $content_settings); ?>
        </div>


        <div class="flex items-center justify-end mt-8">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline" type="submit">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<?php
$conn->close();
require_once 'footer_admin.php';
?>
