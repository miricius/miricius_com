(() => {
    const trigger = document.querySelector('.support-toggle');
    const dialog = document.getElementById('support');
    if (!trigger || typeof dialog?.showModal !== 'function' || typeof dialog.close !== 'function') return;

    const { methods, defaultMethod } = JSON.parse(dialog.dataset.carousel);
    const carousel = dialog.querySelector('.support-carousel');
    const slides = dialog.querySelector('.support-slides');
    const navigation = dialog.querySelector('.support-methods');
    const previous = dialog.querySelector('.support-prev');
    const next = dialog.querySelector('.support-next');
    const initial = Math.max(0, methods.findIndex(method => method.id === defaultMethod));
    let current = initial;
    let touchStart;

    function text(tag, key) {
        const element = document.createElement(tag);
        element.dataset.i18n = key;
        element.textContent = localization.translate(key);
        return element;
    }

    function updateLabels() {
        dialog.querySelectorAll('[data-i18n], [data-i18n-label]').forEach(element => {
            if (element.dataset.i18n) element.textContent = localization.translate(element.dataset.i18n);
            if (element.dataset.i18nLabel) {
                const label = localization.translate(element.dataset.i18nLabel);
                element.setAttribute('aria-label', label);
                if (element.hasAttribute('title')) element.title = label;
            }
        });
        trigger.setAttribute('aria-label', localization.translate('header.support') + ' · SUPPORT');
        methods.forEach((method, index) => {
            const image = slides.children[index].querySelector('img');
            if (image) image.alt = localization.translate('support.qr') + ' · ' + method.label;
        });
    }

    function cancelSlideAnimation() {
        slides.getAnimations?.({ subtree: true }).forEach(animation => animation.cancel());
    }

    const root = document.documentElement;
    new MutationObserver(() => {
        if (root.dataset.animations === 'disabled') cancelSlideAnimation();
    }).observe(root, { attributeFilter: ['data-animations'] });

    function select(index, direction = 0) {
        cancelSlideAnimation();
        current = index;
        Array.from(slides.children).forEach((slide, position) => {
            const active = position === index;
            slide.inert = !active;
            slide.setAttribute('aria-hidden', String(!active));
            navigation.children[position].setAttribute('aria-pressed', String(active));
        });
        if (direction && root.dataset.animations === 'enabled') {
            slides.children[index].animate?.([
                { transform: 'translateX(' + direction * 100 + '%)' },
                { transform: 'translateX(0)' }
            ], { duration: 250, easing: 'ease-out' });
        }
    }

    function move(direction) {
        if (methods.length > 1) select((current + direction + methods.length) % methods.length, direction);
    }

    methods.forEach((method, index) => {
        const key = 'support.methods.' + method.id;
        const slide = document.createElement('section');
        const image = document.createElement('img');
        const frame = document.createElement('div');
        frame.className = 'support-qr';
        frame.append(image);
        const instruction = text('p', key + '.instruction');
        slide.append(text('h3', key + '.title'), frame, instruction);
        slides.append(slide);
        image.addEventListener('error', () => {
            frame.replaceChildren(text('p', 'support.unavailable'));
            instruction.hidden = true;
        });
        image.src = method.image;

        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = method.label;
        button.addEventListener('click', () => {
            if (current !== index) select(index, Math.sign(index - current));
        });
        navigation.append(button);
    });

    carousel.hidden = !methods.length;
    dialog.querySelector('.support-empty').hidden = Boolean(methods.length);
    previous.hidden = next.hidden = navigation.hidden = methods.length < 2;
    updateLabels();
    document.addEventListener('miricius:languagechange', updateLabels);

    previous.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    dialog.addEventListener('keydown', event => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            move(event.key === 'ArrowLeft' ? -1 : 1);
        }
    });
    carousel.addEventListener('touchstart', event => {
        touchStart = event.touches.length === 1 ? event.touches[0] : null;
    }, { passive: true });
    carousel.addEventListener('touchend', event => {
        if (!touchStart) return;
        const end = event.changedTouches[0];
        const dx = end.clientX - touchStart.clientX;
        const dy = end.clientY - touchStart.clientY;
        touchStart = null;
        if (Math.abs(dx) >= 40 && Math.abs(dx) > Math.abs(dy)) move(dx < 0 ? 1 : -1);
    }, { passive: true });

    trigger.addEventListener('click', () => {
        closeMore(true);
        select(initial);
        dialog.scrollTop = 0;
        dialog.showModal();
    });
    dialog.querySelector('.support-close').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {
        if (event.target !== dialog) return;
        const bounds = dialog.getBoundingClientRect();
        if (event.clientX < bounds.left || event.clientX > bounds.right
            || event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
    });
    dialog.addEventListener('close', () => {
        if (dialog.open) return;
        touchStart = null;
        select(initial);
        (header.classList.contains('compact') ? more : trigger).focus();
    });
    trigger.disabled = false;
})();
