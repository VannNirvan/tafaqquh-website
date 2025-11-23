<?php
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/queries.php';

// Ambil data statistik
$statistik = get_statistik($conn);
$total_santri = $statistik['total_santri'];
$total_pengajar = $statistik['total_pengajar'];
$jumlah_kelas = $statistik['jumlah_kelas'];

// Ambil berita terbaru
$news_result = get_latest_news($conn, 3);

// Ambil foto galeri terbaru
$gallery_result = get_latest_gallery($conn, 6);

// Ambil pengumuman aktif
$announcements = get_active_announcements($conn);

?>

<!-- ========= HERO SECTION (CAROUSEL) ========= -->
<div class="relative h-[40vh] md:h-[65vh] text-white overflow-hidden ">
    <div class="hero-carousel absolute top-0 left-0 w-full h-full z-0">
        <div><img src="assets/images/slider1.jpg" alt="Santri Mengaji" class="w-full h-full object-cover object-top"></div>
        <div><img src="assets/images/slider2.jpg" alt="Al-Quran" class="w-full h-full object-cover object-top "></div>
        <div><img src="assets/images/slider3.jpg" alt="Santri Belajar" class="w-full h-full object-cover object-top"></div>
    </div>
    <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-[#1B5E20]/80 to-green-700/80 z-10"></div>
    <div class="relative z-20 h-full flex flex-col items-center justify-center text-center p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4" style="text-shadow: 2px 2px 5px rgba(0,0,0,0.5);">Lembaga Pengajian Diniah Tafaqquh Fiddin</h1>
            <p class="hidden md:block text-lg md:text-xl text-gray-200 max-w-3xl mx-auto">Mencetak Generasi Qur'ani yang Berakhlak Mulia, Cerdas, dan Mampu Menjawab Tantangan Zaman.</p>
        </div>
    </div>
    <?php if (!empty($announcements)): ?>
    <div class="absolute bottom-0 left-0 w-full z-30 bg-black/40 border-t border-[#C09553]/50 py-2">
        <div class="container mx-auto flex items-center">
            <div class="hidden sm:inline-block bg-[#C09553] text-[#333333] text-sm font-bold px-3 py-1 rounded-md mr-4 flex-shrink-0">Info Penting</div>
            <div class="flex-grow overflow-hidden text-white">
                <marquee onmouseover="this.stop();" onmouseout="this.start();">
                    <?php echo implode(' <span class="text-[#C09553] mx-6">//</span> ', $announcements); ?>
                </marquee>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- ========= HEAD'S WELCOME & INFO CARDS SECTION ========= -->
<section class="bg-[#F7F5F2] py-20 shadow-lg mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-[#1B5E20] mb-4 text-center mb-5">Sambutan Kepala Madrasah </h2>
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Left Column: Head's Welcome & Info Cards -->
            <div class="lg:col-span-1 bg-white p-8 rounded-lg mt-5 shadow-lg flex flex-col justify-between h-full welcome-card">
                <div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-4">Gus Hasby cholili</h3>
                    <div class="prose prose-lg max-w-none text-gray-700">
                        <p><em>Assalamu'alaikum Warahmatullahi Wabarakatuh,</em></p>
                        <p>Segala puji bagi Allah SWT, Tuhan semesta alam, yang telah melimpahkan rahmat dan karunia-Nya kepada kita semua. Shalawat serta salam semoga senantiasa tercurah kepada junjungan kita, Nabi Muhammad SAW, beserta keluarga, sahabat, dan para pengikutnya hingga akhir zaman.</p>
                        <p>Selamat datang di portal digital Lembaga Pengajian Diniah Tafaqquh Fiddin. Kehadiran website ini merupakan salah satu ikhtiar kami untuk membuka jendela informasi yang lebih luas kepada masyarakat tentang kegiatan dan program-program yang kami selenggarakan. Di era digital ini, kami berupaya untuk beradaptasi dan memanfaatkan teknologi sebagai sarana untuk berdakwah dan menyebarkan manfaat.</p>
                        <p>Kami berharap, melalui website ini, jalinan silaturahmi antara lembaga, para wali santri, alumni, dan kaum muslimin secara umum dapat terjalin semakin erat. Kami juga berharap platform ini dapat menjadi sumber informasi yang bermanfaat dan inspirasi bagi siapa saja yang ingin mendalami ajaran Islam.</p>
                        <p>Terima kasih atas kunjungan Anda. Kami sangat terbuka terhadap kritik dan saran yang membangun untuk kemajuan lembaga kita bersama.</p>
                        <p><em>Wassalamu'alaikum Warahmatullahi Wabarakatuh.</em></p>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Logo Tafaqquh Fiddin" class="h-16 mt-6 mx-auto opacity-50">
                </div>
            </div>

            <!-- Right Column: Head's Photo + Info Cards -->
            <div class="lg:col-span-1 flex flex-col space-y-8">
                <div class="mb-8 pimpinan-photo">
                    <img src="<?php echo BASE_URL; ?>assets/images/pimpinan.jpg" alt="Foto Pimpinan" class="w-full rounded-lg shadow-lg">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 info-cards-container">
                    <div class="bg-white/90 backdrop-blur-sm p-6 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center space-x-4 info-card-item hover:border-green-500">
                        <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center rounded-full bg-[#1B5E20]/10 text-[#1B5E20] text-2xl">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Total Santri</h3>
                            <div class="text-3xl font-bold text-[#1B5E20]"><?php echo $total_santri; ?></div>
                        </div>
                    </div>

                    <div class="bg-white/90 backdrop-blur-sm p-6 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center space-x-4 info-card-item hover:border-green-500">
                        <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center rounded-full bg-[#1B5E20]/10 text-[#1B5E20] text-2xl">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Tenaga Pendidik</h3>
                            <div class="text-3xl font-bold text-[#1B5E20]"><?php echo $total_pengajar; ?></div>
                        </div>
                    </div>

                    <!-- Card Jumlah Jenjang -->
                    <div class="bg-white/90 backdrop-blur-sm p-6 rounded-lg shadow-lg border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex items-center space-x-4 info-card-item hover:border-green-500">
                        <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center rounded-full bg-[#1B5E20]/10 text-[#1B5E20] text-2xl">
                            <i class="fas fa-school"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Jumlah Jenjang</h3>
                            <div class="text-3xl font-bold text-[#1B5E20]"><?php echo $jumlah_kelas; ?></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========= LATAR BELAKANG SECTION ============= -->
<section class="bg-white py-20 shadow-lg my-8">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-[#1B5E20] mb-8">Historigrafi madrasah tafaqquh fiddin</h2>
        <div id="video-modal-trigger" class="w-full max-w-2xl mx-auto aspect-video rounded-lg shadow-lg overflow-hidden cursor-pointer relative mb-8">
            <img src="https://img.youtube.com/vi/1VYho4b3QOw/maxresdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                <i class="far fa-play-circle text-white text-6xl"></i>
            </div>
        </div>
        <div>
            <div class="prose prose-lg max-w-none text-gray-700 text-left">
                <p>MADRASAH TAFAQQUH FIDDIN berdiri atas dasar keinginan Majelis Pimpinan Pondok Pesantren Darul Ulum untuk mencetak santri yang mampu menguasai ilmu agama (Tafaqquh Fiddin), menguasai ilmu Al-qur`an, akhlaq, fiqih dan gramatika bahasa arab (ilmu alat).</p>
                <p>Sebelum berdiri Madarasah tafaqquh Fiddin, berdiri madrasah diniyah yang bertempat di SMA DU 1, namun selang beberapa tahun MADIN tersebut dibubarkan karena pengelolaanya kurang maksimal.</p>
                <p>Berangkat dari keinginan tersebut, maka pada tahun 2004 dibentuklah sebuah pengajian tahassus dengan kajian ilmu alat (nahwu-shorrof) dan Ilmu Fiqih, yang diikuti oleh beberapa santri waktu itu belum diberi nana Madrasah Tafaqquh Fiddin sehingga Pada tahun 2006 diberi nama Majelis Tafaqquh Fiddin. Nama majelis Tafaqquh fiddin dianggap kurang relevan dengan kegitan Belajar mengajar sehingga pada tahun 2011 diganti dengan nama Madrasah Tafaqquh Fiddin.</p>
                <p>Seiring denagn berjalannya waktu madrasah tafaqquh fiddin mengalami perkembangan terutama di asrama induk yang awalnya hanya terdiri dua kelas dengan dua jururan (jurusan fiqh dan jurusan nahwu shorf) kemudian pada tahun 2006 dibentuk tingkatan tingkatan (marhalah) yang terdiri dari 5 marhalah yaitu : i`dadiyah, Ula, wutho, ulya dan mumtaz namun belum terpilah antara tingkat SLTA dan SLTP. Adanya pemilahan tingkat SLTA dan SLTP untuk kesenjangan psikis antara siswa tingkat SLTA dan SLTP pada tahun 2013.</p>
                <p>Pada tahun 2007 Madrasah Tafaqquh resmi mendapat izin Operasional dari Departemen Agama (DEPAG), kemudian pada tahun 2010 dilakukan registrasi izin operasional.</p>
            </div>
        </div>
    </div>
</section>

<!-- Video Modal -->
<div id="video-modal" class="hidden fixed inset-0 bg-black/80 z-50 items-center justify-center">
    <div class="relative w-11/12 md:w-3/4 lg:w-1/2">
        <button id="close-video-modal" class="absolute -top-8 right-0 text-white text-2xl">&times;</button>
        <div class="aspect-w-16 aspect-h-9">
            <iframe id="video-iframe" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>
</div>

<!-- ========= LATEST NEWS SECTION (Restored) ========= -->
<section class="bg-white py-20 news-section shadow-lg my-8">
    <div class="container mx-auto px-4">
        <h2 class="text-center text-4xl font-bold text-[#1B5E20] mb-12 relative">
            Berita & Kegiatan Terbaru
            <span class="absolute bottom-[-10px] left-1/2 -translate-x-1/2 w-20 h-1 bg-gradient-to-r from-[#2E7D32] to-[#1B5E20]"></span>
        </h2>
        <div class="relative">
            <button id="scroll-left-btn" class="absolute top-1/2 left-0 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full p-2 shadow-md z-10 cursor-pointer"><i class="fas fa-chevron-left text-[#1B5E20]"></i></button>
            <div id="news-scroll-container" class="flex overflow-x-auto gap-8 pb-8 scroll-smooth" style="user-select: none; cursor: grab;">
                <?php if ($news_result && $news_result->num_rows > 0): ?>
                <?php while($news_row = $news_result->fetch_assoc()): 
                        $preview_konten = substr(strip_tags($news_row['konten']), 0, 100) . '...';
                        $image_path = !empty($news_row['gambar_thumbnail']) 
                                    ? BASE_URL . 'assets/uploads/' . htmlspecialchars($news_row['gambar_thumbnail']) 
                                    : BASE_URL . 'assets/images/default_berita.jpg'; // Fallback image
                    ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 news-item w-full md:w-1/3 flex-shrink-0 flex flex-col">
                    <div class="w-full h-48">
                        <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($news_row['judul']); ?>"
                            class="w-full h-full object-cover" loading="lazy">
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="text-xl font-bold text-[#333333] mb-3">
                            <a href="<?php echo BASE_URL; ?>pages/detail_berita.php?id=<?php echo $news_row['id']; ?>" class="hover:text-[#1B5E20] transition-colors duration-300">
                                <?php echo htmlspecialchars($news_row['judul']); ?>
                            </a>
                        </h3>
                        <p class="text-[#4A4A4A] text-base mb-4 flex-grow"><?php echo htmlspecialchars($preview_konten); ?></p>
                        <a href="<?php echo BASE_URL; ?>pages/detail_berita.php?id=<?php echo $news_row['id']; ?>"
                            class="inline-block bg-[#1B5E20] text-white font-semibold px-5 py-2 rounded-md text-sm self-start hover:bg-[#C09553] hover:text-[#333333] transition-all duration-300">
                            Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="p-6 pt-0 text-sm font-semibold text-[#C09553]">
                        <?php echo date('d F Y', strtotime($news_row['tanggal_post'])); ?>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php else:
                    echo '<p class="text-center text-gray-500 col-span-full">Belum ada berita terbaru untuk ditampilkan.</p>';
                endif; ?>
            </div>
            <button id="scroll-right-btn" class="absolute top-1/2 right-0 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full p-2 shadow-md z-10 cursor-pointer"><i class="fas fa-chevron-right text-[#1B5E20]"></i></button>
        </div>
    </div>
</section>

<section class="bg-[#F7F5F2] py-20 gallery-section shadow-lg my-8">
    <div class="container mx-auto px-4">
        <h2 class="text-center text-4xl font-bold text-[#1B5E20] mb-12 relative">
            Galeri Foto Terbaru
            <span class="absolute bottom-[-10px] left-1/2 -translate-x-1/2 w-20 h-1 bg-gradient-to-r from-[#2E7D32] to-[#1B5E20]"></span>
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php if ($gallery_result && $gallery_result->num_rows > 0): ?>
            <?php while($gallery_row = $gallery_result->fetch_assoc()):
                    $gallery_image_path = BASE_URL . 'assets/uploads/' . htmlspecialchars($gallery_row['path_file']);
                ?>
            <a href="<?php echo $gallery_image_path; ?>" class="group relative block rounded-lg overflow-hidden shadow-md gallery-item" 
                title="<?php echo htmlspecialchars($gallery_row['judul_foto']); ?>">
                <img src="<?php echo $gallery_image_path; ?>" alt="<?php echo htmlspecialchars($gallery_row['judul_foto']); ?>" 
                     class="w-full h-56 object-cover transform group-hover:scale-110 transition-transform duration-500 ease-in-out" loading="lazy">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                    <span class="text-white font-semibold text-base transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                        <?php echo htmlspecialchars($gallery_row['judul_foto']); ?>
                    </span>
                </div>
            </a>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-10">
            <a href="<?php echo BASE_URL; ?>pages/galeri_foto.php" class="inline-block bg-[#1B5E20] text-white font-semibold px-6 py-3 rounded-md hover:bg-[#C09553] hover:text-[#333333] transition-all duration-300">
                Lihat Semua Foto
            </a>
        </div>
        <?php else:
            echo '<p class="text-center text-gray-500">Belum ada foto di galeri.</p>';
        endif; ?>
    </div>
</section>

<!-- ========= TESTIMONIALS SECTION ========= -->
<section class="bg-white py-20 shadow-lg my-8">
    <div class="container mx-auto px-4">
        <h2 class="text-center text-4xl font-bold text-[#1B5E20] mb-12 relative">
            Apa Kata Mereka?
            <span class="absolute bottom-[-10px] left-1/2 -translate-x-1/2 w-20 h-1 bg-gradient-to-r from-[#2E7D32] to-[#1B5E20]"></span>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Testimonial Card 1 -->
            <div class="bg-[#F7F5F2] p-6 rounded-lg shadow-md border border-gray-200 flex flex-col items-center text-center hover:shadow-xl hover:-translate-y-2 hover:scale-105 transition-all duration-300">
                <img src="https://via.placeholder.com/100" alt="Foto Testimoni 1" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border-4 border-[#C09553]">
                <p class="text-gray-700 italic mb-4">"Pendidikan di Tafaqquh Fiddin sangat luar biasa. Anak saya tidak hanya cerdas ilmu agama, tapi juga memiliki akhlak yang mulia."</p>
                <h4 class="font-bold text-[#1B5E20]">- Orang Tua Santri</h4>
                <p class="text-sm text-gray-500">Fulan bin Fulanah</p>
            </div>
            <!-- Testimonial Card 2 -->
            <div class="bg-[#F7F5F2] p-6 rounded-lg shadow-md border border-gray-200 flex flex-col items-center text-center hover:shadow-xl hover:-translate-y-2 hover:scale-105 transition-all duration-300">
                <img src="https://via.placeholder.com/100" alt="Foto Testimoni 2" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border-4 border-[#C09553]">
                <p class="text-gray-700 italic mb-4">"Saya bangga menjadi alumni Tafaqquh Fiddin. Ilmu yang saya dapatkan menjadi bekal berharga dalam kehidupan dan karir saya."</p>
                <h4 class="font-bold text-[#1B5E20]">- Alumni</h4>
                <p class="text-sm text-gray-500">Alumni Berprestasi</p>
            </div>
            <!-- Testimonial Card 3 -->
            <div class="bg-[#F7F5F2] p-6 rounded-lg shadow-md border border-gray-200 flex flex-col items-center text-center hover:shadow-xl hover:-translate-y-2 hover:scale-105 transition-all duration-300">
                <img src="https://via.placeholder.com/100" alt="Foto Testimoni 3" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border-4 border-[#C09553]">
                <p class="text-gray-700 italic mb-4">"Lingkungan belajar yang kondusif dan para pengajar yang berdedikasi tinggi membuat proses belajar mengajar sangat efektif."</p>
                <h4 class="font-bold text-[#1B5E20]">- Pengajar</h4>
                <p class="text-sm text-gray-500">Ustadz/Ustadzah</p>
            </div>
        </div>
    </div>
</section>

<!-- ========= LOKASI KAMI SECTION ========= -->
<section class="bg-white py-20 lokasi-section shadow-lg my-8">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-[#1B5E20] mb-4">Lokasi Kami</h2>
                <p class="text-lg text-[#4A4A4A] mb-1"><strong>Madrasah Tafaqquh Fiddin</strong></p>
                <p class="text-base text-[#4A4A4A]">Jl. Raya Pekanbaru - Bangkinang KM. 70</p>
                <p class="text-base text-[#4A4A4A]">Kecamatan Tambang, Kabupaten Kampar, Riau</p>
            </div>
            <div class="w-full h-64 bg-gray-200 rounded-lg shadow-md overflow-hidden">
                 <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.47963600571!2d101.44474771485664!3d0.472911299691949!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5af9c6b6b6b6b%3A0x3f3b6b6b6b6b6b6b!2sUniversitas%20Riau!5e0!3m2!1sen!2sid!4v1678886400000!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>


<?php
$conn->close();
include_once __DIR__ . '/includes/footer.php';
?>