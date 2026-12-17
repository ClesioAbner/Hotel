import { onScroll } from '../utils/motion';

// O cabeçalho fica branco depois de rolar 60px, como no template.
const SCROLL_THRESHOLD = 60;

export function initHeader() {
    const header = document.querySelector('[data-header]');
    if (!header) return;

    onScroll(() => header.classList.toggle('is-scrolled', window.scrollY > SCROLL_THRESHOLD));
}
