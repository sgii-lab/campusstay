// Every page works without this file. It only adds conveniences.

const offline = document.getElementById('offline');

// The browser's own answer is only a hint: without internet it can say
// "offline" although this site, on the same PC or network, is reachable.
const isReachable = async () => {
    if (navigator.onLine) return true;

    try {
        return (await fetch('/up', { cache: 'no-store' })).ok;
    } catch {
        return false;
    }
};
const showConnection = async () => {
    const reachable = await isReachable();
    if (offline) offline.hidden = reachable;
    return reachable;
};

window.addEventListener('online', showConnection);
window.addEventListener('offline', showConnection);
showConnection();

// Loading state: stop double submissions on slow connections.
document.addEventListener('submit', (event) => {
    const form = event.target;

    if (form.dataset.submitting) {
        event.preventDefault();
        return;
    }

    const { submitter } = event;

    if (!navigator.onLine && !form.dataset.reachable) {
        // Keep what was typed instead of showing the browser's error page.
        event.preventDefault();
        showConnection().then((reachable) => {
            if (!reachable) {
                offline?.scrollIntoView({ block: 'nearest' });
                return;
            }
            form.dataset.reachable = 'true';
            form.requestSubmit(submitter);
            delete form.dataset.reachable;
        });
        return;
    }

    form.dataset.submitting = 'true';
    submitter?.setAttribute('aria-busy', 'true');
});

// The Back button can bring back a page that was already submitted.
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[data-submitting]').forEach((form) => delete form.dataset.submitting);
    document.querySelectorAll('button[aria-busy]').forEach((button) => button.removeAttribute('aria-busy'));
});

// Menus are <details> elements. Close them with Escape or a click outside.
const closeMenus = (except) =>
    document.querySelectorAll('details[data-menu][open]').forEach((menu) => {
        if (menu !== except) menu.open = false;
    });

document.addEventListener('click', (event) => closeMenus(event.target.closest('details[data-menu]')));
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const menu = document.activeElement?.closest('details[data-menu][open]');
    closeMenus();
    menu?.querySelector('summary').focus();
});

document.querySelector('[aria-invalid="true"]')?.focus();
