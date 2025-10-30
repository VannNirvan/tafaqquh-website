document.addEventListener('DOMContentLoaded', function() {

    // --- Hamburger Menu Logic ---
    const hamburger = document.getElementById('hamburgerMenu');
    const navbarMenu = document.getElementById('navbarMenu');
    const dropdownToggles = document.querySelectorAll('.navbar-menu .dropdown-toggle');

    if (hamburger && navbarMenu) {
        hamburger.addEventListener('click', () => {
            navbarMenu.classList.toggle('active');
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

    // --- Intersection Observer for Fade-in and Counter Animations ---
    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Fade-in animation
                if (entry.target.classList.contains('fade-in')) {
                    entry.target.classList.add('fade-in-visible');
                }

                // Statistics counter animation
                if (entry.target.classList.contains('stat-number')) {
                    animateCounter(entry.target);
                }
                
                // Unobserve after animation to save resources
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    // Observe all elements with .fade-in or .stat-number
    document.querySelectorAll('.fade-in, .stat-number').forEach(el => {
        observer.observe(el);
    });

    // --- Animate Counter Function ---
    function animateCounter(element) {
        const target = +element.getAttribute('data-target');
        const duration = 1500; // 1.5 seconds
        const stepTime = Math.abs(Math.floor(duration / target));
        let current = 0;

        const timer = setInterval(() => {
            current += 1;
            element.innerText = current;
            if (current == target) {
                clearInterval(timer);
            }
        }, stepTime);
    }

    // --- Announcement Ticker Logic ---
    // This is mostly handled by CSS animation. This script ensures it pauses on hover.
    const ticker = document.querySelector('.announcement-ticker');
    if(ticker) {
        const wrapper = document.querySelector('.announcement-ticker-wrapper');
        wrapper.addEventListener('mouseenter', () => ticker.style.animationPlayState = 'paused');
        wrapper.addEventListener('mouseleave', () => ticker.style.animationPlayState = 'running');
    }
});
