<?php
// Kontaktseite mit Formular und Informationen zum Erstgespräch.
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';


$contactPage = 'kontakt.php';
require __DIR__ . '/../includes/contact-handler.php';
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Frag ein kostenloses Erstgespräch mit dem StartConnect-Team an. Für Gründerteams und Investoren.">
    <title>Kontakt · StartConnect</title>

    <link rel="stylesheet" href="index.css">
</head>
<body>
    <a class="skip-link" href="#inhalt">Zum Inhalt springen</a>

    <?php require __DIR__ . '/../includes/header.php'; ?>

    <main id="inhalt">
        <section class="contact-hero hero-photo-banner hero-photo-contact" aria-labelledby="kontakt-titel">
            <div class="container contact-photo-grid">
                <div>
                    <p class="eyebrow">Kontakt &amp; Beratung</p>
                    <h1 id="kontakt-titel">Lass uns über deinen <em>nächsten Schritt</em> sprechen.</h1>
                    <p class="contact-lead">
                        Ob du ein Startup aufbaust oder nach Projekten suchst:
                        Unsere Experten nehmen sich Zeit für deine Fragen.
                        Das Erstgespräch ist kostenlos und unverbindlich.
                    </p>
                </div>
            </div>
        </section>

        <section class="container contact-section" aria-labelledby="beratung-titel">
            <h2 id="beratung-titel">Kostenloses Erstgespräch</h2>

            <div class="contact-grid">
                <article class="contact-card">
                    <h3>Für Investoren</h3>
                    <p>Wir helfen dir, dich auf StartConnect zu orientieren und ein Gespräch mit einem Gründerteam vorzubereiten.</p>
                    <ul>
                        <li>Startups nach Branche und Finanzierungsphase einordnen</li>
                        <li>Unternehmensbewertung und Beteiligungsbegriffe verstehen</li>
                        <li>Fragen für das erste Gespräch mit dem Team vorbereiten</li>
                    </ul>
                    <a class="button button-dark contact-email-button"
                       href="<?= contactEscape('mailto:' . $recipient . '?subject=' . rawurlencode('Kostenloses Erstgespräch für Investoren')) ?>">
                       E-Mail als Investor schreiben <span aria-hidden="true">↗</span>
                    </a>
                </article>

                <article class="contact-card">
                    <h3>Für Startups</h3>
                    <p>Wir helfen dir, deine Geschäftsidee klar vorzustellen und dich auf Gespräche mit Investoren vorzubereiten.</p>
                    <ul>
                        <li>Geschäftsidee und Team verständlich präsentieren</li>
                        <li>Finanzierungsbedarf und Mittelverwendung erklären</li>
                        <li>Startup-Profil und Pitch vorbereiten</li>
                    </ul>
                    <a class="button button-dark contact-email-button"
                    href="<?= contactEscape('mailto:' . $recipient . '?subject=' . rawurlencode('Kostenloses Erstgespräch für Startups')) ?>">
                    E-Mail als Gründer schreiben <span aria-hidden="true">↗</span>
                   </a>
                </article>
            </div>
        </section>

        <?php require __DIR__ . '/../includes/contact-form.php'; ?>
    </main>

    <?php require __DIR__ . '/../includes/footer.html'; ?>
</body>
</html>