(() => {
    const root = document.documentElement;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const button = document.querySelector('.animations-toggle');
    const logo = document.querySelector('.brand .miricius-logo');
    let enabled;

    function startLogoIntro() {
        const key = 'miricius.logoIntroPlayed';
        try {
            if (sessionStorage.getItem(key) !== null) return;
            sessionStorage.setItem(key, 'true');
        } catch {
            return;
        }

        const { variant, durationMs } = preferences.logoIntro;
        if (!logo || variant === 'none' || root.dataset.animations !== 'enabled') return;

        const letters = logo.querySelectorAll('.letter');
        letters.forEach(letter => {
            letter.style.setProperty('--letter-order', letter.dataset.order);
        });
        logo.style.setProperty('--intro-duration', durationMs + 'ms');
        logo.dataset.intro = variant;
        logo.addEventListener('animationend', finishLogoIntro);
        window.addEventListener('pagehide', finishLogoIntro);
    }

    function finishLogoIntro(event) {
        if (!logo?.hasAttribute('data-intro')) return;
        if (event?.type === 'animationend' && event.target !== logo) return;
        delete logo.dataset.intro;
        logo.style.removeProperty('--intro-duration');
        logo.querySelectorAll('.letter').forEach(letter => {
            letter.style.removeProperty('--letter-order');
        });
        logo.removeEventListener('animationend', finishLogoIntro);
        window.removeEventListener('pagehide', finishLogoIntro);
    }

    function updateDescription() {
        if (!button) return;
        const action = enabled ? 'header.disableAnimations' : 'header.enableAnimations';
        const description = reducedMotion.matches
            ? localization.translate('header.reducedMotion') + ' ' + localization.translate(action)
            : localization.translate(action);
        button.setAttribute('aria-label', localization.translate('header.animations'));
        button.title = description;
        button.setAttribute('aria-description', description);
    }

    function apply() {
        root.dataset.animations = enabled && !reducedMotion.matches ? 'enabled' : 'disabled';
        if (root.dataset.animations === 'disabled') finishLogoIntro();
        if (button) button.setAttribute('aria-pressed', String(enabled));
        updateDescription();
    }

    function restore() {
        enabled = preferences.get('animationsEnabled');
        apply();
    }

    restore();
    startLogoIntro();
    reducedMotion.addEventListener('change', apply);
    window.addEventListener('pageshow', event => {
        if (event.persisted) restore();
    });

    if (button) {
        button.disabled = false;
        document.addEventListener('miricius:languagechange', updateDescription);
        button.addEventListener('click', () => {
            enabled = !enabled;
            preferences.set('animationsEnabled', enabled);
            apply();
        });
    }
})();
