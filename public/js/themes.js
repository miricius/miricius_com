const themeMenu = (() => {
    const menu = document.getElementById('theme-menu');
    const trigger = document.querySelector('.theme-toggle');
    const options = menu?.querySelectorAll('[role="menuitemradio"]') ?? [];
    let active;

    function apply(id) {
        if (id === active || !preferences.isValid('theme', id)) return;
        const theme = preferences.palettes[id];
        for (const [role, color] of Object.entries(theme.colors)) {
            document.documentElement.style.setProperty('--color-' + role, color);
        }
        active = id;
        if (trigger) trigger.querySelector('.item-value').textContent = theme.name;
        options.forEach(option => {
            option.setAttribute('aria-checked', String(option.dataset.theme === active));
        });
    }

    function close(restoreFocus = false) {
        if (!menu || menu.hidden) return;
        menu.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
        if (restoreFocus) (header.classList.contains('compact') ? more : trigger).focus();
    }

    function open() {
        const compact = header.classList.contains('compact');
        const anchor = (compact ? more : trigger).getBoundingClientRect();
        if (compact) closeMore(true);
        menu.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        const margin = 8;
        const top = Math.max(0, Math.min(anchor.bottom + margin, window.innerHeight - 44 - margin));
        menu.style.top = top + 'px';
        menu.style.maxHeight = Math.max(44, window.innerHeight - top - margin) + 'px';
        menu.style.left = Math.max(margin, anchor.right - menu.offsetWidth) + 'px';
        menu.querySelector('[aria-checked="true"]').focus();
    }

    function restore() {
        apply(preferences.get('theme'));
    }

    restore();
    window.addEventListener('pagehide', () => close());
    window.addEventListener('pageshow', event => {
        if (event.persisted) restore();
    });

    if (!menu) return { close };

    trigger.addEventListener('click', () => {
        if (menu.hidden) open();
        else close(true);
    });

    menu.addEventListener('click', event => {
        const option = event.target.closest('button');
        if (!option) return;
        const id = option.dataset.theme;
        if (id !== active && preferences.isValid('theme', id)) {
            apply(id);
            preferences.set('theme', id);
            updateHeader();
        }
        close(true);
    });

    menu.addEventListener('keydown', event => {
        const index = Array.from(options).indexOf(event.target);
        const next = {
            ArrowDown: (index + 1) % options.length,
            ArrowUp: (index + options.length - 1) % options.length,
            Home: 0,
            End: options.length - 1,
        }[event.key];
        if (next !== undefined) {
            event.preventDefault();
            options[next].focus();
        }
    });

    document.addEventListener('keydown', event => {
        if (menu.hidden) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            close(true);
        } else if (event.key === 'Tab') {
            close(true);
        }
    });

    document.addEventListener('focusin', event => {
        if (!menu.contains(event.target) && event.target !== trigger) close();
    });
    document.addEventListener('click', event => {
        if (!menu.contains(event.target) && !trigger.contains(event.target)) close();
    });

    return { close };
})();
