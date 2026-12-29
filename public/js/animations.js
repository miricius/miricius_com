(() => {
    const root = document.documentElement;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const button = document.querySelector('.animations-toggle');
    let enabled;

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
        if (button) button.setAttribute('aria-pressed', String(enabled));
        updateDescription();
    }

    function restore() {
        enabled = preferences.get('animationsEnabled');
        apply();
    }

    restore();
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
