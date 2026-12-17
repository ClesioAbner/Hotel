import { prefersReducedMotion } from '../utils/motion';

const AUTOPLAY_INTERVAL = 5000;

// Galeria com setas e pontos. Avança sozinha e pára enquanto o rato está por cima.
export function initSlideshows() {
    document.querySelectorAll('[data-slideshow]').forEach((root) => {
        const slides = [...root.querySelectorAll('.slideshow__slide')];
        const dots = [...root.querySelectorAll('.slideshow__dot')];
        if (slides.length < 2) return;

        let current = 0;
        let timer;

        const show = (index) => {
            current = (index + slides.length) % slides.length;
            slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
            dots.forEach((dot, i) => {
                dot.classList.toggle('is-active', i === current);
                dot.setAttribute('aria-current', String(i === current));
            });
        };

        const play = () => {
            if (prefersReducedMotion) return;
            clearInterval(timer);
            timer = setInterval(() => show(current + 1), AUTOPLAY_INTERVAL);
        };

        const showAndRestart = (index) => {
            show(index);
            play();
        };

        root.querySelector('[data-slide-prev]')?.addEventListener('click', () => showAndRestart(current - 1));
        root.querySelector('[data-slide-next]')?.addEventListener('click', () => showAndRestart(current + 1));
        dots.forEach((dot, i) => dot.addEventListener('click', () => showAndRestart(i)));
        root.addEventListener('mouseenter', () => clearInterval(timer));
        root.addEventListener('mouseleave', play);
        play();
    });
}
