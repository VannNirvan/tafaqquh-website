<?php
$page_title = "Visi dan Misi";
include_once __DIR__ . '/../includes/header.php';
?>

<div class="bg-[#F7F5F2] py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto bg-white p-8 md:p-12 rounded-lg shadow-lg">
            <h1 class="text-3xl md:text-4xl font-bold text-[#1B5E20] mb-6 border-b-2 border-[#C09553] pb-4"><?php echo htmlspecialchars($page_title); ?></h1>
            <div class="prose prose-lg max-w-none text-gray-700">
                <h2>Visi</h2>
                <blockquote>
                    <p>"Menjadi lembaga pendidikan Islam terdepan dalam mencetak generasi Qur'ani yang faqih fiddin (paham mendalam tentang agama), berakhlakul karimah, dan mampu berkontribusi positif bagi peradaban."</p>
                </blockquote>

                <h2>Misi</h2>
                <ul>
                    <li>Menyelenggarakan pendidikan dan pengajaran ilmu-ilmu keislaman secara komprehensif yang bersumber dari Al-Quran dan As-Sunnah dengan pemahaman salafus shalih.</li>
                    <li>Membina santri untuk memiliki hafalan Al-Quran yang kuat serta pemahaman yang mendalam terhadap isinya.</li>
                    <li>Mengembangkan lingkungan belajar yang islami untuk membentuk karakter santri yang jujur, disiplin, mandiri, dan bertanggung jawab.</li>
                    <li>Melatih santri untuk memiliki kemampuan berdakwah dan menjadi teladan di tengah masyarakat.</li>
                    <li>Mengintegrasikan teknologi informasi secara bijak untuk menunjang efektivitas proses belajar mengajar dan dakwah.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
