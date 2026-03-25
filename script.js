document.addEventListener("DOMContentLoaded", () => {
    const slides = document.querySelectorAll('.custom-slide');
    let current = 0;
    let isAnimating = false;

    function moveSlide(index) {
        if (isAnimating) return;
        isAnimating = true;

        const tl = gsap.timeline({ onComplete: () => isAnimating = false });
        const oldSlide = document.querySelector('.custom-slide.active');
        const nextSlide = slides[index];

        if (oldSlide) {
            tl.to(oldSlide, { opacity: 0, duration: 0.6 });
            oldSlide.classList.remove('active');
        }

        nextSlide.classList.add('active');
        tl.fromTo(nextSlide, { opacity: 0 }, { opacity: 1, duration: 0.6 }, "-=0.3");
        
        // Image Slide Animation
        tl.fromTo(nextSlide.querySelector('.slide-visual img'), 
            { scale: 1.4, x: 100 }, 
            { scale: 1, x: 0, duration: 1.2, ease: "power2.out" }, "-=0.5");

        // Text Stagger Animation
        tl.fromTo(nextSlide.querySelectorAll('.content-inner > *'), 
            { y: 40, opacity: 0 }, 
            { y: 0, opacity: 1, stagger: 0.15, duration: 0.8 }, "-=0.8");
    }

    document.getElementById('nextBtn').addEventListener('click', () => {
        current = (current + 1) % slides.length;
        moveSlide(current);
    });

    document.getElementById('prevBtn').addEventListener('click', () => {
        current = (current - 1 + slides.length) % slides.length;
        moveSlide(current);
    });
});

