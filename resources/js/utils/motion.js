export const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Runs the callback at most once per frame while the page scrolls, and once right away.
export function onScroll(callback) {
    let queued = false;

    window.addEventListener(
        'scroll',
        () => {
            if (queued) return;
            queued = true;
            requestAnimationFrame(() => {
                queued = false;
                callback();
            });
        },
        { passive: true },
    );

    callback();
}
