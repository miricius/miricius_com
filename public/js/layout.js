const portal = document.querySelector('.portal');
const toggle = document.querySelector('.sidebar-toggle');
const sidebar = document.getElementById(toggle.getAttribute('aria-controls'));
const links = sidebar.querySelectorAll('a[href]');
const menuList = sidebar.querySelector('ul');
const groups = menuList.querySelectorAll('details[data-group-id]');
const groupsKey = document.body.dataset.groupsKey;
const groupStates = Object.create(null);
const backdrop = document.querySelector('.backdrop');
const mobile = window.matchMedia(document.body.dataset.mobileQuery);
const background = document.querySelectorAll('.brand, .header-items, .more, main');

const sidebarKey = document.body.dataset.sidebarKey;
const defaultCollapsed = document.body.dataset.sidebarDefault === 'true';

function readCollapsed() {
    try {
        const value = localStorage.getItem(sidebarKey);
        if (value === 'true' || value === 'false') return value === 'true';
    } catch {
        // Storage access can be disabled by the browser.
    }
    return defaultCollapsed;
}

function restoreGroups() {
    let saved = null;
    try {
        saved = JSON.parse(localStorage.getItem(groupsKey));
    } catch {
        // Invalid JSON or unavailable storage.
    }

    const valid = saved !== null && typeof saved === 'object' && !Array.isArray(saved);
    groups.forEach(group => {
        const id = group.dataset.groupId;
        const open = valid && Object.hasOwn(saved, id) && typeof saved[id] === 'boolean'
            ? saved[id]
            : true;
        groupStates[id] = open;
        group.open = open;
    });
}

groups.forEach(group => {
    group.addEventListener('toggle', () => {
        const id = group.dataset.groupId;
        // Restoring the open attribute also queues a native toggle event.
        if (groupStates[id] === group.open) return;
        groupStates[id] = group.open;
        try {
            localStorage.setItem(groupsKey, JSON.stringify(groupStates));
        } catch {
            // The group remains usable without storage.
        }
    });
});

function updateLayout(open = false) {
    const drawerOpen = mobile.matches && open;
    const expanded = mobile.matches ? drawerOpen : !portal.classList.contains('collapsed');
    const focusedInSidebar = sidebar.contains(document.activeElement);

    document.body.classList.toggle('mobile', mobile.matches);
    portal.classList.toggle('drawer-open', drawerOpen);
    toggle.setAttribute('aria-expanded', String(expanded));
    const name = mobile.matches
        ? (drawerOpen ? toggle.dataset.close : toggle.dataset.open)
        : (expanded ? toggle.dataset.collapse : toggle.dataset.expand);

    toggle.setAttribute('aria-label', name);
    toggle.title = name;
    tooltip.hidden = true;
    updateHeader();
    if (focusedInSidebar && !expanded) showTooltip(document.activeElement);

    background.forEach(element => {
        element.inert = drawerOpen;
    });

    if (drawerOpen) {
        links[0].focus();
    } else if (focusedInSidebar && mobile.matches) {
        toggle.focus();
    }
}

function closeDrawer() {
    updateLayout();
    toggle.focus();
}

toggle.addEventListener('click', () => {
    if (mobile.matches) {
        updateLayout(!portal.classList.contains('drawer-open'));
    } else {
        const collapsed = portal.classList.toggle('collapsed');
        try {
            localStorage.setItem(sidebarKey, String(collapsed));
        } catch {
            // Storage access can be disabled by the browser.
        }
        updateLayout();
    }
});

backdrop.addEventListener('click', closeDrawer);
sidebar.addEventListener('click', event => {
    if (portal.classList.contains('drawer-open') && event.target.closest('a[href]')) {
        closeDrawer();
    }
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && items.classList.contains('open')) {
        event.preventDefault();
        closeMore(true);
        return;
    }
    if (!portal.classList.contains('drawer-open')) return;

    if (event.key === 'Escape') {
        event.preventDefault();
        closeDrawer();
    } else if (event.key === 'Tab') {
        const last = [...sidebar.querySelectorAll('summary, a[href]')]
            .filter(item => !item.closest('details:not([open]) > ul'))
            .pop();
        if (event.shiftKey && document.activeElement === toggle) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            toggle.focus();
        }
    }
});

mobile.addEventListener('change', () => updateLayout());

const header = document.querySelector('body > header');
const items = header.querySelector('.header-items');
const more = header.querySelector('.more');
const tooltip = document.querySelector('.nav-tooltip');

function closeMore(restoreFocus = false) {
    if (!items.classList.contains('open')) return;
    items.classList.remove('open');
    more.setAttribute('aria-expanded', 'false');
    if (restoreFocus) more.focus();
}

function updateHeader() {
    // Měření plné lišty mimo rozložení zachová fokus i při otevřené nabídce.
    let compact = mobile.matches;
    if (!compact) {
        const measure = header.cloneNode(true);
        measure.classList.remove('compact');
        measure.inert = true;
        measure.style.cssText = 'position:fixed;visibility:hidden;width:max-content;top:0;left:0';
        header.after(measure);
        compact = measure.getBoundingClientRect().width > header.clientWidth;
        measure.remove();
    }
    const focused = document.activeElement;
    const inside = items.contains(focused);
    const changed = compact !== header.classList.contains('compact');
    header.classList.toggle('compact', compact);
    if (changed || portal.classList.contains('drawer-open')) closeMore();
    if (changed && compact && inside) more.focus();
    if (changed && !compact && focused === more) {
        (items.querySelector('a[href]') || toggle).focus();
    }
}

more.addEventListener('click', () => {
    if (items.classList.contains('open')) {
        closeMore(true);
    } else {
        items.classList.add('open');
        more.setAttribute('aria-expanded', 'true');
        items.querySelector('a[href]')?.focus();
    }
});

document.addEventListener('click', event => {
    if (more.contains(event.target)) return;
    if (!items.contains(event.target)) closeMore();
    else if (event.target.closest('a[href]')) closeMore(true);
});

document.addEventListener('focusin', event => {
    if (!items.contains(event.target) && event.target !== more) closeMore();
});

function showTooltip(target) {
    const item = target.closest('a, summary');
    if (!item || mobile.matches || !portal.classList.contains('collapsed')) return;
    const rect = item.getBoundingClientRect();
    const panel = sidebar.getBoundingClientRect();
    const visible = menuList.getBoundingClientRect();
    if (rect.bottom <= visible.top || rect.top >= visible.bottom) return;
    tooltip.textContent = item.getAttribute('aria-label');
    tooltip.hidden = false;
    tooltip.style.left = panel.right + 6 + 'px';
    tooltip.style.top = Math.max(0, Math.min(rect.top, window.innerHeight - tooltip.offsetHeight)) + 'px';
}

sidebar.addEventListener('focusin', event => showTooltip(event.target));
sidebar.addEventListener('mouseover', event => showTooltip(event.target));
sidebar.addEventListener('focusout', () => { tooltip.hidden = true; });
sidebar.addEventListener('mouseleave', () => {
    tooltip.hidden = true;
    if (sidebar.contains(document.activeElement)) showTooltip(document.activeElement);
});
menuList.addEventListener('scroll', () => {
    tooltip.hidden = true;
    if (sidebar.contains(document.activeElement)) showTooltip(document.activeElement);
});

function restoreLayout() {
    restoreGroups();
    portal.classList.toggle('collapsed', readCollapsed());
    updateLayout();
}

window.addEventListener('pageshow', event => {
    if (event.persisted) restoreLayout();
});

restoreLayout();
new ResizeObserver(updateHeader).observe(header);
document.fonts.addEventListener('loadingdone', updateHeader);
window.addEventListener('resize', updateHeader);
