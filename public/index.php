<?php
// Startseite mit Startup-Übersicht und Filtern.
declare(strict_types=1);
require_once __DIR__ . '/../includes/session.php';
header('Content-Type: text/html; charset=UTF-8');

require_once __DIR__ . '/../src/logger.php';
require_once __DIR__ . '/../src/repositories/StartupRepo.php';
require_once __DIR__ . '/../src/services/StartupService.php';

use App\Logger;

$showDirectory = defined('STARTCONNECT_DIRECTORY');
$directoryInvestorId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$canSaveStartups = $showDirectory && $directoryInvestorId !== false
    && ($_SESSION['user_role'] ?? '') === 'investor';
$savedStartupIds = [];

if ($showDirectory) {
    $logger = new Logger(__DIR__ . '/../logs/app.log');

    $pdo = require __DIR__ . '/../config/db.php';
    if (!($pdo instanceof PDO) && isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
        $pdo = $GLOBALS['pdo'];
    }

    if (!($pdo instanceof PDO)) {
        $logger->error('Database PDO instance missing in public/index.php');
        http_response_code(500);
        exit('Datenbankverbindung nicht verfügbar.');
    }

    $service = new StartupService(new StartupRepo($pdo, $logger));

    // Branche-Filter
    $categories = $service->getCategories();
    $selectedCategory = $service->resolveSelectedCategory(
        $_GET['branche'] ?? '',
        $categories
    );

    // Budget-Filter
    $budgetRanges = $service->getBudgetRanges();
    $selectedBudget = $service->resolveSelectedBudget(
        $_GET['budget'] ?? '',
        $budgetRanges
    );

    // Gewählten Budgetbereich ermitteln
    $budgetRange = $selectedBudget !== '' ? $budgetRanges[$selectedBudget] : null;

    // Startups laden
    $companies = $service->getCompanyCards(
        $selectedCategory !== '' ? $selectedCategory : null,
        $budgetRange['min'] ?? null,
        $budgetRange['max'] ?? null
    );

    if ($canSaveStartups) {
        $favorites = $pdo->prepare('SELECT company_id FROM favorite_companies WHERE user_id = ?');
        $favorites->execute([$directoryInvestorId]);
        $savedStartupIds = array_fill_keys($favorites->fetchAll(PDO::FETCH_COLUMN), true);
    }
}


$reviews = [
    [
        'author' => 'Dr. Markus Weber',
        'role'   => 'Business Angel · München',
        'rating' => 5,
        'quote'  => 'Über StartConnect habe ich zwei stark aufgestellte CleanTech-Teams kennengelernt. Die strukturierten Profile sparen enorm viel Zeit bei der Vorauswahl.',
    ],
    [
        'author' => 'Elena Lindner',
        'role'   => 'Co-Founderin · GreenGrid GmbH',
        'rating' => 5,
        'quote'  => 'Unser Profil war in wenigen Minuten online. Schon in der ersten Woche hatten wir drei qualifizierte Gespräche mit branchenerfahrenen Investoren.',
    ],
    [
        'author' => 'Jonas Hartmann',
        'role'   => 'Seed-Investor · Hamburg',
        'rating' => 4,
        'quote'  => 'Klare Kennzahlen, direkter Kontakt zu den Gründerteams und kein unnötiger Ballast. Genau so wünsche ich mir eine Plattform für Frühphasen-Investments.',
    ],
];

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
    <meta name="description" content="StartConnect bringt Gründerteams und Investoren zusammen. Entdecke Startup-Profile nach Branche, Team und Finanzierungsbedarf.">
    <title><?= $showDirectory ? 'Startups entdecken · StartConnect' : 'StartConnect – Startups und Investoren zusammenbringen' ?></title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <a class="skip-link" href="#main">Zum Inhalt springen</a>

    <?php require __DIR__ . '/../includes/header.php'; ?>

    <main id="main">
        <?php if ($showDirectory): ?>
            <section class="hero hero-photo-banner hero-photo-directory" aria-labelledby="hero-title">
                <div class="container hero-inner">
                    <div class="hero-copy">
                        <p class="eyebrow">Startup-Übersicht</p>
                        <h1 id="hero-title">Startups <em>entdecken.</em></h1>
                        <p>Finde Projekte nach Branche und Finanzierungsbedarf.</p>
                        <div class="hero-actions">
                            <a class="button button-primary" href="#startups">Projekte ansehen ↓</a>
                        </div>
                    </div>
                </div>
            </section>
        <?php else: ?>
        <section class="hero hero-photo-banner hero-photo-home" aria-labelledby="hero-title">
            <div class="container hero-inner">
                <div class="hero-copy">
                    <p class="eyebrow"><span aria-hidden="true"></span> Für Gründerteams und Investoren</p>
                    <h1 id="hero-title">Gute Ideen brauchen <em>passende Partner.</em></h1>
                    <p>Entdecke Startups nach Branche, lerne ihre Teams kennen und finde heraus, welche Projekte zu deinem Investmentfokus passen.</p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="startups-entdecken.php">Startups entdecken <span aria-hidden="true">↗</span></a>
                        <a class="text-link" href="#ablauf">Für Gründerteams <span aria-hidden="true">↓</span></a>
                    </div>
                </div>

            </div>
        </section>

        <?php endif; ?>

        <?php if ($showDirectory): ?>
        <section id="startups" class="directory container" aria-labelledby="directory-title">
            <div class="section-heading">
                <div>
                    <h2 id="directory-title">Startups entdecken</h2>
                    <p>Unternehmensprofile aus der Datenbank mit Branche, Team und Finanzierungsbedarf.</p>
                </div>
             <form class="filter" method="get" action="startups-entdecken.php#startups">
               <div class="filter-controls">

                  <div class="filter-group">
                   <label for="industry">Branche</label>
                    <select id="industry" name="branche">
                   <option value="">Alle Branchen</option>

                    <?php foreach ($categories as $category): ?>
                     <option value="<?= escape($category) ?>"
                        <?= $category === $selectedCategory ? 'selected' : '' ?>>
                        <?= escape($category) ?>
                    </option>
                <?php endforeach; ?>
            </select>
         </div>

        <div class="filter-group">
            <label for="budget">Finanzierungsbedarf</label>
            <select id="budget" name="budget">
                <option value="">Alle Budgets</option>

                <?php foreach ($budgetRanges as $key => $range): ?>
                    <option value="<?= escape($key) ?>"
                        <?= $key === $selectedBudget ? 'selected' : '' ?>>
                        <?= escape($range['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="button button-dark" type="submit">
            Filtern
        </button>
        </div>

        

    </div>
</form>
            </div>

            <p class="result-count">
                <?= count($companies) ?> <?= count($companies) === 1 ? 'Profil' : 'Profile' ?>
                <?php if ($selectedCategory !== ''): ?>
                    <span>in <?= escape($selectedCategory) ?></span>
                <?php endif; ?>
                <?php if ($selectedBudget !== ''): ?>
                    <span>.<?= escape($budgetRange['label'])?></span>
                    <?php endif;  ?>
            </p>

            <div class="startup-grid">
                <?php foreach ($companies as $company): ?>
                    <?php $detailUrl = 'company-details.php?id=' . rawurlencode($company['id']); ?>
                    <?php
                    $bildpfade = [];
                    foreach (['cover_path', 'logo_path'] as $feld) {
                        $uploadUrl = $company[$feld === 'cover_path' ? 'cover_url' : 'logo_url'];
                        if ($uploadUrl !== '') {
                            $bildpfade[$feld] = $uploadUrl;
                            continue;
                        }

                        $pfad = $company[$feld];
                        $bildpfade[$feld] = preg_match('~^images/startups/[a-zA-Z0-9_-]+[.](webp|png|jpe?g)$~i', $pfad)
                            && is_file(__DIR__ . '/' . $pfad)
                            ? $pfad
                            : '';
                    }
                    ?>
                    <article class="startup-card startup-card-clickable" data-href="<?= escape($detailUrl) ?>">
                        <div class="startup-card-media">
                            <?php if ($bildpfade['cover_path'] !== ''): ?>
                                <img class="startup-card-cover" src="<?= escape($bildpfade['cover_path']) ?>"
                                     alt="" loading="lazy" decoding="async">
                            <?php endif; ?>

                            <div class="startup-card-logo" aria-hidden="true">
                                <?php if ($bildpfade['logo_path'] !== ''): ?>
                                    <img src="<?= escape($bildpfade['logo_path']) ?>"
                                         alt="" loading="lazy" decoding="async">
                                <?php else: ?>
                                    <span><?= escape($company['initials']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card-top">
                            <span class="industry"><?= escape($company['category']) ?></span>
                            <span class="location"><?= escape($company['address']) ?></span>
                            <?php if ($canSaveStartups): ?>
                                <?php $isSaved = isset($savedStartupIds[$company['id']]); ?>
                                <form method="post" action="../actions/toggle-favorite.php"
                                      class="favorite-toggle-form directory-favorite">
                                    <input type="hidden" name="company_id" value="<?= escape($company['id']) ?>">
                                    <input type="hidden" name="return_to" value="directory">
                                    <button type="submit" class="heart-btn<?= $isSaved ? ' is-favorited' : '' ?>"
                                            aria-pressed="<?= $isSaved ? 'true' : 'false' ?>"
                                            aria-label="<?= escape($company['name']) ?> in der Merkliste">
                                        <span class="heart-icon" aria-hidden="true"><?= $isSaved ? '♥' : '♡' ?></span>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <h3>
                            <a class="startup-card-link" href="<?= escape($detailUrl) ?>">
                                <?= escape($company['name']) ?>
                            </a>
                        </h3>
                        <p class="startup-idea"><?= escape($company['summary']) ?></p>
                        <div class="funding-summary" data-funding-id="<?= escape($company['id']) ?>">
                            <div data-funding-fortschritt <?= $company['progress_pct'] === '' ? 'hidden' : '' ?>>
                                <div class="funding-summary-heading">
                                    <span>Finanzierungsfortschritt</span>
                                    <strong><?= escape($company['progress_pct']) ?> %</strong>
                                </div>
                                <progress class="funding-progress" max="100" value="<?= escape($company['progress_pct'] !== '' ? $company['progress_pct'] : '0') ?>"
                                          aria-label="Finanzierungsfortschritt"></progress>
                            </div>

                            <dl class="funding-figures">
                                <div><dt>Investiert</dt><dd data-funding-investiert><?= escape($company['raised_amount']) ?></dd></div>
                                <div><dt>Finanzierungsziel</dt><dd data-funding-ziel><?= escape($company['funding_goal']) ?></dd></div>
                                <div><dt>Noch offen</dt><dd data-funding-offen><?= escape($company['remaining_amount']) ?></dd></div>
                            </dl>
                        </div>
                        <a class="text-link funding-calculator-link" href="<?= escape($detailUrl) ?>#anteilsrechner">
                            Anteil berechnen <span aria-hidden="true">↗</span>
                        </a>
                        <details>
                            <summary>Team kennenlernen</summary>
                            <p><?= escape($company['team']) ?></p>
                        </details>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <?php else: ?>
        <section id="ablauf" class="process" aria-labelledby="process-title">
            <div class="container process-inner">
                <h2 id="process-title">So funktioniert StartConnect</h2>
                <div class="process-grid">
                    <article>
                        <span class="step-icon" aria-hidden="true">✎</span>
                        <h3>Profil erstellen</h3>
                        <p>Gründerteams stellen ihre Geschäftsidee, ihr Team und ihren Finanzierungsbedarf vor.</p>
                    </article>
                    <article>
                        <span class="step-icon" aria-hidden="true">⌕</span>
                        <h3>Projekte entdecken</h3>
                        <p>Investoren filtern nach Branche und lesen die Profile, die zu ihrem Fokus passen.</p>
                    </article>
                    <article>
                        <span class="step-icon" aria-hidden="true">↗</span>
                        <h3>Kontakt aufnehmen</h3>
                        <p>Investoren senden bei Interesse eine Anfrage. Gründerteams verwalten diese in ihrem Benutzerbereich.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="bewertungen" class="reviews-section container" aria-labelledby="reviews-title">
            <div class="section-heading">
                <div>
                    <h2 id="reviews-title">Stimmen aus unserem Netzwerk</h2>
                    <p>Erfahrungen von Gründerteams und Investoren auf StartConnect.</p>
                </div>
            </div>

            <div class="reviews-grid">
                <?php foreach ($reviews as $review): ?>
                    <?php
                    $rating = max(1, min(5, (int) $review['rating']));
                    $stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
                    ?>
                    <article class="review-card">
                        <p class="review-stars" aria-label="<?= $rating ?> von 5 Sternen"><?= $stars ?></p>
                        <blockquote class="review-quote">„<?= escape($review['quote']) ?>“</blockquote>
                        <div class="review-author">
                            <strong><?= escape($review['author']) ?></strong>
                            <span><?= escape($review['role']) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/../includes/footer.html'; ?>

    <script>
    document.querySelectorAll('.startup-card-clickable[data-href]').forEach((card) => {
        card.addEventListener('click', (event) => {
            if (event.target.closest('a, summary, details, button, .favorite-toggle-form')) {
                return;
            }
            window.location.href = card.dataset.href;
        });
    });
    </script>
    <?php if ($canSaveStartups): ?>
        <p id="favorite-feedback" class="visually-hidden" role="status"></p>
        <script src="favorite-toggle.js" defer></script>
    <?php endif; ?>
    <script src="funding-live.js" defer></script>
</body>
</html>
