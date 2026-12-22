/* IMR Digital — interactions du site (JavaScript natif, sans dépendance) */
(() => {
    'use strict';

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* En-tête : ombre au défilement ------------------------------------- */
    const header = document.querySelector('[data-header]');
    if (header) {
        const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* Menu mobile -------------------------------------------------------- */
    const menu = document.querySelector('[data-mobile-menu]');
    const toggle = document.querySelector('[data-menu-toggle]');
    if (menu && toggle) {
        const close = () => {
            menu.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('is-locked');
            toggle.focus();
        };
        toggle.addEventListener('click', () => {
            menu.hidden = false;
            toggle.setAttribute('aria-expanded', 'true');
            document.body.classList.add('is-locked');
            menu.querySelector('a, button')?.focus();
        });
        menu.querySelectorAll('[data-menu-close]').forEach((el) => el.addEventListener('click', close));
        menu.addEventListener('click', (event) => { if (event.target === menu) close(); });
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && !menu.hidden) close(); });
    }

    /* Dessins au trait (Distri, DocuCore) : chargés à l'approche ---------- */
    const figures = document.querySelectorAll('[data-figure]');
    if (figures.length && 'IntersectionObserver' in window) {
        const figureObserver = new IntersectionObserver((entries) => {
            entries.filter((entry) => entry.isIntersecting).forEach(({ target }) => {
                figureObserver.unobserve(target);
                import(target.dataset.figureSrc)
                    .then((module) => module[target.dataset.figure](target, { label: target.dataset.figureLabel, theme: 'dark', intensity: 0.6 }))
                    .catch(() => target.remove());
            });
        }, { rootMargin: '300px 0px' });
        figures.forEach((el) => figureObserver.observe(el));
    }

    /* Surligneur : le trait se dessine quand le titre arrive à l'écran ---- */
    const surlignes = document.querySelectorAll('[data-surligne]');
    if ('IntersectionObserver' in window && !reduceMotion) {
        const surligneObserver = new IntersectionObserver((entries) => {
            entries.filter((entry) => entry.isIntersecting).forEach(({ target }) => {
                surligneObserver.unobserve(target);
                target.classList.add('is-drawn');
            });
        }, { threshold: 0.6 });
        surlignes.forEach((el) => surligneObserver.observe(el));
    } else {
        surlignes.forEach((el) => el.classList.add('is-drawn'));
    }

    /* Compteurs animés (data-count="120" data-suffix="+") ---------------- */
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length && 'IntersectionObserver' in window && !reduceMotion) {
        const animate = (el) => {
            const target = parseFloat(el.dataset.count);
            const decimals = (el.dataset.count.split('.')[1] || '').length;
            const duration = 1400;
            const start = performance.now();
            const step = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = (target * eased).toLocaleString('fr-FR', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
                if (progress < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animate(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.6 });
        counters.forEach((el) => observer.observe(el));
    }

    /* Onglets (modules des logiciels) ----------------------------------- */
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const tabs = [...root.querySelectorAll('[role="tab"]')];
        const panels = [...root.querySelectorAll('[role="tabpanel"]')];
        const select = (tab) => {
            tabs.forEach((t) => {
                const active = t === tab;
                t.setAttribute('aria-selected', String(active));
                t.tabIndex = active ? 0 : -1;
            });
            panels.forEach((panel) => { panel.hidden = panel.id !== tab.getAttribute('aria-controls'); });
        };
        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => select(tab));
            tab.addEventListener('keydown', (event) => {
                const keys = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 };
                if (!(event.key in keys)) return;
                event.preventDefault();
                const next = tabs[(index + keys[event.key] + tabs.length) % tabs.length];
                next.focus();
                select(next);
            });
        });
    });

    /* Sous-navigation des landing pages : section active ----------------- */
    const subnav = document.querySelector('[data-subnav]');
    if (subnav && 'IntersectionObserver' in window) {
        const links = [...subnav.querySelectorAll('a[href^="#"]')];
        const sections = links.map((link) => document.querySelector(link.getAttribute('href'))).filter(Boolean);
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                links.forEach((link) => link.classList.toggle('is-active', link.getAttribute('href') === `#${entry.target.id}`));
                // Défilement horizontal de la barre uniquement : ne jamais toucher au défilement de la page.
                const active = subnav.querySelector('.is-active');
                const strip = active?.parentElement;
                if (strip && strip.scrollWidth > strip.clientWidth) {
                    strip.scrollLeft = active.offsetLeft - (strip.clientWidth - active.offsetWidth) / 2;
                }
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        sections.forEach((section) => observer.observe(section));
    }

    /* Désactive le bouton pendant l'envoi d'un formulaire ----------------- */
    document.querySelectorAll('form[data-submit-once]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.dataset.label = button.textContent;
                button.textContent = 'Envoi en cours…';
            }
        });
    });
})();
