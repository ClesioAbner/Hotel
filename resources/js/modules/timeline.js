import { onScroll, prefersReducedMotion } from '../utils/motion';

// Rows and the gold line react when they reach 60% of the screen height, as in the template.
const TRIGGER_POINT = 0.6;

export function initTimeline() {
    const timeline = document.querySelector('[data-timeline]');
    if (!timeline) return;

    revealRows(timeline.querySelectorAll('.timeline__item'));
    fillLine(timeline);
}

function revealRows(rows) {
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        rows.forEach((row) => row.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        },
        { rootMargin: `0px 0px -${(1 - TRIGGER_POINT) * 100}% 0px` },
    );

    rows.forEach((row) => observer.observe(row));
}

function fillLine(timeline) {
    const update = () => {
        const { top, height } = timeline.getBoundingClientRect();
        const progress = (window.innerHeight * TRIGGER_POINT - top) / height;
        timeline.style.setProperty('--progress', Math.min(1, Math.max(0, progress)).toFixed(4));
    };

    onScroll(update);
    window.addEventListener('resize', update);
}
