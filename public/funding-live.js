// Liest den Finanzierungsstand für die Anzeige auf der Website erneut ein.
(() => {
    const karten = new Map(
        Array.from(document.querySelectorAll('[data-funding-id]'), karte => [
            karte.dataset.fundingId,
            karte,
        ])
    );

    if (karten.size === 0) return;

    async function finanzierungAktualisieren() {
        try {
            if (document.hidden) return;

            // Die Beträge werden im Hintergrund als JSON geladen.
            const antwort = await fetch('./funding-status.php', { cache: 'no-store' });
            if (!antwort.ok) return;

            const startups = await antwort.json();
            if (!Array.isArray(startups)) return;

            for (const startup of startups) {
                const karte = karten.get(startup.id);
                if (!karte) continue;

                karte.querySelector('[data-funding-investiert]').textContent = startup.investiert;
                karte.querySelector('[data-funding-ziel]').textContent = startup.ziel;
                karte.querySelector('[data-funding-offen]').textContent = startup.offen;

                const fortschritt = karte.querySelector('[data-funding-fortschritt]');
                fortschritt.hidden = startup.prozent === null;
                if (!fortschritt.hidden) {
                    fortschritt.querySelector('progress').value = startup.prozent;
                    fortschritt.querySelector('strong').textContent = startup.prozent + ' %';
                }
            }
        } catch {
            // Bei einem Verbindungsfehler bleiben die letzten Beträge sichtbar.
        } finally {
            // Erst nach Abschluss des Abrufs den nächsten Abruf einplanen.
            setTimeout(finanzierungAktualisieren, 10000);
        }
    }

    setTimeout(finanzierungAktualisieren, 10000);
})();