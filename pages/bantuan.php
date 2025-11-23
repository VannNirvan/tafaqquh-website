<?php
$page_title = "Bantuan & FAQ";
include_once __DIR__ . '/../includes/header.php';
?>

<div class="bg-[#F7F5F2] py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-3xl md:text-4xl font-bold text-[#1B5E20]"><?php echo htmlspecialchars($page_title); ?></h1>
                <p class="mt-4 text-lg text-gray-600">Temukan jawaban atas pertanyaan yang sering diajukan mengenai lembaga kami.</p>
            </div>

            <div class="space-y-4">
                <details class="group bg-white p-6 rounded-lg shadow-md">
                    <summary class="flex justify-between items-center font-semibold text-lg text-[#1B5E20] cursor-pointer list-none">
                        <span>Bagaimana cara mendaftar sebagai santri baru?</span>
                        <i class="fas fa-chevron-down transform group-open:rotate-180 transition-transform duration-300"></i>
                    </summary>
                    <div class="mt-4 text-gray-700 prose max-w-none">
                        <p>Pendaftaran dapat dilakukan secara online melalui halaman <a href="pendaftaran.php" class="text-[#1B5E20] hover:underline">Pendaftaran</a> atau datang langsung ke kantor sekretariat kami pada jam kerja. Anda perlu mengisi formulir dan melengkapi berkas-berkas yang disyaratkan.</p>
                    </div>
                </details>
                
                <details class="group bg-white p-6 rounded-lg shadow-md">
                    <summary class="flex justify-between items-center font-semibold text-lg text-[#1B5E20] cursor-pointer list-none">
                        <span>Apa saja program pendidikan yang tersedia?</span>
                        <i class="fas fa-chevron-down transform group-open:rotate-180 transition-transform duration-300"></i>
                    </summary>
                    <div class="mt-4 text-gray-700 prose max-w-none">
                        <p>Kami memiliki beberapa jenjang pendidikan, yaitu I'datz (Persiapan Bahasa), Ula (Dasar), Wustho (Menengah), dan Ulya (Lanjutan). Detail mengenai kurikulum setiap jenjang dapat dilihat di bagian Akademik.</p>
                    </div>
                </details>

                <details class="group bg-white p-6 rounded-lg shadow-md">
                    <summary class="flex justify-between items-center font-semibold text-lg text-[#1B5E20] cursor-pointer list-none">
                        <span>Apakah santri diwajibkan untuk mukim (tinggal di asrama)?</span>
                        <i class="fas fa-chevron-down transform group-open:rotate-180 transition-transform duration-300"></i>
                    </summary>
                    <div class="mt-4 text-gray-700 prose max-w-none">
                        <p>Ya, seluruh santri diwajibkan untuk tinggal di asrama yang telah kami sediakan untuk menciptakan lingkungan belajar yang kondusif dan terkontrol selama 24 jam.</p>
                    </div>
                </details>

                <details class="group bg-white p-6 rounded-lg shadow-md">
                    <summary class="flex justify-between items-center font-semibold text-lg text-[#1B5E20] cursor-pointer list-none">
                        <span>Bagaimana cara menghubungi pihak lembaga?</span>
                        <i class="fas fa-chevron-down transform group-open:rotate-180 transition-transform duration-300"></i>
                    </summary>
                    <div class="mt-4 text-gray-700 prose max-w-none">
                        <p>Anda dapat menghubungi kami melalui telepon di (021) 123-4567 atau mengirim email ke info@tafaqquhfiddin.sch.id. Informasi kontak lengkap tersedia di bagian bawah (footer) website ini.</p>
                    </div>
                </details>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
