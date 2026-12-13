<?php
// Investorenbereich für Favoriten, Anfragen und PDF-Dokumente.
declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';

// Nur angemeldete Investoren dürfen diese Seite öffnen.
$investorId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($investorId === false) {
    header('Location: login.php', true, 302);
    exit;
}

if (($_SESSION['user_role'] ?? '') !== 'investor') {
    http_response_code(403);
    echo 'Dieses Dashboard ist für Investor-Konten. <a href="index.php">Zur Startseite</a>';
    exit;
}

header('Cache-Control: private, no-store');

function dashboardEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function dashboardEuro(string|int|float $value): string
{
    return number_format((float) $value, 2, ',', '.') . ' €';
}

function dashboardQuery(PDO $pdo, string $sql, array $params): PDOStatement
{
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement;
}

$e = 'dashboardEscape';
// Liest die Filter für die Übersicht der Investitionen.
$search = $_GET['suche'] ?? '';
$search = is_string($search) && strlen($search) <= 400 ? trim($search) : '';
$category = $_GET['branche'] ?? '';
$category = is_string($category) ? $category : '';
$status = $_GET['status'] ?? '';
$status = is_string($status) ? $status : '';

$statusLabels = ['approved' => 'Bestätigt', 'pending' => 'Ausstehend', 'rejected' => 'Abgelehnt'];
$documentFilters = [];
foreach (['confirmations', 'payments'] as $groupKey) {
    $query = $_GET[$groupKey] ?? '';
    $documentFilters[$groupKey] = is_string($query) && strlen($query) <= 400 ? trim($query) : '';
}
$paymentRequests = [];
$projects = $favorites = $recommendations = $categories = [];
$summary = ['approved_total' => '0', 'pending_total' => '0', 'approved_count' => 0];
$loadError = false;

try {
    $pdo = require __DIR__ . '/../config/db.php';

    // Lädt die Anträge des Kontos für die beiden PDF-Listen.
    $payments = $pdo->prepare('SELECT i.id, COALESCE(i.payment_company, c.name) AS payment_company,
               i.investment_amount, i.status, i.payment_received_at, i.payment_iban IS NULL AS legacy
        FROM investments i JOIN companies c ON c.id = i.company_id
        WHERE i.investor_user_id = ? AND (i.payment_iban IS NOT NULL OR i.status = \'approved\')
        ORDER BY i.id DESC');
    $payments->execute([(int) $_SESSION['user_id']]);
    $paymentRequests = $payments->fetchAll(PDO::FETCH_ASSOC);

    $summary = dashboardQuery($pdo, <<<'SQL'
        SELECT
            COALESCE(SUM(CASE WHEN status = 'approved' THEN investment_amount ELSE 0 END), 0) AS approved_total,
            COALESCE(SUM(CASE WHEN status = 'pending' THEN investment_amount ELSE 0 END), 0) AS pending_total,
            COUNT(DISTINCT CASE WHEN status = 'approved' THEN company_id END) AS approved_count
        FROM investments
        WHERE investor_user_id = :investor
        SQL, ['investor' => $investorId])->fetch(PDO::FETCH_ASSOC);

    $categories = dashboardQuery($pdo, <<<'SQL'
        SELECT DISTINCT c.category
        FROM investments i
        JOIN companies c ON c.id = i.company_id
        WHERE i.investor_user_id = :investor
        ORDER BY c.category
        SQL, ['investor' => $investorId])->fetchAll(PDO::FETCH_COLUMN);

    $category = in_array($category, $categories, true) ? $category : '';
    $status = isset($statusLabels[$status]) ? $status : '';

    // Begrenzt die Übersicht auf das eigene Konto und die gewählten Filter.
    $conditions = ['i.investor_user_id = :investor'];
    $params = ['investor' => $investorId];
    if ($search !== '') {
        $conditions[] = 'LOCATE(LOWER(:search), LOWER(c.name)) > 0';
        $params['search'] = $search;
    }
    if ($category !== '') {
        $conditions[] = 'c.category = :category';
        $params['category'] = $category;
    }

    $sql = <<<'SQL'
        SELECT c.id, c.name, c.category,
            SUM(CASE WHEN i.status = 'approved' THEN i.investment_amount ELSE 0 END) AS approved_amount,
            SUM(CASE WHEN i.status = 'pending' THEN i.investment_amount ELSE 0 END) AS pending_amount,
            SUM(CASE WHEN i.status = 'rejected' THEN 1 ELSE 0 END) AS rejected_count,
            COUNT(*) AS request_count,
            MAX(i.created_at) AS latest
        FROM investments i
        JOIN companies c ON c.id = i.company_id
        SQL;
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
    $sql .= ' GROUP BY c.id, c.name, c.category';
    if ($status !== '') {
        $sql .= ' HAVING SUM(CASE WHEN i.status = :status THEN 1 ELSE 0 END) > 0';
        $params['status'] = $status;
    }
    $sql .= ' ORDER BY latest DESC, c.id DESC';
    $projects = dashboardQuery($pdo, $sql, $params)->fetchAll(PDO::FETCH_ASSOC);

    // Lädt die gespeicherten Startup-Profile des Investors.
    $favorites = dashboardQuery($pdo, <<<'SQL'
        SELECT c.id, c.name, c.tagline, c.category, c.cover_path, c.logo_path,
            EXISTS (SELECT 1 FROM company_images ci WHERE ci.company_id = c.id AND ci.kind = 'cover') AS has_cover,
            EXISTS (SELECT 1 FROM company_images ci WHERE ci.company_id = c.id AND ci.kind = 'logo') AS has_logo
        FROM favorite_companies f
        JOIN companies c ON c.id = f.company_id
        WHERE f.user_id = :favorite_user AND c.status = 'approved'
        ORDER BY f.created_at DESC, c.id DESC
        SQL, ['favorite_user' => $investorId])->fetchAll(PDO::FETCH_ASSOC);

    $recommendations = dashboardQuery($pdo, <<<'SQL'
        SELECT c.id, c.name, c.tagline, c.category, c.cover_path, c.logo_path,
            EXISTS (SELECT 1 FROM company_images ci WHERE ci.company_id = c.id AND ci.kind = 'cover') AS has_cover,
            EXISTS (SELECT 1 FROM company_images ci WHERE ci.company_id = c.id AND ci.kind = 'logo') AS has_logo,
            EXISTS (
                SELECT 1 FROM favorite_companies f
                JOIN companies preferred ON preferred.id = f.company_id
                WHERE f.user_id = :interest_user AND preferred.category = c.category
            ) OR EXISTS (
                SELECT 1 FROM investments i
                JOIN companies preferred ON preferred.id = i.company_id
                WHERE i.investor_user_id = :portfolio_user AND i.status IN ('pending', 'approved')
                  AND preferred.category = c.category
            ) AS matching_category
        FROM companies c
        WHERE c.status = 'approved'
          AND NOT EXISTS (
              SELECT 1 FROM investments i
              WHERE i.company_id = c.id AND i.investor_user_id = :exclude_investments
          )
          AND NOT EXISTS (
              SELECT 1 FROM favorite_companies f
              WHERE f.company_id = c.id AND f.user_id = :exclude_favorites
          )
        ORDER BY matching_category DESC, c.created_at DESC, c.id DESC
        LIMIT 6
        SQL, [
            'interest_user' => $investorId, 'portfolio_user' => $investorId,
            'exclude_investments' => $investorId, 'exclude_favorites' => $investorId,
        ])->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    error_log('Investor dashboard: ' . $error->getMessage());
    http_response_code(503);
    $loadError = true;
}
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Investoren-Dashboard · StartConnect</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <a class="skip-link" href="#inhalt">Zum Inhalt springen</a>
    <?php require __DIR__ . '/../includes/header.php'; ?>
    <main id="inhalt" class="idash">
        <div class="idash-hero">
            <div class="container">
                <h1>Investoren-Dashboard</h1>
                <p>Deine Investitionen, gespeicherten Startups und neue Profile auf einen Blick.</p>
            </div>
        </div>

        <div class="container idash-main">
            <?php if ($loadError): ?>
                <p class="idash-section idash-error" role="alert">Dein Dashboard konnte gerade nicht geladen werden. Bitte versuche es später erneut.</p>
            <?php else: ?>
                <dl class="idash-stats" aria-label="Übersicht deiner Investitionen">
                    <div class="idash-stat"><dt>Bestätigte Investitionen</dt><dd><?= dashboardEuro($summary['approved_total']) ?></dd></div>
                    <div class="idash-stat"><dt>Startups mit bestätigter Investition</dt><dd><?= (int) $summary['approved_count'] ?></dd></div>
                    <div class="idash-stat"><dt>Ausstehende Anträge</dt><dd><?= dashboardEuro($summary['pending_total']) ?></dd></div>
                </dl>

                <?php
                // Teilt die Anträge in Zahlungsübersichten und Bestätigungen auf.
                $documentGroups = [
                    'confirmations' => [
                        'title' => 'Bestätigte Investitionen',
                        'rows' => [],
                        'empty' => 'Nach der Admin-Freigabe findest du hier deine Bestätigung.',
                    ],
                    'payments' => [
                        'title' => 'Zahlungsübersichten',
                        'rows' => [],
                        'empty' => 'Hier erscheinen deine Zahlungsübersichten.',
                    ],
                ];

                foreach ($paymentRequests as $request) {
                    if (($request['status'] ?? '') === 'approved') {
                        $documentGroups['confirmations']['rows'][] = $request;
                    }

                    if (!$request['legacy']) {
                        $documentGroups['payments']['rows'][] = $request;
                    }
                }

                $portfolioFilters = ['suche' => $search, 'branche' => $category, 'status' => $status];
                ?>
                <div class="idash-documents" id="dokumente">
                    <?php foreach ($documentGroups as $groupKey => $group): ?>
                        <?php
                        $documentSearch = $documentFilters[$groupKey];
                        $otherGroup = $groupKey === 'confirmations' ? 'payments' : 'confirmations';
                        $preservedFilters = $portfolioFilters + [$otherGroup => $documentFilters[$otherGroup]];
                        $rows = array_filter($group['rows'], static function (array $request) use ($documentSearch): bool {
                            $id = (string) $request['id'];

                            return $documentSearch === ''
                                || mb_stripos($request['payment_company'], $documentSearch, 0, 'UTF-8') !== false
                                || strcasecmp('SC-' . $id, $documentSearch) === 0
                                || $id === $documentSearch;
                        });
                        ?>
                        <section class="idash-section idash-document-section" id="<?= $e($groupKey) ?>" aria-labelledby="<?= $e($groupKey) ?>-title">
                            <h2 id="<?= $e($groupKey) ?>-title"><?= $e($group['title']) ?></h2>
                            <div class="idash-panel idash-document-panel">
                                <form class="idash-filter idash-document-filter" method="get" action="dashboard-investoren.php#<?= $e($groupKey) ?>">
                                    <?php foreach ($preservedFilters as $name => $value): ?>
                                        <input type="hidden" name="<?= $e($name) ?>" value="<?= $e($value) ?>">
                                    <?php endforeach; ?>
                                    <label for="<?= $e($groupKey) ?>-search">Startup oder Rechnungsnummer
                                        <input id="<?= $e($groupKey) ?>-search" type="search" name="<?= $e($groupKey) ?>"
                                               value="<?= $e($documentSearch) ?>" maxlength="100" placeholder="z. B. FrachtFenster oder SC-1035">
                                    </label>
                                    <button class="button button-dark" type="submit">Filtern</button>
                                    <?php if ($documentSearch !== ''): ?>
                                        <a href="?<?= $e(http_build_query($preservedFilters)) ?>#<?= $e($groupKey) ?>">Filter zurücksetzen</a>
                                    <?php endif; ?>
                                </form>
                                <?php if (!$rows): ?>
                                    <p><?= $e($documentSearch === '' ? $group['empty'] : 'Keine passenden Dokumente gefunden.') ?></p>
                                <?php else: ?>
                                    <div class="idash-table-wrap" tabindex="0" role="region" aria-labelledby="<?= $e($groupKey) ?>-title">
                                        <table class="idash-table">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Startup</th>
                                                    <th scope="col">Rechnungsnummer</th>
                                                    <th scope="col">Anlagebetrag</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Dokument</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($rows as $request): ?>
                                                    <?php
                                                    $id = (int) $request['id'];
                                                    $requestStatus = $request['status'] ?? '';
                                                    $label = $requestStatus === 'pending'
                                                        ? (!empty($request['payment_received_at']) ? 'Zahlung erhalten · Freigabe offen' : 'Zahlungseingang offen')
                                                        : ($statusLabels[$requestStatus] ?? 'Status unbekannt');
                                                    $pdfLabel = $groupKey === 'confirmations'
                                                        ? 'Investitionsbestätigung'
                                                        : 'Zahlungsübersicht';
                                                    ?>
                                                    <tr>
                                                        <th scope="row"><?= $e($request['payment_company']) ?></th>
                                                        <td>SC-<?= $id ?></td>
                                                        <td><?= dashboardEuro($request['investment_amount']) ?></td>
                                                        <td><?= $e($label) ?></td>
                                                        <td>
                                                            <a href="investment-pdf.php?id=<?= $id ?><?= $groupKey === 'confirmations' ? '&amp;document=confirmation' : '' ?>"
                                                               aria-label="<?= $e($pdfLabel . ' für ' . $request['payment_company'] . ', SC-' . $id . ' (PDF)') ?>">
                                                                PDF öffnen
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>

                <section class="idash-section" id="portfolio" aria-labelledby="portfolio-title">
                    <h2 id="portfolio-title">Meine Investitionen</h2>
                    <p>Die Beträge sind pro Startup zusammengefasst. Die Kennzahlen oben zeigen dein gesamtes Portfolio.</p>
                    <div class="idash-panel">
                        <form class="idash-filter" method="get" action="dashboard-investoren.php#portfolio">
                            <?php foreach ($documentFilters as $name => $value): ?>
                                <input type="hidden" name="<?= $e($name) ?>" value="<?= $e($value) ?>">
                            <?php endforeach; ?>
                            <label>Startup suchen
                                <input type="search" name="suche" value="<?= $e($search) ?>" maxlength="100" placeholder="Name eingeben">
                            </label>
                            <label>Branche
                                <select name="branche">
                                    <option value="">Alle Branchen</option>
                                    <?php foreach ($categories as $option): ?>
                                        <option value="<?= $e($option) ?>"<?= $category === $option ? ' selected' : '' ?>><?= $e($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label>Status
                                <select name="status">
                                    <option value="">Alle Status</option>
                                    <?php foreach ($statusLabels as $key => $label): ?>
                                        <option value="<?= $e($key) ?>"<?= $status === $key ? ' selected' : '' ?>><?= $e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <button class="button button-dark" type="submit">Filtern</button>
                        </form>

                        <?php if ($search !== '' || $category !== '' || $status !== ''): ?>
                            <p><a href="dashboard-investoren.php#portfolio">Filter zurücksetzen</a></p>
                        <?php endif; ?>

                        <?php if ($projects === []): ?>
                            <p>Für diese Auswahl gibt es keine Einträge.</p>
                        <?php else: ?>
                            <div class="idash-table-wrap" tabindex="0" role="region" aria-label="Tabelle der Investitionen">
                                <table class="idash-table">
                                    <thead><tr>
                                        <th scope="col">Startup</th><th scope="col">Branche</th>
                                        <th scope="col">Bestätigt</th><th scope="col">Ausstehend</th>
                                        <th scope="col">Anträge</th>
                                    </tr></thead>
                                    <tbody>
                                    <?php foreach ($projects as $project): ?>
                                        <tr>
                                            <th scope="row"><a href="company-details.php?id=<?= (int) $project['id'] ?>"><?= $e($project['name']) ?></a></th>
                                            <td><?= $e($project['category']) ?></td>
                                            <td class="idash-money"><?= dashboardEuro($project['approved_amount']) ?></td>
                                            <td class="idash-money"><?= dashboardEuro($project['pending_amount']) ?></td>
                                            <td>
                                                <?= (int) $project['request_count'] ?> gesamt
                                                <?php if ((int) $project['rejected_count'] > 0): ?>
                                                    · <?= (int) $project['rejected_count'] ?> abgelehnt
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <?php foreach ([
                    ['section' => 'merkliste', 'title' => 'Meine Merkliste', 'description' => 'Hier findest du deine gespeicherten Startups.', 'items' => $favorites, 'empty' => 'Hier erscheinen die passenden Startups, die du gespeichert hast.'],
                    ['section' => 'entdecken', 'title' => 'Neue Startups entdecken', 'description' => 'Profile aus deinen bisherigen Branchen stehen zuerst. Innerhalb der Gruppen erscheinen neuere Profile zuerst.', 'items' => $recommendations, 'empty' => 'Aktuell gibt es keine weiteren passenden Profile.'],
                ] as $group): ?>
                    <section class="idash-section" id="<?= $e($group['section']) ?>" aria-labelledby="<?= $e($group['section']) ?>-title">
                        <h2 id="<?= $e($group['section']) ?>-title"><?= $e($group['title']) ?></h2>
                        <p><?= $e($group['description']) ?></p>
                        <?php if ($group['items'] === []): ?>
                            <div class="idash-panel">
                                <p><?= $e($group['empty']) ?></p>
                                <a href="startups-entdecken.php">Startups ansehen</a>
                            </div>
                        <?php else: ?>
                        <div class="idash-cards">
                        <?php foreach ($group['items'] as $company): ?>
                            <?php
                            $bilder = [];
                            foreach (['cover', 'logo'] as $art) {
                                $pfad = (string) ($company[$art . '_path'] ?? '');
                                if (!empty($company['has_' . $art])) {
                                    $bilder[$art] = 'startup-image.php?id=' . (int) $company['id'] . '&kind=' . $art;
                                } else {
                                    $bilder[$art] = preg_match('~^images/startups/[a-zA-Z0-9_-]+[.](webp|png|jpe?g)$~iD', $pfad)
                                        && is_file(__DIR__ . '/' . $pfad) ? $pfad : '';
                                }
                            }
                            ?>
                            <article class="idash-card">
                                <div class="startup-card-media">
                                    <?php if ($bilder['cover'] !== ''): ?>
                                        <img class="startup-card-cover" src="<?= $e($bilder['cover']) ?>" alt="" loading="lazy" decoding="async">
                                    <?php endif; ?>
                                    <div class="startup-card-logo" aria-hidden="true">
                                        <?php if ($bilder['logo'] !== ''): ?>
                                            <img src="<?= $e($bilder['logo']) ?>" alt="" loading="lazy" decoding="async">
                                        <?php else: ?>
                                            <?= $e(mb_strtoupper(mb_substr($company['name'], 0, 2, 'UTF-8'), 'UTF-8')) ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="idash-card-top">
                                    <span class="idash-tag"><?= $e($company['category']) ?></span>
                                    <?php if ($group['section'] === 'entdecken'): ?>
                                        <form method="post" action="../actions/toggle-favorite.php" class="favorite-toggle-form">
                                            <input type="hidden" name="company_id" value="<?= (int) $company['id'] ?>">
                                            <button
                                                type="submit"
                                                class="heart-btn"
                                                aria-pressed="false"
                                                aria-label="<?= $e($company['name']) ?> in der Merkliste"
                                            >
                                                <span class="heart-icon" aria-hidden="true">♡</span>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form method="post" action="../actions/toggle-favorite.php" class="favorite-toggle-form">
                                            <input type="hidden" name="company_id" value="<?= (int) $company['id'] ?>">
                                            <input type="hidden" name="remove" value="1">
                                            <input type="hidden" name="return_to" value="favorites">
                                            <button type="submit" class="heart-btn is-favorited favorite-remove-btn"
                                                    aria-label="<?= $e($company['name']) ?> aus der Merkliste entfernen"
                                                    title="Aus Merkliste entfernen">
                                                <span aria-hidden="true">♥</span>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                                <h3><?= $e($company['name']) ?></h3>
                                <p><?= $e($company['tagline']) ?></p>
                                <a href="company-details.php?id=<?= (int) $company['id'] ?>">
                                    Profil ansehen <span class="visually-hidden" aria-hidden="true">↗</span>
                                </a>
                            </article>
                        <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
    <?php require __DIR__ . '/../includes/footer.html'; ?>
    <p id="favorite-feedback" class="visually-hidden" role="status"></p>
    <script src="favorite-toggle.js" defer></script>
</body>
</html>
