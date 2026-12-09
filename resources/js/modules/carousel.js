// Horizontal scroll-snap carousel with previous/next buttons.
export function initCarousels() {
    document.querySelectorAll('[data-carousel]').forEach((root) => {
        const track = root.querySelector('[data-carousel-track]');
        const prev = root.querySelector('[data-carousel-prev]');
        const next = root.querySelector('[data-carousel-next]');
        if (!track) return;

        const step = () => {
            const slide = track.firstElementChild;
            const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
            return slide ? slide.getBoundingClientRect().width + gap : track.clientWidth;
        };

        // A 2px tolerance absorbs sub-pixel rounding at both ends.
        const updateButtons = () => {
            const end = track.scrollWidth - track.clientWidth - 2;
            if (prev) prev.disabled = track.scrollLeft <= 2;
            if (next) next.disabled = track.scrollLeft >= end;
        };

        prev?.addEventListener('click', () => track.scrollBy({ left: -step() }));
        next?.addEventListener('click', () => track.scrollBy({ left: step() }));
        track.addEventListener('scroll', updateButtons, { passive: true });
        window.addEventListener('resize', updateButtons);
        updateButtons();
    });
}
