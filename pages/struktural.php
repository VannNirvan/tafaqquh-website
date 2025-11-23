<?php
$page_title = "Struktural Anggota";
include_once __DIR__ . '/../includes/header.php';
?>

<div class="bg-[#F7F5F2] py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto bg-white p-8 md:p-12 rounded-lg shadow-lg">
            <h1 class="text-3xl md:text-4xl font-bold text-[#1B5E20] mb-6 border-b-2 border-[#C09553] pb-4"><?php echo htmlspecialchars($page_title); ?></h1>
            <div class="prose prose-lg max-w-none mb-12">
                <p>Berikut adalah susunan kepengurusan Lembaga Pengajian Diniah Tafaqquh Fiddin periode 2024-2029.</p>
            </div>
            
            <div class="space-y-8 text-center">
                <!-- Pimpinan Level -->
                <div class="">
                    <div class="max-w-md mx-auto bg-gray-50 p-6 rounded-lg shadow-lg border-l-4 border-[#C09553]">
                        <strong class="block text-xl font-bold text-[#1B5E20]">Pimpinan Lembaga</strong>
                        <span class="text-lg text-gray-700">KH. Abdullah Karim</span>
                    </div>
                </div>

                <!-- Yayasan Level -->
                <div class="">
                    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md border-l-4 border-[#1B5E20]">
                        <strong class="block text-lg font-semibold text-[#1B5E20]">Ketua Yayasan</strong>
                        <span class="text-gray-600">H. Muhammad Ridwan, Lc., M.A.</span>
                    </div>
                </div>

                <!-- Bidang Level -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4">
                    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-[#1B5E20]">
                        <strong class="block text-lg font-semibold text-[#1B5E20]">Kepala Bidang Pendidikan</strong>
                        <span class="text-gray-600">Ustadz Ahmad Fauzi, S.Pd.I.</span>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-[#1B5E20]">
                        <strong class="block text-lg font-semibold text-[#1B5E20]">Kepala Bidang Kesantrian</strong>
                        <span class="text-gray-600">Ustadz Sulaiman Al-Hafidz</span>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-[#1B5E20]">
                        <strong class="block text-lg font-semibold text-[#1B5E20]">Kepala Bidang Sarana & Prasarana</strong>
                        <span class="text-gray-600">Bapak Abdul Ghofur</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
