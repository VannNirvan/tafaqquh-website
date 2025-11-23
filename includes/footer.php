<?php
// File: includes/footer.php
?>

</main> <!-- .main-content -->

<footer class="bg-[#333333] text-gray-300 pt-16 pb-8 border-t-4 border-[#1B5E20]">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12 text-sm">
            
            <!-- About Section -->
            <div class="footer-section about">
                <h3 class="text-lg font-semibold text-[#C09553] mb-4">Tafaqquh Fiddin</h3>
                <p class="text-gray-400 mb-4">Lembaga Pengajian Diniah Tafaqquh Fiddin berkomitmen untuk mencetak generasi Qur'ani yang berakhlak mulia, cerdas, dan mampu menjawab tantangan zaman.</p>
                <div class="flex space-x-4">
                    <a href="#" aria-label="Facebook" target="_blank" class="hover:text-[#C09553] hover:-translate-y-1 transition-all duration-300 text-xl"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter" target="_blank" class="hover:text-[#C09553] hover:-translate-y-1 transition-all duration-300 text-xl"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Instagram" target="_blank" class="hover:text-[#C09553] hover:-translate-y-1 transition-all duration-300 text-xl"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube" target="_blank" class="hover:text-[#C09553] hover:-translate-y-1 transition-all duration-300 text-xl"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links Section -->
            <div class="footer-section links">
                <h3 class="text-lg font-semibold text-[#C09553] mb-4">Tautan Cepat</h3>
                <ul class="space-y-2">
                    <li><a href="<?php echo BASE_URL; ?>pages/sejarah.php" class="hover:text-white hover:pl-2 transition-all duration-300">Sejarah</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/visi_misi.php" class="hover:text-white hover:pl-2 transition-all duration-300">Visi & Misi</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/pendaftaran.php" class="hover:text-white hover:pl-2 transition-all duration-300">Pendaftaran</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/berita.php" class="hover:text-white hover:pl-2 transition-all duration-300">Berita</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/agenda.php" class="hover:text-white hover:pl-2 transition-all duration-300">Agenda</a></li>
                </ul>
            </div>

            <!-- Contact Section -->
            <div class="footer-section contact">
                <h3 class="text-lg font-semibold text-[#C09553] mb-4">Kontak Kami</h3>
                <ul class="space-y-3 text-gray-400">
                    <li class="flex items-start"><i class="fas fa-map-marker-alt text-[#C09553] mt-1 mr-3 w-4 text-center"></i> <span>Jl. Pesantren No. 123, Kota Santri, Indonesia</span></li>
                    <li class="flex items-center"><i class="fas fa-phone text-[#C09553] mr-3 w-4 text-center"></i> <span>(021) 123-4567</span></li>
                    <li class="flex items-center"><i class="fas fa-envelope text-[#C09553] mr-3 w-4 text-center"></i> <span>info@tafaqquhfiddin.sch.id</span></li>
                </ul>
            </div>
        </div>

        <div class="text-center text-gray-500 pt-8 border-t border-gray-700 text-xs">
            &copy; <?php echo date("Y"); ?> Tafaqquh Fiddin | Dirancang dengan ❤️️ untuk kemajuan umat.
        </div>
    </div>
</footer>

<!-- Lightbox Modal -->
<div id="lightbox-modal" class="hidden fixed inset-0 bg-black/80 z-50 items-center justify-center">
    <button id="close-lightbox" class="absolute top-4 right-4 text-white text-3xl">&times;</button>
    <img id="lightbox-image" src="" alt="Lightbox Image" class="max-w-full max-h-full">
</div>

<!-- jQuery and Slick Carousel for Hero Slider -->
<script type="text/javascript" src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-migrate-3.4.1.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<!-- GSAP for Animations -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/ScrollTrigger.min.js"></script>

<script>
$(document).ready(function() {
    console.log("Script loaded and document ready.");

    // --- Hamburger Menu Logic ---
    const hamburger = document.getElementById('hamburgerMenu');
    const navbarMenu = document.getElementById('navbarMenu');
    const dropdownToggles = document.querySelectorAll('.navbar-menu .dropdown-toggle');

    if (hamburger && navbarMenu) {
        hamburger.addEventListener('click', () => {
            console.log('Before toggle:', navbarMenu.className);
            navbarMenu.classList.toggle('hidden');
            console.log('After toggle:', navbarMenu.className);

            // Ganti ikon hamburger menjadi X dan sebaliknya
            const icon = hamburger.querySelector('i');
            if (icon.classList.contains('fa-bars')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }

    // --- Mobile Dropdown Logic ---
    if (window.innerWidth <= 992) {
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', (e) => {
                e.preventDefault();
                const parent = toggle.parentElement;
                parent.classList.toggle('open');
            });
        });
    }

    // --- Hero Carousel ---
    if ($('.hero-carousel').length) {
        console.log("Hero carousel element found.");
        $('.hero-carousel').slick({
            dots: false,
            arrows: false,
            infinite: true,
            speed: 1000,
            fade: true,
            cssEase: 'linear',
            autoplay: true,
            autoplaySpeed: 5000,
        });
        console.log("Slick carousel initialized.");
    }

    // --- Video Modal ---
    const videoModal = $('#video-modal');
    const videoIframe = $('#video-iframe');
    const videoUrl = 'https://www.youtube.com/embed/1VYho4b3QOw';

    $('#video-modal-trigger').on('click', function() {
        videoIframe.attr('src', videoUrl + '?autoplay=1');
        videoModal.removeClass('hidden').addClass('flex');
    });

    $('#close-video-modal, #video-modal').on('click', function(e) {
        if (e.target === this) {
            videoIframe.attr('src', '');
            videoModal.removeClass('flex').addClass('hidden');
        }
    });

    // --- Lightbox Modal ---
    const lightboxModal = $('#lightbox-modal');
    const lightboxImage = $('#lightbox-image');

    $('.gallery-item').on('click', function(e) {
        e.preventDefault();
        const imageUrl = $(this).attr('href');
        lightboxImage.attr('src', imageUrl);
        lightboxModal.removeClass('hidden').addClass('flex');
    });

    $('#close-lightbox, #lightbox-modal').on('click', function(e) {
        if (e.target === this) {
            lightboxImage.attr('src', '');
            lightboxModal.removeClass('flex').addClass('hidden');
        }
    });
    
    // --- Draggable News Scroll ---
    const newsContainer = document.getElementById('news-scroll-container');

    if (newsContainer) {
        let isDown = false;
        let startX;
        let scrollLeft;

        newsContainer.addEventListener('mousedown', (e) => {
            isDown = true;
            newsContainer.classList.add('active-drag'); // Optional: add a class for styling while dragging
            startX = e.pageX - newsContainer.offsetLeft;
            scrollLeft = newsContainer.scrollLeft;
        });

        newsContainer.addEventListener('mouseleave', () => {
            isDown = false;
            newsContainer.classList.remove('active-drag');
        });

        newsContainer.addEventListener('mouseup', () => {
            isDown = false;
            newsContainer.classList.remove('active-drag');
        });

        newsContainer.addEventListener('mousemove', (e) => {
            if (!isDown) return; // stop the fn from running
            e.preventDefault();
            const x = e.pageX - newsContainer.offsetLeft;
            const walk = (x - startX) * 2; //scroll-fast
            newsContainer.scrollLeft = scrollLeft - walk;
        });

        // For touch devices
        newsContainer.addEventListener('touchstart', (e) => {
            isDown = true;
            startX = e.touches[0].pageX - newsContainer.offsetLeft;
            scrollLeft = newsContainer.scrollLeft;
        });

        newsContainer.addEventListener('touchend', () => {
            isDown = false;
        });

        newsContainer.addEventListener('touchmove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.touches[0].pageX - newsContainer.offsetLeft;
            const walk = (x - startX) * 2;
            newsContainer.scrollLeft = scrollLeft - walk;
        });
    }

    // --- News Scroll Buttons ---
    const scrollLeftBtn = document.getElementById('scroll-left-btn');
    const scrollRightBtn = document.getElementById('scroll-right-btn');

    if (newsContainer && scrollLeftBtn && scrollRightBtn) {
        scrollLeftBtn.addEventListener('click', () => {
            newsContainer.scrollBy({
                left: -300,
                behavior: 'smooth'
            });
        });

        scrollRightBtn.addEventListener('click', () => {
            newsContainer.scrollBy({
                left: 300,
                behavior: 'smooth'
            });
        });
    }
});
</script>

</body>
</html>