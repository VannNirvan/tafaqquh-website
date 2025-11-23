<?php
$page_title = "Semua Pengumuman";
// Header sudah menyertakan db_connection.php, jadi tidak perlu include lagi.
include_once __DIR__ . '/../includes/header.php'; 
?>

<div class="bg-[#F7F5F2] py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-3xl md:text-4xl font-bold text-[#1B5E20]"><?php echo htmlspecialchars($page_title); ?></h1>
                <p class="mt-4 text-lg text-gray-600">Arsip seluruh pengumuman penting dari lembaga.</p>
            </div>

            <div class="space-y-6">
                <?php
                $sql = "SELECT isi_pengumuman, status FROM pengumuman ORDER BY status ASC, id DESC";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0):
                    while($ann = $result->fetch_assoc()):
                        $isActive = ($ann['status'] === 'aktif');
                ?>
                        <div class="bg-white p-6 rounded-lg shadow-md border-l-4 <?php echo $isActive ? 'border-[#1B5E20]' : 'border-gray-300'; ?>">
                            <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full mb-3 <?php echo $isActive ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                                Status: <?php echo htmlspecialchars(ucfirst($ann['status'])); ?>
                            </span>
                            <div class="text-gray-800">
                                <p><?php echo nl2br(htmlspecialchars($ann['isi_pengumuman'])); ?></p>
                            </div>
                        </div>
                <?php 
                    endwhile;
                else:
                    echo "<div class='bg-white text-center p-12 rounded-lg shadow-md'><p>Belum ada pengumuman yang dibuat.</p></div>";
                endif;
                ?>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>