<?php
// Öffentliche Seite mit dem Impressum.
declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Impressum · StartConnect</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <a class="skip-link" href="#inhalt">Zum Inhalt springen</a>

    <?php require __DIR__ . '/../includes/header.php'; ?>

    <main id="inhalt" class="container legal-page">
        <h1>Impressum</h1>
        <p><strong>Musterimpressum für das Projekt StartConnect</strong></p>

        <div class="legal-grid">
            <section aria-labelledby="anbieter">
                <h2 id="anbieter">Anbieter</h2>
                <p>
                    StartConnect GmbH<br>
                    Bismarckstraße 2<br>
                    30173 Hannover
                </p>
            </section>

            <section aria-labelledby="kontakt">
                <h2 id="kontakt">Kontakt</h2>
                <p>
                    E-Mail:
                    <a href="mailto:start.connect@gmx.de">start.connect@gmx.de</a><br>
                    Telefon:
                    <a href="tel:+491571234567">+49 157 1234567</a>
                </p>
            </section>
            <section class="company-info" aria-labelledby="register">
             <h2 id="register">Unternehmensangaben</h2>
            <p>
            Geschäftsführung: Ghassen Guefrach, Savitha Muthuramalingam, Marwa Alyasseen<br>
            Registergericht: Amtsgericht Hannover<br>
            Handelsregisternummer: HRB 000000<br>
            Umsatzsteuer-ID: DE000000000
           </p>
           </section>
        </div>
    </main>

    <?php require __DIR__ . '/../includes/footer.html'; ?>
</body>
</html>