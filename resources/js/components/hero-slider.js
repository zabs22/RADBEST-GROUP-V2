/* =====================================================================
   Hero sector slider (Romina-style crossfade) — resources/js/components/hero-slider.js
   Smoothly crossfades between the 3 core sectors with progress tracking.
   ===================================================================== */
export function initHeroSlider() {
    const slider = document.querySelector('[data-hero-slider]');
    if (!slider) return;

    const slides = Array.from(slider.querySelectorAll('.hero-slide'));
    if (slides.length <= 1) return;

    const prevBtn = slider.querySelector('[data-slide-prev]');
    const nextBtn = slider.querySelector('[data-slide-next]');
    const counterEl = slider.querySelector('[data-slide-counter]');
    const progressFill = slider.querySelector('[data-slide-progress-fill]');
    const dots = Array.from(slider.querySelectorAll('[data-slide-dot]'));

    const DURATION = 6500;
    let currentIndex = 0;
    let timer = null;
    let startTime = 0;
    let progressAnim = null;

    function formatNumber(num) {
        return num < 10 ? `0${num}` : `${num}`;
    }

    function updateCounter(index) {
        if (counterEl) {
            counterEl.textContent = `${formatNumber(index + 1)} / ${formatNumber(slides.length)}`;
        }
    }

    function animateProgress() {
        if (!progressFill) return;
        progressFill.style.transition = 'none';
        progressFill.style.width = '0%';
        // Force reflow
        void progressFill.offsetWidth;
        progressFill.style.transition = `width ${DURATION}ms linear`;
        progressFill.style.width = '100%';
    }

    function showSlide(index) {
        if (index < 0) index = slides.length - 1;
        if (index >= slides.length) index = 0;

        slides.forEach((slide, i) => {
            const isActive = i === index;
            slide.classList.toggle('active', isActive);
            slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        });

        dots.forEach((dot, i) => {
            const isActive = i === index;
            dot.classList.toggle('active', isActive);
            dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        currentIndex = index;
        updateCounter(currentIndex);
        resetAutoAdvance();
    }

    function nextSlide() {
        showSlide(currentIndex + 1);
    }

    function prevSlide() {
        showSlide(currentIndex - 1);
    }

    function resetAutoAdvance() {
        clearTimeout(timer);
        animateProgress();
        timer = setTimeout(() => {
            nextSlide();
        }, DURATION);
    }

    if (nextBtn) nextBtn.addEventListener('click', nextSlide);
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => showSlide(i));
    });

    // Pause on hover
    slider.addEventListener('mouseenter', () => {
        clearTimeout(timer);
        if (progressFill) {
            const computedWidth = window.getComputedStyle(progressFill).width;
            progressFill.style.transition = 'none';
            progressFill.style.width = computedWidth;
        }
    });

    slider.addEventListener('mouseleave', () => {
        resetAutoAdvance();
    });

    // Keyboard navigation
    slider.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') nextSlide();
        if (e.key === 'ArrowLeft') prevSlide();
    });

    // Initial state
    showSlide(0);
}
