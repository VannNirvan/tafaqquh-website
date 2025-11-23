document.addEventListener('DOMContentLoaded', function() {
    if (typeof gsap !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        // Hero Section Animations
        gsap.from(".hero-carousel", {
            opacity: 0,
            duration: 1.5,
            ease: "power3.out"
        });
        gsap.from(".hero-carousel + .absolute", { // Overlay
            opacity: 0,
            duration: 1.5,
            ease: "power3.out",
            delay: 0.2
        });
        gsap.from(".hero-carousel + .absolute + .relative h1", { // Hero Title
            y: 50,
            opacity: 0,
            duration: 1,
            ease: "power3.out",
            delay: 0.5
        });
        gsap.from(".hero-carousel + .absolute + .relative p", { // Hero Subtitle
            y: 50,
            opacity: 0,
            duration: 1,
            ease: "power3.out",
            delay: 0.7
        });
        gsap.from(".hero-carousel + .absolute + .relative + .absolute", { // Ticker
            y: 20,
            opacity: 0,
            duration: 0.8,
            ease: "power2.out",
            delay: 1
        });


        // Gallery Preview Section Animations
        gsap.from(".gallery-section h2", {
            scrollTrigger: {
                trigger: ".gallery-section",
                start: "top 80%",
                toggleActions: "play none none none"
            },
            y: -50,
            opacity: 0,
            duration: 1,
            ease: "power3.out"
        });
        gsap.from(".gallery-item", {
            scrollTrigger: {
                trigger: ".gallery-section",
                start: "top 70%",
                toggleActions: "play none none none"
            },
            scale: 0.8,
            duration: 0.8,
            stagger: 0.1,
            ease: "back.out(1.7)",
            delay: 0.2
        });

        // Lokasi Kami Section Animations
        gsap.from(".lokasi-section h2", {
            scrollTrigger: {
                trigger: ".lokasi-section",
                start: "top 80%",
                toggleActions: "play none none none"
            },
            x: -50,
            opacity: 0,
            duration: 1,
            ease: "power3.out"
        });
        gsap.from(".lokasi-section p", {
            scrollTrigger: {
                trigger: ".lokasi-section",
                start: "top 75%",
                toggleActions: "play none none none"
            },
            x: -50,
            opacity: 0,
            duration: 1,
            ease: "power3.out",
            stagger: 0.2,
            delay: 0.2
        });
        gsap.from(".lokasi-section .map-placeholder", {
            scrollTrigger: {
                trigger: ".lokasi-section .map-placeholder",
                start: "top 80%",
                toggleActions: "play none none none"
            },
            scale: 0.8,
            opacity: 0,
            duration: 1,
            ease: "back.out(1.7)",
            delay: 0.4
        });
    }
});