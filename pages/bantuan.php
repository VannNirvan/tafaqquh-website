<?php
$page_title = "Bantuan & FAQ";
include_once __DIR__ . '/../includes/header.php';
?>

<div class="container page-content">
    <h1 class="page-title"><?php echo htmlspecialchars($page_title); ?></h1>
    <p>Temukan jawaban atas pertanyaan yang sering diajukan mengenai lembaga kami.</p>

    <div class="faq-container">
        <div class="faq-item">
            <button class="faq-question">
                <span>Bagaimana cara mendaftar sebagai santri baru?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Pendaftaran dapat dilakukan secara online melalui halaman <a href="pendaftaran.php">Pendaftaran</a> atau datang langsung ke kantor sekretariat kami pada jam kerja. Anda perlu mengisi formulir dan melengkapi berkas-berkas yang disyaratkan.</p>
            </div>
        </div>
        
        <div class="faq-item">
            <button class="faq-question">
                <span>Apa saja program pendidikan yang tersedia?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Kami memiliki beberapa jenjang pendidikan, yaitu I'datz (Persiapan Bahasa), Ula (Dasar), Wustho (Menengah), dan Ulya (Lanjutan). Detail mengenai kurikulum setiap jenjang dapat dilihat di bagian Akademik.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                <span>Apakah santri diwajibkan untuk mukim (tinggal di asrama)?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Ya, seluruh santri diwajibkan untuk tinggal di asrama yang telah kami sediakan untuk menciptakan lingkungan belajar yang kondusif dan terkontrol selama 24 jam.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                <span>Bagaimana cara menghubungi pihak lembaga?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="faq-answer">
                <p>Anda dapat menghubungi kami melalui telepon di (021) 123-4567 atau mengirim email ke info@tafaqquhfiddin.sch.id. Informasi kontak lengkap tersedia di bagian bawah (footer) website ini.</p>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
