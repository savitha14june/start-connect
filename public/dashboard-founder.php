<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';

$founderId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($founderId === false) {
    header('Location: login.php', true, 302);
    exit;
}

if (($_SESSION['user_role'] ?? '') !== 'founder') {
    header('Location: index.php', true, 302);
    exit;
}

header('Cache-Control: private, no-store');

function founderEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function founderEuro(string|int|float $value): string
{
    return number_format((float) $value, 2, ',', '.') . ' €';
}

$e = 'founderEscape';
$founderName = trim((string) ($_SESSION['user_name'] ?? '')) ?: 'Gründer/in';
$companies = [];
$investors = [];
$statusLabels = [
    'approved' => 'Bestätigt',
    'pending'  => 'Ausstehend',
    'rejected' => 'Abgelehnt',
];
$loadError = false;

try {
$pdo = require __DIR__ . '/../config/db.php';

$founderName = trim((string) ($_SESSION['user_name'] ?? '')) ?: 'Gründer/in';

$stmtCompanies = $pdo->prepare(
    'SELECT id, name, tagline, category, funding_goal, raised_amount, status, created_at
     FROM companies
     WHERE owner_user_id = :owner_user_id
     ORDER BY created_at DESC'
);
$stmtCompanies->execute(['owner_user_id' => (int) $founderId]);
$companies = $stmtCompanies->fetchAll();

$stmtInvestors = $pdo->prepare(
        'SELECT i.id,
                i.company_id,
                c.name AS company_name,
                COALESCE(u.name, i.investor_name) AS investor_name,
                COALESCE(u.email, i.investor_email) AS investor_email,
                COALESCE(i.investor_phone, u.telephone) AS investor_phone,
                i.investment_amount,
                i.status,
                i.created_at
         FROM investments i
         INNER JOIN companies c ON c.id = i.company_id
         LEFT JOIN users u ON u.id = i.investor_user_id
         WHERE c.owner_user_id = :owner_user_id
         ORDER BY i.created_at DESC, i.id DESC'
    );
    $stmtInvestors->execute(['owner_user_id' => (int) $founderId]);
    $investors = $stmtInvestors->fetchAll(PDO::FETCH_ASSOC);

// $stmtMessages = $pdo->prepare(
//     'SELECT cm.id, cm.name AS sender_name, cm.email AS sender_email, cm.subject,
//             cm.message, cm.status, cm.created_at, c.name AS company_name
//      FROM contact_messages cm
//      INNER JOIN companies c ON c.id = cm.company_id
//      WHERE c.owner_user_id = :owner_user_id
//      ORDER BY cm.created_at DESC'
// );
// $stmtMessages->execute(['owner_user_id' => (int) $founderId]);
// $messages = $stmtMessages->fetchAll();
} catch (PDOException $error) {
    error_log('Founder dashboard: ' . $error->getMessage());
    http_response_code(503);
    $loadError = true;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gründer / Unternehmen-Dashboard · StartConnect</title>
    <link rel="stylesheet" href="index.css">
</head>
 <a class="skip-link" href="#inhalt">Zum Inhalt springen</a>
    <?php require __DIR__ . '/../includes/header.php'; ?>
    <main id="inhalt" class="idash">
        <div class="idash-hero">
            <div class="container">
                <h1>Gründer / Unternehmen-Dashboard</h1>
                <p>Deine Unternehmen, gespeicherten Startups und neue Profile auf einen Blick.</p>
            </div>
        </div>
        <div class="container idash-main">
            <section class="idash-section" id="portfolio" aria-labelledby="portfolio-title">
                    <h2 id="portfolio-title">Meine Startups (<?= count($companies) ?>)</h2>
            <section class="dashboard-section">           

            <?php if (empty($companies)): ?>
                <p>Es sind noch keine Unternehmen für Ihr Konto hinterlegt.</p>
            <?php else: ?>
                <div class="dashboard-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Kategorie</th>
                            <th>Finanzierungsziel</th>
                            <th>Bereits eingesammelt</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($companies as $company): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $company['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $company['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                                <td><?= number_format((float) ($company['funding_goal'] ?? 0), 2, ',', '.') ?> €</td>
                                <td><?= number_format((float) ($company['raised_amount'] ?? 0), 2, ',', '.') ?> €</td>
                                <td><?= htmlspecialchars((string) $company['status'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            <?php endif; ?>
        </section>
        </section>

        <section class="idash-section" id="investoren" aria-labelledby="investors-title">
                    <h2 id="investors-title">Investoren (<?= count($investors) ?>)</h2>
                    <p>Übersicht der Investoren, die in deine Startups investiert oder eine Anfrage gestellt haben.</p>
                    <div class="idash-panel">
                        <?php if ($investors === []): ?>
                            <p>Aktuell liegen noch keine Investitionen für Ihre Startups vor.</p>
                        <?php else: ?>
                            <div class="idash-table-wrap" tabindex="0" role="region" aria-label="Tabelle der Investoren">
                                <table class="idash-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Investor</th>
                                            <th scope="col">Startup</th>
                                            <th scope="col">Anlagebetrag</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Datum</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($investors as $inv): ?>
                                            <?php
                                            $rawStatus = (string) ($inv['status'] ?? 'pending');
                                            $statusText = $statusLabels[$rawStatus] ?? $rawStatus;
                                            ?>
                                            <tr>
                                                <th scope="row">
                                                    <?= $e((string) $inv['investor_name']) ?><br>
                                                    <small><?= $e((string) $inv['investor_email']) ?></small>
                                                    <?php if (!empty($inv['investor_phone'])): ?>
                                                        <br><small><?= $e((string) $inv['investor_phone']) ?></small>
                                                    <?php endif; ?>
                                                </th>
                                                <td>
                                                    <a href="company-details.php?id=<?= (int) $inv['company_id'] ?>">
                                                        <?= $e((string) $inv['company_name']) ?>
                                                    </a>
                                                </td>
                                                <td class="idash-money"><?= founderEuro($inv['investment_amount'] ?? 0) ?></td>
                                                <td><span class="idash-tag"><?= $e($statusText) ?></span></td>
                                                <td><?= $e((string) $inv['created_at']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

        <!-- <section class="dashboard-section">
            <h2>Eingehende Kontaktanfragen / Nachrichten (<?= count($messages) ?>)</h2>

            <?php if (empty($messages)): ?>
                <p>Aktuell liegen keine Nachrichten für Ihre Startups vor.</p>
            <?php else: ?>
                <div class="dashboard-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Startup</th>
                            <th>Absender</th>
                            <th>Betreff</th>
                            <th>Nachricht</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $msg['company_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                                <td>
                                    <?= htmlspecialchars((string) $msg['sender_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><br>
                                    <small><?= htmlspecialchars((string) $msg['sender_email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></small>
                                </td>
                                <td><?= htmlspecialchars((string) $msg['subject'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $msg['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $msg['status'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            <?php endif; ?>
        </section> -->
    </div>
    </main>

    <?php require __DIR__ . '/../includes/footer.html'; ?>
</body>
</html>