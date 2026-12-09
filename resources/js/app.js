/* HOTEL REINA — front-end behaviour (no dependencies). */

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Header: turns white once the page is scrolled past 60px (as in the template). */
function initHeader() {
    const header = document.querySelector('[data-header]');
    if (!header) return;
    const update = () => header.classList.toggle('is-scrolled', window.scrollY > 60);
    update();
    window.addEventListener('scroll', update, { passive: true });
}

/* Full-screen menu. */
function initMenu() {
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.getElementById('site-menu');
    if (!toggle || !menu) return;

    const setOpen = (open) => {
        document.body.classList.toggle('menu-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? toggle.dataset.labelClose : toggle.dataset.labelOpen);
        menu.inert = !open;
        if (open) menu.querySelector('a')?.focus({ preventScroll: true });
    };

    menu.inert = true;
    toggle.addEventListener('click', () => setOpen(!document.body.classList.contains('menu-open')));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && document.body.classList.contains('menu-open')) {
            setOpen(false);
            toggle.focus();
        }
    });
    menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setOpen(false)));
}

/* Hero titles: letter by letter, 0.05s apart, each fading in from a blur
   (the template's text effect). Screen readers get the plain text. */
function initSplitChars() {
    if (reduceMotion) return;
    const escape = (t) => t.replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' })[c]);
    document.querySelectorAll('[data-split]').forEach((el) => {
        const text = el.textContent.trim();
        let n = 0;
        const words = text.split(/\s+/).map((word) => {
            const chars = [...word].map((c) => `<span class="split__char" style="animation-delay:${(0.2 + n++ * 0.05).toFixed(2)}s">${escape(c)}</span>`);
            return `<span class="split__word">${chars.join('')}</span>`;
        });
        el.innerHTML = `<span class="visually-hidden">${escape(text)}</span><span aria-hidden="true">${words.join(' ')}</span>`;
    });
}

/* Hero parallax: image and title move down at 0.2 × the scroll. */
function initHeroParallax() {
    const hero = document.querySelector('.hero');
    if (!hero || reduceMotion) return;
    let queued = false;
    const update = () => {
        queued = false;
        const y = window.scrollY;
        if (y > hero.offsetTop + hero.offsetHeight) return;
        hero.style.setProperty('--hero-shift', `${(y * 0.2).toFixed(1)}px`);
    };
    window.addEventListener('scroll', () => {
        if (!queued) { queued = true; requestAnimationFrame(update); }
    }, { passive: true });
    update();
}

/* About timeline: each row fades up when it reaches ~60% of the screen. */
function initReveal() {
    const items = document.querySelectorAll('.timeline__item');
    if (!('IntersectionObserver' in window) || reduceMotion) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -40% 0px' });
    items.forEach((el) => io.observe(el));
}

/* Horizontal carousel with prev/next buttons (home: hotel spaces). */
function initCarousels() {
    document.querySelectorAll('[data-carousel]').forEach((root) => {
        const track = root.querySelector('[data-carousel-track]');
        const prev = root.querySelector('[data-carousel-prev]');
        const next = root.querySelector('[data-carousel-next]');
        if (!track) return;

        const step = () => {
            const slide = track.firstElementChild;
            const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
            return slide ? slide.getBoundingClientRect().width + gap : track.clientWidth;
        };
        const update = () => {
            const max = track.scrollWidth - track.clientWidth - 2;
            if (prev) prev.disabled = track.scrollLeft <= 2;
            if (next) next.disabled = track.scrollLeft >= max;
        };

        prev?.addEventListener('click', () => track.scrollBy({ left: -step() }));
        next?.addEventListener('click', () => track.scrollBy({ left: step() }));
        track.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        update();
    });
}

/* Fading slideshow with dots and arrows, autoplay paused on hover. */
function initSlideshows() {
    document.querySelectorAll('[data-slideshow]').forEach((root) => {
        const slides = [...root.querySelectorAll('.slideshow__slide')];
        const dots = [...root.querySelectorAll('.slideshow__dot')];
        if (slides.length < 2) return;
        let index = 0;
        let timer;

        const go = (i) => {
            index = (i + slides.length) % slides.length;
            slides.forEach((s, n) => s.classList.toggle('is-active', n === index));
            dots.forEach((d, n) => {
                d.classList.toggle('is-active', n === index);
                d.setAttribute('aria-current', n === index ? 'true' : 'false');
            });
        };
        const play = () => {
            if (reduceMotion) return;
            clearInterval(timer);
            timer = setInterval(() => go(index + 1), 5000);
        };

        root.querySelector('[data-slide-prev]')?.addEventListener('click', () => { go(index - 1); play(); });
        root.querySelector('[data-slide-next]')?.addEventListener('click', () => { go(index + 1); play(); });
        dots.forEach((d, n) => d.addEventListener('click', () => { go(n); play(); }));
        root.addEventListener('mouseenter', () => clearInterval(timer));
        root.addEventListener('mouseleave', play);
        play();
    });
}

/* About: gold line that fills as the timeline scrolls past. */
function initTimeline() {
    const timeline = document.querySelector('[data-timeline]');
    if (!timeline) return;
    const update = () => {
        const rect = timeline.getBoundingClientRect();
        const mid = window.innerHeight * 0.6;
        const p = Math.min(1, Math.max(0, (mid - rect.top) / rect.height));
        timeline.style.setProperty('--progress', p.toFixed(4));
    };
    update();
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
}

/* Language switcher (<details>): works without JS; this adds
   closing on Esc, on a click outside and when focus leaves it. */
function initLanguageSwitcher() {
    document.querySelectorAll('[data-lang]').forEach((details) => {
        const summary = details.querySelector('summary');
        document.addEventListener('click', (e) => {
            if (details.open && !details.contains(e.target)) details.open = false;
        });
        details.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && details.open) {
                e.stopPropagation(); // don't also close the full-screen menu
                details.open = false;
                summary.focus();
            }
        });
        details.addEventListener('focusout', (e) => {
            if (details.open && e.relatedTarget && !details.contains(e.relatedTarget)) details.open = false;
        });
    });
}

/* Rooms: tabs (ARIA tablist, arrow keys). Without JS all panels show. */
function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const tabs = [...root.querySelectorAll('[role="tab"]')];
        const select = (tab, focus = false, animate = true) => {
            tabs.forEach((t) => {
                const on = t === tab;
                const panel = document.getElementById(t.getAttribute('aria-controls'));
                if (on && animate && panel.hidden) {
                    panel.classList.remove('is-entering');
                    void panel.offsetWidth; // restart the animation
                    panel.classList.add('is-entering');
                }
                t.setAttribute('aria-selected', on);
                t.tabIndex = on ? 0 : -1;
                panel.hidden = !on;
            });
            if (focus) tab.focus();
        };
        tabs.forEach((tab, i) => {
            tab.addEventListener('click', () => select(tab));
            tab.addEventListener('keydown', (e) => {
                const step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
                if (!step) return;
                e.preventDefault();
                select(tabs[(i + step + tabs.length) % tabs.length], true);
            });
        });
        select(tabs.find((t) => t.getAttribute('aria-selected') === 'true') || tabs[0], false, false);
    });
}

initHeader();
initMenu();
initLanguageSwitcher();
initSplitChars();
initHeroParallax();
initReveal();
initCarousels();
initSlideshows();
initTimeline();
initTabs();
