// The switcher is a <details> element and works without JavaScript.
// This only adds closing it with Escape, a click outside or when focus leaves it.
export function initLanguageSwitcher() {
    document.querySelectorAll('[data-lang]').forEach((details) => {
        const summary = details.querySelector('summary');

        document.addEventListener('click', (event) => {
            if (details.open && !details.contains(event.target)) details.open = false;
        });

        details.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || !details.open) return;
            // Keep the full-screen menu open: Escape only closes the switcher.
            event.stopPropagation();
            details.open = false;
            summary.focus();
        });

        details.addEventListener('focusout', (event) => {
            if (details.open && event.relatedTarget && !details.contains(event.relatedTarget)) details.open = false;
        });
    });
}
