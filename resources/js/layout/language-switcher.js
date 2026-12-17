// O seletor é um elemento <details> e funciona sem JavaScript.
// Este código só o fecha com Escape, com um clique fora ou quando o foco sai.
export function initLanguageSwitcher() {
    document.querySelectorAll('[data-lang]').forEach((details) => {
        const summary = details.querySelector('summary');

        document.addEventListener('click', (event) => {
            if (details.open && !details.contains(event.target)) details.open = false;
        });

        details.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || !details.open) return;
            // O Escape fecha só o seletor; o menu de ecrã inteiro continua aberto.
            event.stopPropagation();
            details.open = false;
            summary.focus();
        });

        details.addEventListener('focusout', (event) => {
            if (details.open && event.relatedTarget && !details.contains(event.relatedTarget)) details.open = false;
        });
    });
}
