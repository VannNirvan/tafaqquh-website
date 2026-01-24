<?php

function get_statistik($conn) {
    $stats = [
        'total_santri' => '500+',
        'total_pengajar' => '50+',
        'jumlah_kelas' => '4'
    ];

    // Check if the 'statistik' table exists
    $table_exists_query = "SHOW TABLES LIKE 'statistik'";
    $table_exists_result = $conn->query($table_exists_query);

    if ($table_exists_result && $table_exists_result->num_rows > 0) {
        $sql = "SELECT nama, nilai FROM statistik WHERE nama IN ('total_santri', 'total_pengajar', 'jumlah_kelas')";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $db_stats = [];
            while ($row = $result->fetch_assoc()) {
                $db_stats[$row['nama']] = $row['nilai'];
            }
            // Ensure all keys are present, falling back to defaults if not in db
            $stats['total_santri'] = $db_stats['total_santri'] ?? '500+';
            $stats['total_pengajar'] = $db_stats['total_pengajar'] ?? '50+';
            $stats['jumlah_kelas'] = $db_stats['jumlah_kelas'] ?? '4';
        }
    }

    return $stats;
}

function get_latest_news($conn, $limit = 3) {
    $sql = "SELECT id, judul, konten, gambar_thumbnail, tanggal_post FROM berita ORDER BY tanggal_post DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    return $stmt->get_result();
}

function get_latest_gallery($conn, $limit = 6) {
    $sql = "SELECT id, judul_foto, path_file FROM galeri_foto ORDER BY id DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    return $stmt->get_result();
}

function get_active_announcements($conn) {
    $sql = "SELECT isi_pengumuman FROM pengumuman WHERE status = 'aktif' ORDER BY id DESC";
    $result = $conn->query($sql);
    $announcements = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $announcements[] = htmlspecialchars($row['isi_pengumuman']);
        }
    }
    return $announcements;
}

function get_all_content_settings($conn) {
    $settings = [];
    $sql = "SELECT setting_key, setting_value, keterangan, type FROM content_settings";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $settings[$row['setting_key']] = $row;
        }
    }
    return $settings;
}

?>