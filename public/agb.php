<?php
// Öffentliche Seite mit den Allgemeinen Geschäftsbedingungen.
declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Allgemeine Geschäftsbedingungen · StartConnect</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <a class="skip-link" href="#inhalt">Zum Inhalt springen</a>
    <?php require __DIR__ . '/../includes/header.php'; ?>

    <main id="inhalt" class="container agb-page">
        <header class="agb-hero">
            <h1>Allgemeine Geschäftsbedingungen</h1>
            <p>So funktioniert StartConnect für Startups und Investoren.</p>
            <p class="agb-notice">Projektentwurf für die Demo. Die folgenden Gebühren und Beteiligungen beschreiben das geplante Modell.</p>
        </header>

        <nav class="agb-nav" aria-label="Abschnitte der Geschäftsbedingungen">
            <a href="#startups">Für Startups</a>
            <a href="#investoren">Für Investoren</a>
            <a href="#ablauf">Ablauf und Risiken</a>
        </nav>

        <div class="agb-grid">
            <section id="plattformnutzung" class="agb-card agb-wide" aria-labelledby="agb-plattformnutzung">
                <h2 id="agb-plattformnutzung">Abwicklung über StartConnect</h2>
                <p>Wir bitten Investorinnen und Investoren sowie Startup-Teams, Investitionen, die über StartConnect angebahnt wurden, über den auf der Plattform vorgesehenen Ablauf abzuwickeln. Verwenden Sie für Überweisungen die Zahlungsinformationen zum jeweiligen Antrag.</p>
                <p>Bei einer Umgehung dieses Ablaufs behält sich StartConnect vor, den Vorgang zu prüfen und bestehende vertragliche Ansprüche im rechtlich zulässigen Umfang geltend zu machen.</p>
            </section>

            <section id="startups" class="agb-card" aria-labelledby="agb-startups">
                <h2 id="agb-startups">Für Startups</h2>
                <p class="agb-rate">2 % Unternehmensanteile</p>
                <p>Wenn sich ein Startup für das StartConnect-Angebot registriert, sieht das geplante Modell eine Beteiligung von StartConnect in Höhe von <strong>2 % am Startup</strong> als Vergütung vor.</p>
                <p>Vor der Freischaltung klären StartConnect und das Startup in einer gesonderten Vereinbarung, wie die 2 % berechnet werden, wann die Beteiligung wirksam wird und welche Rechte damit verbunden sind. Das Absenden des Formulars allein überträgt keine Anteile.</p>
                <p>Das Startup stellt sein Unternehmen, seinen Finanzierungsbedarf und sein Angebot vollständig und richtig dar und hält die Angaben aktuell.</p>
            </section>

            <section id="investoren" class="agb-card" aria-labelledby="agb-investoren">
                <h2 id="agb-investoren">Für Investoren</h2>
                <p class="agb-rate">2 % Plattformgebühr</p>
                <p>Bei einer abgeschlossenen Investition berechnet StartConnect eine Gebühr von <strong>2 % des Anlagebetrags</strong>. Sie kommt zum gewünschten Anlagebetrag hinzu.</p>
                <h3>Beispiel für 2.000 € Anlagebetrag</h3>
                <dl class="agb-breakdown">
                    <div><dt>Anlagebetrag für das Startup</dt><dd>2.000 €</dd></div>
                    <div><dt>Plattformgebühr für StartConnect</dt><dd>40 €</dd></div>
                    <div class="agb-total"><dt>Gesamtbetrag</dt><dd>2.040 €</dd></div>
                </dl>
                <p>Der mögliche Anteil am Startup richtet sich nach dem Anlagebetrag von 2.000 € und den Bedingungen des konkreten Angebots.</p>
            </section>

            <section id="ablauf" class="agb-card agb-wide" aria-labelledby="agb-ablauf">
                <h2 id="agb-ablauf">Vom Profil bis zur Investition</h2>
                <ol>
                    <li>Startups erstellen ein Profil. StartConnect prüft es vor der Veröffentlichung.</li>
                    <li>Investoren lesen das Angebot und senden bei Interesse eine Anfrage.</li>
                    <li>Für einen späteren verbindlichen Abschluss sollen Anlagebetrag, Gebühr, Gesamtbetrag und Anlagebedingungen vorab angezeigt werden. Das aktuelle Formular erfasst eine Anfrage.</li>
                </ol>
                <p><strong>Risiken:</strong> Der Anteilsrechner zeigt eine Schätzung. Beteiligungen an Startups können zum Verlust des eingesetzten Kapitals führen. Aussagen zur erwarteten Rendite sind keine Garantie.</p>
                <p>Fragen zum Modell? <a href="kontakt.php">Kontaktiere StartConnect</a>. Informationen zur Verarbeitung personenbezogener Daten findest du unter <a href="datenschutz.php">Datenschutz</a>.</p>
            </section>
        </div>
    </main>

    <?php require __DIR__ . '/../includes/footer.html'; ?>
</body>
</html>