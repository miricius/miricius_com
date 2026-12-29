const localization = (() => {
    const { default: fallbackId, dictionaries } = preferences.languages;
    const fallback = dictionaries[fallbackId] ?? {};
    let active = fallbackId;
    let dictionary = fallback;
    const mark = createSelector('language', id => {
        if (apply(id)) {
            preferences.set('language', id);
            updateSidebarLabel();
            updateHeader();
        }
    });

    function lookup(source, key) {
        let value = source;
        for (const part of key.split('.')) {
            if (!value || typeof value !== 'object' || !Object.hasOwn(value, part)) return;
            value = value[part];
        }
        if (typeof value === 'string' && value.trim()) return value;
    }

    function translate(key) {
        return lookup(dictionary, key) ?? lookup(fallback, key) ?? key;
    }

    function apply(id) {
        if (id === active || !preferences.isValid('language', id)) return false;
        dictionary = dictionaries[id];
        active = id;
        document.documentElement.lang = id;
        const title = document.querySelector('title');
        document.title = translate(title.dataset.i18nTitle) + ' | ' + title.dataset.siteName;
        document.querySelectorAll('[data-i18n]').forEach(element => {
            element.textContent = translate(element.dataset.i18n);
        });
        document.querySelectorAll('[data-i18n-label]').forEach(element => {
            const label = translate(element.dataset.i18nLabel);
            if (element.hasAttribute('aria-label')) element.setAttribute('aria-label', label);
            if (element.hasAttribute('title')) element.title = label;
        });
        document.querySelectorAll('[data-i18n-placeholder]').forEach(element => {
            element.placeholder = translate(element.dataset.i18nPlaceholder);
        });
        mark(id, id.toUpperCase());
        document.dispatchEvent(new Event('miricius:languagechange'));
        return true;
    }

    apply(preferences.get('language'));
    window.addEventListener('pageshow', event => {
        if (event.persisted) apply(preferences.get('language'));
    });

    return { translate };
})();
