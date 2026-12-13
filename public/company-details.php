<?php
// Detailansicht mit Startup-Profil und Finanzierungsstand.
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
header('Content-Type: text/html; charset=UTF-8');

require_once __DIR__ . '/../src/logger.php';
require_once __DIR__ . '/../src/repositories/StartupRepo.php';
require_once __DIR__ . '/../src/services/StartupService.php';

use App\Logger;

$logger = new Logger(__DIR__ . '/../logs/app.log');

$pdo = require __DIR__ . '/../config/db.php';
if (!($pdo instanceof PDO) && isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
    $pdo = $GLOBALS['pdo'];
}

if (!($pdo instanceof PDO)) {
    $logger->error('Database PDO instance missing in public/company-details.php');
    http_response_code(500);
    exit('Datenbankverbindung nicht verfügbar.');
}

$rawId = $_GET['id'] ?? '';
$companyId = is_string($rawId) && ctype_digit($rawId) ? (int) $rawId : 0;

$service = new StartupService(new StartupRepo($pdo, $logger));
$company = $service->getCompanyDetails($companyId);

if ($company === null) {
    http_response_code(404);
}

function escape(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= $company !== null ? escape($company['tagline'] ?: $company['name']) : 'Unternehmensprofil auf StartConnect' ?>">
    <title><?= $company !== null ? escape($company['name']) . ' · StartConnect' : 'Unternehmen nicht gefunden · StartConnect' ?></title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <a class="skip-link" href="#main">Zum Inhalt springen</a>

    <?php require __DIR__ . '/../includes/header.php'; ?>

    <main id="main">
        <?php if ($company === null): ?>
            <section class="container company-detail-empty">
                <h1>Unternehmen nicht gefunden</h1>
                <p>Das angeforderte Startup-Profil existiert nicht oder wurde noch nicht freigegeben.</p>
                <a class="button button-dark" href="startups-entdecken.php">Zurück zur Übersicht</a>
            </section>
        <?php else: ?>
            <section class="contact-hero" aria-labelledby="company-title">
                <div class="container">
                    <a class="company-back-link" href="startups-entdecken.php">← Zurück zu allen Startups</a>
                    <div class="company-detail-header">
                        <span class="startup-logo company-detail-logo" aria-hidden="true"><?= escape($company['initials']) ?></span>
                        <div>
                            <span class="industry"><?= escape($company['category']) ?></span>
                            <h1 id="company-title"><?= escape($company['name']) ?></h1>
                            <?php if ($company['tagline'] !== ''): ?>
                                <p class="contact-lead"><?= escape($company['tagline']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="container contact-section company-detail-grid" aria-label="Unternehmensdetails">
                <div class="company-detail-main">
                    <article class="contact-card">
                        <h2>Geschäftsidee &amp; Vision</h2>
                        <p class="company-description"><?= nl2br(escape($company['description'])) ?></p>
                    </article>

                    <article class="contact-card">
                        <h2>Gründerteam</h2>
                        <h3><?= escape($company['founder_name']) ?></h3>
                        <p><?= nl2br(escape($company['founder_bio'])) ?></p>
                    </article>
                </div>

                <aside class="company-detail-sidebar">
                    <article class="contact-card">
                        <h3>Finanzierungsdaten</h3>

                        <div class="funding-summary">
                            <?php if ($company['progress_pct'] !== ''): ?>
                                <div class="funding-summary-heading">
                                    <span>Finanzierungsfortschritt</span>
                                    <strong><?= escape($company['progress_pct']) ?> %</strong>
                                </div>
                                <progress class="funding-progress" max="100" value="<?= escape($company['progress_pct']) ?>"
                                          aria-label="Finanzierungsfortschritt"></progress>
                            <?php endif; ?>

                            <dl class="funding-figures">
                                <div><dt>Investiert</dt><dd><?= escape($company['raised_amount']) ?></dd></div>
                                <div><dt>Finanzierungsziel</dt><dd><?= escape($company['funding_goal']) ?></dd></div>
                                <div><dt>Noch offen</dt><dd><?= escape($company['remaining_amount']) ?></dd></div>
                            </dl>
                        </div>

                        <dl class="company-metrics">
                            <div>
                                <dt>Unternehmensbewertung</dt>
                                <dd><?= escape($company['company_valuation']) ?></dd>
                            </div>
                            <div>
                                <dt>Mindestinvestment</dt>
                                <dd><?= escape($company['minimum_investment']) ?></dd>
                            </div>
                            <div>
                                <dt>Erwartete Rendite</dt>
                                <dd><?= escape($company['profit_return_pct']) ?></dd>
                            </div>
                            <div>
                                <dt>Standort</dt>
                                <dd><?= escape($company['address']) ?></dd>
                            </div>
                            <div>
                                <dt>Telefon</dt>
                                <dd><?= escape($company['telephone']) ?></dd>
                            </div>
                        </dl>

                        <section id="anteilsrechner" class="funding-calculator" aria-labelledby="anteilsrechner-titel">
                            <h3 id="anteilsrechner-titel">Möglichen Anteil berechnen</h3>
                            <?php if ((float) $company['valuation_value'] > 0): ?>
                                <label for="anteilsbetrag">Dein Beispielbetrag in Euro</label>
                                <input id="anteilsbetrag" type="number" inputmode="decimal" step="0.01"
                                       min="<?= escape($company['minimum_value']) ?>"
                                       value="<?= escape($company['minimum_value']) ?>"
                                       data-valuation="<?= escape($company['valuation_value']) ?>">
                                <p>
                                    <strong>Geschätzter Anteil</strong>
                                    <output id="anteil-ergebnis" for="anteilsbetrag" aria-live="polite"></output>
                                </p>
                                <small>
                                    Für die Beispielrechnung gilt die angezeigte Bewertung als Wert nach der Finanzierung.
                                    Der tatsächliche Anteil ergibt sich aus den Bedingungen des Angebots.
                                </small>
                            <?php else: ?>
                                <p>Die Unternehmensbewertung für dieses Startup liegt noch nicht vor.</p>
                            <?php endif; ?>
                        </section>

                        <a class="button button-dark company-cta-btn"
                           href="<?= escape('invest.php?company_id=' . rawurlencode($company['id'])) ?>">
                            Interessiert <span aria-hidden="true">↗</span>
                        </a>
                    </article>
                </aside>
            </section>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/../includes/footer.html'; ?>
    <script>
        const anteilsbetrag = document.getElementById('anteilsbetrag');

        if (anteilsbetrag) {
            const ergebnis = document.getElementById('anteil-ergebnis');
            const bewertung = Number(anteilsbetrag.dataset.valuation);
            const minimum = Number(anteilsbetrag.min);
            const euro = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR' });
            const prozent = new Intl.NumberFormat('de-DE', {
                style: 'percent', maximumFractionDigits: 6
            });

            function anteilBerechnen() {
                const betrag = anteilsbetrag.valueAsNumber;

                if (!Number.isFinite(betrag) || betrag < minimum) {
                    ergebnis.textContent = 'Mindestens ' + euro.format(minimum) + ' eingeben.';
                    return;
                }

                if (betrag > bewertung) {
                    ergebnis.textContent = 'Der Betrag liegt über der Unternehmensbewertung.';
                    return;
                }

                ergebnis.textContent = prozent.format(betrag / bewertung);
            }

            anteilsbetrag.addEventListener('input', anteilBerechnen);
            anteilBerechnen();
        }
    </script>
</body>
</html>