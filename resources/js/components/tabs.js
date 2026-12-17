// Separadores acessíveis, que também se percorrem com as setas do teclado.
// Sem JavaScript, todos os painéis ficam visíveis.
export function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const tabs = [...root.querySelectorAll('[role="tab"]')];
        const panelOf = (tab) => document.getElementById(tab.getAttribute('aria-controls'));

        const select = (selected, { focus = false, animate = true } = {}) => {
            tabs.forEach((tab) => {
                const isSelected = tab === selected;
                const panel = panelOf(tab);

                if (isSelected && animate && panel.hidden) replayEnterAnimation(panel);

                tab.setAttribute('aria-selected', String(isSelected));
                tab.tabIndex = isSelected ? 0 : -1;
                panel.hidden = !isSelected;
            });

            if (focus) selected.focus();
        };

        tabs.forEach((tab, i) => {
            tab.addEventListener('click', () => select(tab));
            tab.addEventListener('keydown', (event) => {
                const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
                if (!step) return;
                event.preventDefault();
                select(tabs[(i + step + tabs.length) % tabs.length], { focus: true });
            });
        });

        const initial = tabs.find((tab) => tab.getAttribute('aria-selected') === 'true') ?? tabs[0];
        select(initial, { animate: false });
    });
}

function replayEnterAnimation(panel) {
    panel.classList.remove('is-entering');
    // Ler uma medida obriga o navegador a redesenhar, e a animação recomeça do início.
    void panel.offsetWidth;
    panel.classList.add('is-entering');
}
