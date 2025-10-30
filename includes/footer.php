<?php
// File: includes/footer.php
?>

</main> <!-- .main-content -->

<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section about">
                <h3 class="footer-title">Tafaqquh Fiddin</h3>
                <p>Lembaga Pengajian Diniah Tafaqquh Fiddin berkomitmen untuk mencetak generasi Qur'ani yang berakhlak mulia, cerdas, dan mampu menjawab tantangan zaman.</p>
                <div class="social-icons">
                    <a href="#" aria-label="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Instagram" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-section links">
                <h3 class="footer-title">Tautan Cepat</h3>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>pages/sejarah.php">Sejarah</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/visi_misi.php">Visi & Misi</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/pendaftaran.php">Pendaftaran</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/berita.php">Berita</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/agenda.php">Agenda</a></li>
                </ul>
            </div>

            <div class="footer-section contact">
                <h3 class="footer-title">Kontak Kami</h3>
                <ul>
                    <li><p><i class="fas fa-map-marker-alt"></i> Jl. Pesantren No. 123, Kota Santri, Indonesia</p></li>
                    <li><p><i class="fas fa-phone"></i> (021) 123-4567</p></li>
                    <li><p><i class="fas fa-envelope"></i> info@tafaqquhfiddin.sch.id</p></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; <?php echo date("Y"); ?> Tafaqquh Fiddin | Dirancang dengan ❤️️ untuk kemajuan umat.
        </div>
    </div>
</footer>

<!-- JavaScript -->
<script>
    // --- Mobile Menu Toggle ---
    const hamburger = document.getElementById('hamburgerMenu');
    const navbarMenu = document.getElementById('navbarMenu');
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

    hamburger.addEventListener('click', () => {
        navbarMenu.classList.toggle('active');
    });

    // --- Dropdown Toggle for Mobile ---
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                e.preventDefault();
                const dropdown = toggle.parentElement;
                dropdown.classList.toggle('open');
            }
        });
    });

</script>


<!-- Main JS File -->
<script src="<?php echo BASE_URL; ?>assets/js/script.js?v=<?php echo time(); ?>"></script>

<!-- jQuery and Slick Carousel for Hero Slider -->
<script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
</body>
</html>