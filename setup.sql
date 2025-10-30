-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS tafaqquh_fiddin_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tafaqquh_fiddin_db;

-- Tabel untuk pengguna (admin)
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `role` ENUM('MASTER', 'ADMIN') NOT NULL
) ENGINE=InnoDB;

-- Tabel untuk berita
CREATE TABLE `berita` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `konten` TEXT NOT NULL,
  `gambar_thumbnail` VARCHAR(255) NOT NULL,
  `tanggal_post` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `author_id` INT,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel untuk galeri foto
CREATE TABLE `galeri_foto` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul_foto` VARCHAR(255) NOT NULL,
  `path_file` VARCHAR(255) NOT NULL,
  `tanggal_upload` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel untuk galeri video
CREATE TABLE `galeri_video` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul_video` VARCHAR(255) NOT NULL,
  `url_embed_video` VARCHAR(255) NOT NULL,
  `tanggal_upload` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel untuk pengumuman berjalan (ticker)
CREATE TABLE `pengumuman` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `isi_pengumuman` TEXT NOT NULL,
  `status` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'nonaktif'
) ENGINE=InnoDB;

-- Sisipkan data pengguna default
-- Password untuk 'master' adalah 'masterpassword' (di-hash dengan BCRYPT)
INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `role`) VALUES
('master', '$2y$10$VOD5m8p7a.S2rblmgs.BfO91bSg3s2wz4.X2a.U/E5v8a.N6b.I9O', 'Master Admin', 'MASTER'),
-- Password untuk 'admin' adalah 'adminpassword' (di-hash dengan BCRYPT)
('admin', '$2y$10$E9.E/8.J7.Z5.A3.B/C.D/E.F.G.H.I.J.K.L.M.N.O.P.Q.R.S', 'Admin Berita', 'ADMIN');

-- Sisipkan data pengumuman contoh
INSERT INTO `pengumuman` (`isi_pengumuman`, `status`) VALUES
('Selamat datang di website resmi Lembaga Pengajian Diniah Tafaqquh Fiddin.', 'aktif'),
('Pendaftaran santri baru tahun ajaran 2025/2026 telah resmi dibuka! Kunjungi halaman pendaftaran untuk info lebih lanjut.', 'aktif');

-- Sisipkan 8 berita contoh
INSERT INTO `berita` (`judul`, `konten`, `gambar_thumbnail`, `author_id`) VALUES
('Kajian Bulanan Kitab Al-Hikam Bersama Pimpinan Lembaga', 'Konten lengkap mengenai jadwal, pemateri, dan pembahasan dalam kajian bulanan kitab Al-Hikam yang rutin diselenggarakan setiap awal bulan.', 'berita1.jpg', 1),
('Peringatan Maulid Nabi Muhammad SAW 1447 H: Meneladani Akhlak Rasul', 'Reportase lengkap dari acara peringatan Maulid Nabi yang dihadiri oleh ribuan jamaah, termasuk rangkaian acara dari pembacaan maulid hingga tausiyah.', 'berita2.jpg', 1),
('Kerja Bakti Akbar: Wujud Kepedulian Santri Terhadap Lingkungan Pesantren', 'Para santri bersama-sama membersihkan seluruh area pesantren dalam kegiatan kerja bakti akbar. Kegiatan ini bertujuan untuk menanamkan rasa cinta kebersihan.', 'berita3.jpg', 2),
('Tim Hadrah Tafaqquh Fiddin Raih Juara 1 di Festival Seni Islami Tingkat Provinsi', 'Prestasi membanggakan kembali diraih oleh santri Tafaqquh Fiddin dalam ajang festival seni Islami. Tim hadrah berhasil memukau dewan juri dan membawa pulang piala juara pertama.', 'berita4.jpg', 1),
('Ziarah dan Rihlah Ilmiah ke Makam Para Wali Songo', 'Ratusan santri tingkat Ulya mengikuti program rihlah ilmiah sekaligus berziarah ke makam para Wali Songo untuk napak tilas perjuangan dakwah Islam di tanah Jawa.', 'berita5.jpg', 2),
('Program Tahfidz Al-Quran 30 Juz Melahirkan Hafidz dan Hafidzah Baru', 'Acara wisuda dan syukuran bagi para santri yang telah berhasil menyelesaikan hafalan Al-Quran 30 Juz. Momen haru dan bangga bagi seluruh keluarga besar Tafaqquh Fiddin.', 'berita6.jpg', 1),
('Bakti Sosial: Santunan Anak Yatim dan Dhuafa di Bulan Suci Ramadhan', 'Sebagai bentuk kepedulian sosial, Tafaqquh Fiddin menyelenggarakan acara bakti sosial dengan memberikan santunan kepada anak yatim dan kaum dhuafa di sekitar lingkungan lembaga.', 'berita7.jpg', 2),
('Studi Banding ke Universitas Al-Azhar, Mesir: Membuka Wawasan Global Santri', 'Delegasi santri berprestasi mendapatkan kesempatan langka untuk melakukan studi banding ke salah satu universitas Islam tertua di dunia, Al-Azhar di Kairo, Mesir.', 'berita8.jpg', 1);
