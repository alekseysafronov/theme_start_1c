document.addEventListener('DOMContentLoaded', () => {
    const panel = document.getElementById('panel');
    if (panel) {
        panel.setAttribute('aria-live', 'polite');
    }

    const nav = document.querySelector('[data-nav]');
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navClose = document.querySelector('[data-nav-close]');
    const body = document.body;

    const closeNav = () => {
        if (!nav || !navToggle) {
            return;
        }
        nav.classList.remove('is-open');
        body.classList.remove('nav-open');
        navToggle.setAttribute('aria-expanded', 'false');
    };

    if (nav && navToggle) {
        navToggle.addEventListener('click', () => {
            const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', (!isExpanded).toString());
            nav.classList.toggle('is-open', !isExpanded);
            body.classList.toggle('nav-open', !isExpanded);
        });

        if (navClose) {
            navClose.addEventListener('click', closeNav);
        }

        nav.addEventListener('click', (event) => {
            if (
                nav.classList.contains('is-open') &&
                event.target instanceof HTMLElement &&
                event.target.matches('a, a *')
            ) {
                closeNav();
            }
        });

        const desktopMedia = window.matchMedia('(min-width: 1025px)');
        const mediaHandler = () => {
            if (desktopMedia.matches) {
                closeNav();
            }
        };

        if (typeof desktopMedia.addEventListener === 'function') {
            desktopMedia.addEventListener('change', mediaHandler);
        } else if (typeof desktopMedia.addListener === 'function') {
            desktopMedia.addListener(mediaHandler);
        }
    }

    document.querySelectorAll('.menu__dropdown-toggle').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            const parent = button.closest('.has-children');
            const expanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', (!expanded).toString());
            if (parent) {
                parent.classList.toggle('submenu-open', !expanded);
            }
        });
    });
});

