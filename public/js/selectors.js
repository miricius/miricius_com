let openSelector = null;

function closeSelectors(restoreFocus = false) {
    openSelector?.(restoreFocus);
}

function createSelector(name, select) {
    const menu = document.getElementById(name + '-menu');
    const trigger = document.querySelector('.' + name + '-toggle');
    const options = menu?.querySelectorAll('[role="menuitemradio"]:enabled') ?? [];

    function mark(id, value) {
        if (!menu) return;
        trigger.querySelector('.item-value').textContent = value;
        options.forEach(option => {
            option.setAttribute('aria-checked', String(option.dataset[name] === id));
        });
    }

    function close(restoreFocus = false) {
        if (!menu || menu.hidden) return;
        openSelector = null;
        menu.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
        if (restoreFocus) (header.classList.contains('compact') ? more : trigger).focus();
    }

    function open() {
        closeSelectors();
        const compact = header.classList.contains('compact');
        const anchor = (compact ? more : trigger).getBoundingClientRect();
        if (compact) closeMore(true);
        openSelector = close;
        menu.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        const margin = 8;
        const top = Math.max(0, Math.min(anchor.bottom + margin, window.innerHeight - 44 - margin));
        menu.style.top = top + 'px';
        menu.style.maxHeight = Math.max(44, window.innerHeight - top - margin) + 'px';
        menu.style.left = Math.max(margin, anchor.right - menu.offsetWidth) + 'px';
        const selected = menu.querySelector('[aria-checked="true"]:enabled');
        (selected ?? options[0])?.focus();
    }

    if (!menu) return mark;

    trigger.addEventListener('click', () => {
        if (menu.hidden) open();
        else close(true);
    });

    menu.addEventListener('click', event => {
        const option = event.target.closest('button');
        if (!option) return;
        close(true);
        select(option.dataset[name]);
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

    return mark;
}

window.addEventListener('pagehide', () => closeSelectors());
