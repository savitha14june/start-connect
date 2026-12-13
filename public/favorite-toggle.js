// Aktualisiert den Favoritenstatus über die entsprechende Anfrage an den Server.
const favoriteFeedback = document.querySelector('#favorite-feedback');

// Aktualisiert ein geöffnetes Dashboard, auch wenn der Klick in einem anderen Tab war.
const favoriteUpdates = typeof BroadcastChannel === 'function'
    ? new BroadcastChannel('startconnect-favorites')
    : null;
let favoriteRefreshVersion = 0;

async function refreshFavorites() {
    const list = document.querySelector('#merkliste');
    if (!list) return;

    const version = ++favoriteRefreshVersion;
    try {
        const response = await fetch(window.location.href, { cache: 'no-store' });
        if (!response.ok) return;

        const page = new DOMParser().parseFromString(await response.text(), 'text/html');
        const updatedList = page.querySelector('#merkliste');
        if (!updatedList || version !== favoriteRefreshVersion) return;
        const focused = document.activeElement;
        const focusedCompany = focused?.closest('.favorite-toggle-form')?.elements.company_id.value;
        const restoreFocus = list.contains(focused);

        list.replaceWith(updatedList);
        if (restoreFocus) {
            const nextForm = Array.from(updatedList.querySelectorAll('.favorite-toggle-form'))
                .find((form) => form.elements.company_id.value === focusedCompany);
            const title = updatedList.querySelector('#merkliste-title');
            title.tabIndex = -1;
            (nextForm?.querySelector('button') ?? title).focus({ preventScroll: true });
        }
    } catch {
        // Beim nächsten Aufruf wird die gespeicherte Merkliste wieder vom Server geladen.
    }
}

favoriteUpdates?.addEventListener('message', () => void refreshFavorites());

document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!form.matches('.favorite-toggle-form')) return;

    event.preventDefault();
    const button = form.querySelector('.heart-btn');
    const icon = form.querySelector('.heart-icon');
    if (button.disabled) return;

    button.disabled = true;
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: new FormData(form),
        });
        const result = await response.json();
        if (!response.ok || !result.ok) throw new Error('Merkliste konnte nicht aktualisiert werden.');

        const saved = Boolean(result.favorited);
        if (icon) {
            button.setAttribute('aria-pressed', String(saved));
            button.classList.toggle('is-favorited', saved);
            icon.textContent = saved ? '♥' : '♡';
        } else {
            const card = form.closest('.idash-card');
            const nextButton = card.nextElementSibling?.querySelector('.favorite-remove-btn')
                ?? card.previousElementSibling?.querySelector('.favorite-remove-btn');
            card.remove();
            const listTitle = document.querySelector('#merkliste-title');
            listTitle.tabIndex = -1;
            (nextButton ?? listTitle).focus({ preventScroll: true });
        }
        favoriteFeedback.textContent = saved
            ? 'Startup zur Merkliste hinzugefügt.'
            : 'Startup aus der Merkliste entfernt.';
        favoriteUpdates?.postMessage('changed');
        void refreshFavorites();
    } catch {
        favoriteFeedback.textContent = 'Die Merkliste konnte nicht aktualisiert werden.';
        window.alert(favoriteFeedback.textContent);
    } finally {
        button.disabled = false;
    }
});
