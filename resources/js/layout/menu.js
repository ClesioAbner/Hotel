export function initMenu() {
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.getElementById('site-menu');
    if (!toggle || !menu) return;

    const isOpen = () => document.body.classList.contains('menu-open');

    const setOpen = (open) => {
        document.body.classList.toggle('menu-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? toggle.dataset.labelClose : toggle.dataset.labelOpen);
        menu.inert = !open;

        if (open) menu.querySelector('a')?.focus({ preventScroll: true });
    };

    // Posição de cada link. O CSS usa-a para os mostrar um a um.
    menu.querySelectorAll('.site-menu__nav li').forEach((item, i) => item.style.setProperty('--i', i));

    menu.inert = true;
    toggle.addEventListener('click', () => setOpen(!isOpen()));
    menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !isOpen()) return;
        setOpen(false);
        toggle.focus();
    });
}
