export const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Executa a função uma vez logo no início e, ao rolar, no máximo uma vez por imagem do ecrã.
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
