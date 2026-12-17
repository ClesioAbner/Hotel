import { onScroll, prefersReducedMotion } from '../utils/motion';

// Valores medidos no template original.
const CHAR_DELAY = 0.2;
const CHAR_STAGGER = 0.05;
const PARALLAX_SPEED = 0.2;

const escapeHtml = (text) =>
    text.replace(/[&<>"]/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' })[char]);

// Separa os títulos [data-split] em letras, que aparecem uma a uma a sair de um desfoque.
// As palavras nunca se partem e os leitores de ecrã recebem o texto normal.
export function initHeroTitle() {
    if (prefersReducedMotion) return;

    document.querySelectorAll('[data-split]').forEach((title) => {
        const text = title.textContent.trim();
        let index = 0;

        const words = text.split(/\s+/).map((word) => {
            const chars = [...word].map((char) => {
                const delay = (CHAR_DELAY + index++ * CHAR_STAGGER).toFixed(2);
                return `<span class="split__char" style="animation-delay: ${delay}s">${escapeHtml(char)}</span>`;
            });
            return `<span class="split__word">${chars.join('')}</span>`;
        });

        title.innerHTML = `<span class="visually-hidden">${escapeHtml(text)}</span><span aria-hidden="true">${words.join(' ')}</span>`;
    });
}

// Move a imagem e o título do banner mais devagar do que a página.
export function initHeroParallax() {
    const hero = document.querySelector('.hero');
    if (!hero || prefersReducedMotion) return;

    onScroll(() => {
        const scrolled = window.scrollY;
        if (scrolled > hero.offsetTop + hero.offsetHeight) return;
        hero.style.setProperty('--hero-shift', `${(scrolled * PARALLAX_SPEED).toFixed(1)}px`);
    });
}
