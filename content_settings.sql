-- Hapus tabel jika sudah ada untuk memulai dari awal
DROP TABLE IF EXISTS `content_settings`;

-- Tabel untuk menyimpan pengaturan konten yang dapat diedit
CREATE TABLE `content_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(255) NOT NULL UNIQUE,
  `setting_value` TEXT,
  `keterangan` VARCHAR(255),
  `type` VARCHAR(50) DEFAULT 'text' NOT NULL -- 'text', 'textarea', 'image', 'video_id'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Memasukkan nilai default untuk konten awal dari index.php
INSERT INTO `content_settings` (`setting_key`, `setting_value`, `keterangan`, `type`) VALUES
-- Hero Section
('hero_title', 'Lembaga Pengajian Diniah Tafaqquh Fiddin', 'Judul utama di halaman depan', 'text'),
('hero_subtitle', 'Mencetak Generasi Qur\'ani yang Berakhlak Mulia, Cerdas, dan Mampu Menjawab Tantangan Zaman.', 'Subjudul di bawah judul utama', 'textarea'),
('hero_slider_1', 'assets/images/slider1.jpg', 'Gambar Slider 1', 'image'),
('hero_slider_2', 'assets/images/slider2.jpg', 'Gambar Slider 2', 'image'),
('hero_slider_3', 'assets/images/slider3.jpg', 'Gambar Slider 3', 'image'),

-- Welcome Section
('welcome_title', 'Sambutan Kepala Madrasah', 'Judul bagian sambutan', 'text'),
('welcome_head_name', 'Gus Hasby cholili', 'Nama kepala madrasah', 'text'),
('welcome_p1', 'Assalamu\'alaikum Warahmatullahi Wabarakatuh,', 'Paragraf 1 sambutan', 'textarea'),
('welcome_p2', 'Segala puji bagi Allah SWT, Tuhan semesta alam, yang telah melimpahkan rahmat dan karunia-Nya kepada kita semua. Shalawat serta salam semoga senantiasa tercurah kepada junjungan kita, Nabi Muhammad SAW, beserta keluarga, sahabat, dan para pengikutnya hingga akhir zaman.', 'Paragraf 2 sambutan', 'textarea'),
('welcome_p3', 'Selamat datang di portal digital Lembaga Pengajian Diniah Tafaqquh Fiddin. Kehadiran website ini merupakan salah satu ikhtiar kami untuk membuka jendela informasi yang lebih luas kepada masyarakat tentang kegiatan dan program-program yang kami selenggarakan. Di era digital ini, kami berupaya untuk beradaptasi dan memanfaatkan teknologi sebagai sarana untuk berdakwah dan menyebarkan manfaat.', 'Paragraf 3 sambutan', 'textarea'),
('welcome_p4', 'Kami berharap, melalui website ini, jalinan silaturahmi antara lembaga, para wali santri, alumni, dan kaum muslimin secara umum dapat terjalin semakin erat. Kami juga berharap platform ini dapat menjadi sumber informasi yang bermanfaat dan inspirasi bagi siapa saja yang ingin mendalami ajaran Islam.', 'Paragraf 4 sambutan', 'textarea'),
('welcome_p5', 'Terima kasih atas kunjungan Anda. Kami sangat terbuka terhadap kritik dan saran yang membangun untuk kemajuan lembaga kita bersama.', 'Paragraf 5 sambutan', 'textarea'),
('welcome_p6', 'Wassalamu\'alaikum Warahmatullahi Wabarakatuh.', 'Paragraf 6 sambutan (penutup)', 'textarea'),
('welcome_head_photo', 'assets/images/pimpinan.jpg', 'Foto kepala madrasah', 'image'),

-- Background Section
('background_title', 'Historigrafi madrasah tafaqquh fiddin', 'Judul bagian historiografi/latar belakang', 'text'),
('youtube_video_id', '1VYho4b3QOw', 'ID Video YouTube (misal: 1VYho4b3QOw)', 'video_id'),
('background_p1', 'MADRASAH TAFAQQUH FIDDIN berdiri atas dasar keinginan Majelis Pimpinan Pondok Pesantren Darul Ulum untuk mencetak santri yang mampu menguasai ilmu agama (Tafaqquh Fiddin), menguasai ilmu Al-qur`an, akhlaq, fiqih dan gramatika bahasa arab (ilmu alat).', 'Paragraf 1 latar belakang', 'textarea'),
('background_p2', 'Sebelum berdiri Madarasah tafaqquh Fiddin, berdiri madrasah diniyah yang bertempat di SMA DU 1, namun selang beberapa tahun MADIN tersebut dibubarkan karena pengelolaanya kurang maksimal.', 'Paragraf 2 latar belakang', 'textarea'),
('background_p3', 'Berangkat dari keinginan tersebut, maka pada tahun 2004 dibentuklah sebuah pengajian tahassus dengan kajian ilmu alat (nahwu-shorrof) dan Ilmu Fiqih, yang diikuti oleh beberapa santri waktu itu belum diberi nana Madrasah Tafaqquh Fiddin sehingga Pada tahun 2006 diberi nama Majelis Tafaqquh Fiddin. Nama majelis Tafaqquh fiddin dianggap kurang relevan dengan kegitan Belajar mengajar sehingga pada tahun 2011 diganti dengan nama Madrasah Tafaqquh Fiddin.', 'Paragraf 3 latar belakang', 'textarea'),
('background_p4', 'Seiring denagn berjalannya waktu madrasah tafaqquh fiddin mengalami perkembangan terutama di asrama induk yang awalnya hanya terdiri dua kelas dengan dua jururan (jurusan fiqh dan jurusan nahwu shorf) kemudian pada tahun 2006 dibentuk tingkatan tingkatan (marhalah) yang terdiri dari 5 marhalah yaitu : i`dadiyah, Ula, wutho, ulya dan mumtaz namun belum terpilah antara tingkat SLTA dan SLTP. Adanya pemilahan tingkat SLTA dan SLTP untuk kesenjangan psikis antara siswa tingkat SLTA dan SLTP pada tahun 2013.', 'Paragraf 4 latar belakang', 'textarea'),
('background_p5', 'Pada tahun 2007 Madrasah Tafaqquh resmi mendapat izin Operasional dari Departemen Agama (DEPAG), kemudian pada tahun 2010 dilakukan registrasi izin operasional.', 'Paragraf 5 latar belakang', 'textarea'),

-- News Section
('news_title', 'Berita & Kegiatan Terbaru', 'Judul bagian berita di halaman depan', 'text'),

-- Gallery Section
('gallery_title', 'Galeri Foto Terbaru', 'Judul bagian galeri di halaman depan', 'text'),

-- Testimonials Section
('testimonial_title', 'Apa Kata Mereka?', 'Judul bagian testimoni', 'text'),
('testimonial_1_quote', 'Pendidikan di Tafaqquh Fiddin sangat luar biasa. Anak saya tidak hanya cerdas ilmu agama, tapi juga memiliki akhlak yang mulia.', 'Kutipan testimoni 1', 'textarea'),
('testimonial_1_author', 'Orang Tua Santri', 'Jabatan/posisi pemberi testimoni 1', 'text'),
('testimonial_1_name', 'Fulan bin Fulanah', 'Nama pemberi testimoni 1', 'text'),
('testimonial_1_photo', 'https://via.placeholder.com/100', 'URL Foto pemberi testimoni 1', 'image'),
('testimonial_2_quote', 'Saya bangga menjadi alumni Tafaqquh Fiddin. Ilmu yang saya dapatkan menjadi bekal berharga dalam kehidupan dan karir saya.', 'Kutipan testimoni 2', 'textarea'),
('testimonial_2_author', 'Alumni', 'Jabatan/posisi pemberi testimoni 2', 'text'),
('testimonial_2_name', 'Alumni Berprestasi', 'Nama pemberi testimoni 2', 'text'),
('testimonial_2_photo', 'https://via.placeholder.com/100', 'URL Foto pemberi testimoni 2', 'image'),
('testimonial_3_quote', 'Lingkungan belajar yang kondusif dan para pengajar yang berdedikasi tinggi membuat proses belajar mengajar sangat efektif.', 'Kutipan testimoni 3', 'textarea'),
('testimonial_3_author', 'Pengajar', 'Jabatan/posisi pemberi testimoni 3', 'text'),
('testimonial_3_name', 'Ustadz/Ustadzah', 'Nama pemberi testimoni 3', 'text'),
('testimonial_3_photo', 'https://via.placeholder.com/100', 'URL Foto pemberi testimoni 3', 'image'),

-- Location Section
('location_title', 'Lokasi Kami', 'Judul bagian lokasi', 'text'),
('location_name', 'Madrasah Tafaqquh Fiddin', 'Nama lokasi', 'text'),
('location_address_1', 'Jl. Raya Pekanbaru - Bangkinang KM. 70', 'Baris 1 alamat', 'text'),
('location_address_2', 'Kecamatan Tambang, Kabupaten Kampar, Riau', 'Baris 2 alamat', 'text'),
('location_map_embed_src', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.47963600571!2d101.44474771485664!3d0.472911299691949!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5af9c6b6b6b6b%3A0x3f3b6b6b6b6b6b6b!2sUniversitas%20Riau!5e0!3m2!1sen!2sid!4v1678886400000!5m2!1sen!2sid', 'URL embed Google Maps', 'textarea');

-- Statistik Section (data-driven, tapi judulnya bisa diedit)
('stats_card_1_title', 'Total Santri', 'Judul kartu statistik 1', 'text'),
('stats_card_2_title', 'Tenaga Pendidik', 'Judul kartu statistik 2', 'text'),
('stats_card_3_title', 'Jumlah Jenjang', 'Judul kartu statistik 3', 'text');