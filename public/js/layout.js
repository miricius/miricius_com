const portal = document.querySelector('.portal');
const toggle = document.querySelector('.sidebar-toggle');
const sidebar = document.getElementById(toggle.getAttribute('aria-controls'));
const links = sidebar.querySelectorAll('a[href]');
const backdrop = document.querySelector('.backdrop');
const mobile = window.matchMedia(document.body.dataset.mobileQuery);
const background = document.querySelectorAll('.brand, .header-items, main');

function updateLayout(open = false) {
    const drawerOpen = mobile.matches && open;
    const expanded = mobile.matches ? drawerOpen : !portal.classList.contains('collapsed');
    const focusedInSidebar = sidebar.contains(document.activeElement);

    document.body.classList.toggle('mobile', mobile.matches);
    portal.classList.toggle('drawer-open', drawerOpen);
    toggle.setAttribute('aria-expanded', String(expanded));
    toggle.textContent = mobile.matches
        ? (drawerOpen ? toggle.dataset.close : toggle.dataset.open)
        : (expanded ? toggle.dataset.collapse : toggle.dataset.expand);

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
        portal.classList.toggle('collapsed');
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
    if (!portal.classList.contains('drawer-open')) return;

    if (event.key === 'Escape') {
        event.preventDefault();
        closeDrawer();
    } else if (event.key === 'Tab') {
        const last = links[links.length - 1];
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
updateLayout();
