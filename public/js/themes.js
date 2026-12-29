(() => {
    let active;
    const mark = createSelector('theme', id => {
        if (apply(id)) {
            preferences.set('theme', id);
            updateHeader();
        }
    });

    function apply(id) {
        if (id === active || !preferences.isValid('theme', id)) return false;
        const theme = preferences.palettes[id];
        for (const [role, color] of Object.entries(theme.colors)) {
            document.documentElement.style.setProperty('--color-' + role, color);
        }
        active = id;
        mark(id, theme.name);
        return true;
    }

    apply(preferences.get('theme'));
    window.addEventListener('pageshow', event => {
        if (event.persisted) apply(preferences.get('theme'));
    });
})();
