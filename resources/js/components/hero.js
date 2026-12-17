import { onScroll, prefersReducedMotion } from '../utils/motion';

// Valores medidos no template original.
const CHAR_DELAY = 0.2;
const CHAR_STAGGER = 0.05;
const PARALLAX_SPEED = 0.2;

const createSpan = (className, ...children) => {
    const span = document.createElement('span');
    span.className = className;
    span.append(...children);
    return span;
};

// Separa os títulos [data-split] em letras, que aparecem uma a uma a sair de um desfoque.
// As palavras nunca se partem e os leitores de ecrã recebem o texto normal.
export function initHeroTitle() {
    if (prefersReducedMotion) return;

    document.querySelectorAll('[data-split]').forEach((title) => {
        const text = title.textContent.trim();
        let index = 0;

        const words = text.split(/\s+/).flatMap((word, i) => {
            const chars = [...word].map((char) => {
                const span = createSpan('split__char', char);
                span.style.animationDelay = `${(CHAR_DELAY + index++ * CHAR_STAGGER).toFixed(2)}s`;
                return span;
            });
            const wordSpan = createSpan('split__word', ...chars);
            return i === 0 ? [wordSpan] : [' ', wordSpan];
        });

        const animated = createSpan('', ...words);
        animated.setAttribute('aria-hidden', 'true');
        title.replaceChildren(createSpan('visually-hidden', text), animated);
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
