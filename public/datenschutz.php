<?php
// Öffentliche Seite mit den Datenschutzhinweisen.
declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Datenschutz · StartConnect</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <a class="skip-link" href="#inhalt">Zum Inhalt springen</a>

    <?php require __DIR__ . '/../includes/header.php'; ?>

    <main id="inhalt" class="container legal-page">
        <h1>Datenschutz</h1>
        <p>
            <strong>Muster-Datenschutzerklärung für das Projekt StartConnect</strong><br>
            Die folgenden Angaben zeigen beispielhaft, wie StartConnect Daten
            verarbeiten könnte.
        </p>

        <div class="legal-grid">
            <section aria-labelledby="verantwortlich">
                <h2 id="verantwortlich">Verantwortliche Stelle</h2>
                <p>
                    StartConnect GmbH<br>
                    Bismarckstraße 2<br>
                    30173 Hannover<br>
                    E-Mail:
                    <a href="mailto:start.connect@gmx.de">start.connect@gmx.de</a>
                </p>
            </section>

            <section aria-labelledby="website">
                <h2 id="website">Besuch der Website</h2>
                <p>
                    In diesem Beispiel speichert der Server die IP-Adresse,
                    den Zeitpunkt des Besuchs und die aufgerufene Seite.
                    Diese Angaben helfen, Fehler zu finden und die Website
                    vor Missbrauch zu schützen. Im Beispiel werden die
                    Protokolle nach sieben Tagen gelöscht.
                </p>
            </section>

            <section aria-labelledby="konto">
                <h2 id="konto">Registrierung und Anmeldung</h2>
                <p>
                    Für ein Konto werden der Name, die E-Mail-Adresse und die
                    Rolle als Startup oder Investor gespeichert. In diesem
                    Beispiel wird das Passwort als Hash gespeichert.
                    Ein Session-Cookie sorgt dafür, dass du beim Wechsel
                    zwischen den Seiten angemeldet bleibst.
                </p>
            </section>

            <section aria-labelledby="anfragen">
                <h2 id="anfragen">Kontaktformular</h2>
                <p>
                    Wenn du das Kontaktformular nutzt, werden dein Name,
                    deine E-Mail-Adresse und deine Nachricht verarbeitet.
                    Betreff und Telefonnummer kommen hinzu, wenn du sie
                    angibst. Das StartConnect-Team nutzt diese Angaben,
                    um deine Anfrage zu beantworten.
                </p>
            </section>

            <section aria-labelledby="profile">
                <h2 id="profile">Startup-Profile und Investorenbereich</h2>
                <p>
                    Startup-Profile können den Firmennamen, die Geschäftsidee,
                    das Team und den Finanzierungsbedarf anzeigen.
                    Im Beispiel sieht ein Investor seine gespeicherten
                    Startups und seine Investitionen im eigenen Dashboard.
                </p>
            </section>

            <section aria-labelledby="social">
                <h2 id="social">Soziale Netzwerke</h2>
                <p>
                    Die Symbole im Footer verlinken zu Instagram, LinkedIn,
                    X und Facebook. Beim Klick öffnet sich die Website
                    des jeweiligen Anbieters. Dort gelten die
                    Datenschutzinformationen dieses Anbieters.
                </p>
            </section>

            <section aria-labelledby="rechte">
                <h2 id="rechte">Deine Rechte</h2>
                <p>
                    Du kannst dich bei Fragen zu deinen Daten an
                    <a href="mailto:start.connect@gmx.de">start.connect@gmx.de</a>
                    wenden. Dazu gehören Anfragen zur Auskunft, Berichtigung
                    oder Löschung deiner Daten. Du kannst dich auch bei einer
                    zuständigen Datenschutzaufsichtsbehörde beschweren.
                </p>
            </section>
        </div>
    </main>

    <?php require __DIR__ . '/../includes/footer.html'; ?>
</body>
</html>