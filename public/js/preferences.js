const preferences = (() => {
    const config = JSON.parse(document.body.dataset.preferences);
    const groupIds = Array.from(
        document.querySelectorAll('details[data-group-id]'),
        group => group.dataset.groupId
    );
    const defaults = {
        theme: config.theme.default,
        language: config.language.default,
        sidebarCollapsed: config.sidebarCollapsed,
        animationsEnabled: config.animationsEnabled,
    };

    function groupValues(value) {
        return Object.fromEntries(groupIds.map(id => [
            id, Object.hasOwn(value, id) && typeof value[id] === 'boolean' ? value[id] : true,
        ]));
    }

    function getDefault(name) {
        if (name === 'navigationGroups') return groupValues({});
        return Object.hasOwn(defaults, name) ? defaults[name] : undefined;
    }

    function isGroupMap(value) {
        return value !== null && typeof value === 'object' && !Array.isArray(value);
    }

    function isValid(name, value) {
        if (name === 'theme' || name === 'language') return config[name].ids.includes(value);
        if (name === 'navigationGroups') {
            return isGroupMap(value) && Object.entries(value).every(([id, open]) =>
                groupIds.includes(id) && typeof open === 'boolean');
        }
        return Object.hasOwn(defaults, name) && typeof value === 'boolean';
    }

    function get(name) {
        const fallback = getDefault(name);
        const key = config.keys?.[name];
        if (fallback === undefined || typeof key !== 'string' || !key) return fallback;
        try {
            const raw = localStorage.getItem(key);
            if (raw === null) return fallback;
            const value = typeof fallback === 'string' ? raw : JSON.parse(raw);
            if (name === 'navigationGroups' && isGroupMap(value)) return groupValues(value);
            return isValid(name, value) ? value : fallback;
        } catch {
            return fallback;
        }
    }

    function set(name, value) {
        const key = config.keys?.[name];
        if (!isValid(name, value) || typeof key !== 'string' || !key) return false;
        try {
            const raw = typeof value === 'string' ? value : JSON.stringify(value);
            localStorage.setItem(key, raw);
            return true;
        } catch {
            return false;
        }
    }

    return {
        get, set, getDefault, isValid,
        palettes: config.theme.palettes ?? {},
        languages: config.language,
        logoIntro: config.logoIntro,
        logoIdle: config.logoIdle,
    };
})();
