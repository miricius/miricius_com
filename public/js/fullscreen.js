(() => {
    const button = document.querySelector('.fullscreen-toggle');
    if (!button) return;

    const root = document.documentElement;
    const label = button.querySelector('.item-label');

    function sync() {
        const active = Boolean(document.fullscreenElement);
        const available = typeof document.exitFullscreen === 'function'
            && (active || (document.fullscreenEnabled && typeof root.requestFullscreen === 'function'));
        const key = !available ? 'header.fullscreenUnavailable'
            : active ? 'header.exitFullscreen' : 'header.fullscreen';
        const text = localization.translate(key);
        button.disabled = !available;
        button.setAttribute('aria-pressed', String(active));
        button.setAttribute('aria-label', text);
        button.title = text;
        label.textContent = text;
    }

    button.addEventListener('click', async () => {
        try {
            const request = document.fullscreenElement
                ? document.exitFullscreen()
                : root.requestFullscreen();
            closeMore(true);
            await request;
        } catch {
            sync();
        }
    });

    document.addEventListener('fullscreenchange', sync);
    document.addEventListener('miricius:languagechange', sync);
    window.addEventListener('pageshow', sync);
    sync();
})();
