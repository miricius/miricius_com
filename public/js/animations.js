(() => {
    const root = document.documentElement;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const button = document.querySelector('.animations-toggle');
    const logo = document.querySelector('.brand .miricius-logo');
    const idle = preferences.logoIdle;
    const variants = ['energy-scan', 'node-pulse', 'data-flow'];
    const lastKey = 'miricius.logoIdleLast';
    let lastVariant;
    let idleTimer;
    let idleRun;
    let enabled;

    function canPlayIdle() {
        return logo && idle.variant !== 'none' && root.dataset.animations === 'enabled'
            && !document.hidden && !logo.hasAttribute('data-intro') && !idleRun;
    }

    function scheduleIdle() {
        clearTimeout(idleTimer);
        if (canPlayIdle()) idleTimer = setTimeout(startIdle, idle.intervalMs);
    }

    function stopIdle() {
        clearTimeout(idleTimer);
        if (!idleRun) return;
        idleRun = null;
        delete logo.dataset.idle;
        logo.style.removeProperty('--idle-duration');
        logo.querySelector('.idle-overlay')?.remove();
        logo.querySelectorAll('.letter').forEach(letter => {
            letter.style.removeProperty('--letter-order');
        });
    }

    function chooseVariant() {
        if (idle.variant !== 'random') return idle.variant;
        try {
            lastVariant = sessionStorage.getItem(lastKey) ?? lastVariant;
        } catch {
            // Use this page's last selection if storage is unavailable.
        }
        const choices = variants.filter(variant => variant !== lastVariant);
        return choices[Math.floor(Math.random() * choices.length)];
    }

    function startIdle() {
        if (!canPlayIdle()) return;
        const variant = chooseVariant();
        const letters = logo.querySelectorAll('.letter');
        letters.forEach(letter => {
            letter.style.setProperty('--letter-order', letter.dataset.order);
        });

        if (variant !== 'node-pulse') {
            const overlay = letters[0].parentNode.cloneNode(true);
            overlay.classList.add('idle-overlay');
            overlay.setAttribute('aria-hidden', 'true');
            if (variant === 'data-flow') {
                overlay.querySelectorAll('.node').forEach(node => node.remove());
            }
            logo.append(overlay);
        }

        logo.style.setProperty('--idle-duration', idle.durationMs + 'ms');
        logo.dataset.idle = variant;
        const run = logo.getAnimations({ subtree: true });
        idleRun = run;
        if (run.length) {
            lastVariant = variant;
            try {
                sessionStorage.setItem(lastKey, variant);
            } catch {
                // Keep the last choice in memory when storage is unavailable.
            }
        }

        Promise.allSettled(run.map(animation => animation.finished)).then(() => {
            if (idleRun !== run) return;
            stopIdle();
            scheduleIdle();
        });
    }

    function resetIdle() {
        stopIdle();
        scheduleIdle();
    }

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

        clearTimeout(idleTimer);
        const letters = logo.querySelectorAll('.letter');
        letters.forEach(letter => {
            letter.style.setProperty('--letter-order', letter.dataset.order);
        });
        logo.style.setProperty('--intro-duration', durationMs + 'ms');
        logo.dataset.intro = variant;
        const intro = logo.getAnimations()[0];
        if (intro) intro.finished.then(finishLogoIntro, finishLogoIntro);
        else finishLogoIntro();
    }

    function finishLogoIntro() {
        if (!logo?.hasAttribute('data-intro')) return;
        delete logo.dataset.intro;
        logo.style.removeProperty('--intro-duration');
        logo.querySelectorAll('.letter').forEach(letter => {
            letter.style.removeProperty('--letter-order');
        });
        scheduleIdle();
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
        if (root.dataset.animations === 'disabled') {
            finishLogoIntro();
            stopIdle();
        } else if (!idleRun) {
            scheduleIdle();
        }
        if (button) button.setAttribute('aria-pressed', String(enabled));
        updateDescription();
    }

    function restore() {
        enabled = preferences.get('animationsEnabled');
        apply();
    }

    restore();
    startLogoIntro();
    document.addEventListener('visibilitychange', resetIdle);
    window.addEventListener('pagehide', () => {
        finishLogoIntro();
        stopIdle();
    });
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
