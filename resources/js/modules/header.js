import { onScroll } from '../utils/motion';

// The header turns white once the page is scrolled past 60px, as in the template.
const SCROLL_THRESHOLD = 60;

export function initHeader() {
    const header = document.querySelector('[data-header]');
    if (!header) return;

    onScroll(() => header.classList.toggle('is-scrolled', window.scrollY > SCROLL_THRESHOLD));
}
