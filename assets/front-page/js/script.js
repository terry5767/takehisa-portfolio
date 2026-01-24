document.addEventListener('DOMContentLoaded', () => {
    // Intersection Observer for fade-in animations
    const observerOptions = {
        threshold: 0.2
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, observerOptions);

    const workItems = document.querySelectorAll('.work-item');
    workItems.forEach(item => {
        observer.observe(item);
    });

    // Parallax Effect
    let scrollY = 0;
    const parallaxImages = document.querySelectorAll('.work-image-wrapper');

    window.addEventListener('scroll', () => {
        scrollY = window.scrollY;
        requestAnimationFrame(updateParallax);
    });

    function updateParallax() {
        parallaxImages.forEach(wrapper => {
            const rect = wrapper.parentElement.getBoundingClientRect();
            const parentHeight = wrapper.parentElement.offsetHeight;
            const windowHeight = window.innerHeight;

            // Only animate if visible in viewport
            if (rect.top < windowHeight && rect.bottom > 0) {
                // Calculate relative position (0 at center of viewport)
                const relativePos = (rect.top + parentHeight/2) - (windowHeight/2);
                
                // Parallax intensity (adjust number to change effect strength)
                const yPos = relativePos * 0.15;
                
                wrapper.style.transform = `translateY(${yPos}px)`;
            }
        });
    }
});
