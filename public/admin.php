<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/admin-auth.php';

// Datenbankverbindung
$pdo = require __DIR__ . '/../config/db.php';

require_once __DIR__ . '/../src/repositories/AdminRepo.php';

$adminRepo = new AdminRepo($pdo);

// Filter für Unternehmen
$companyStatusFilter = $_GET['company_status'] ?? 'all';

if (!in_array(
    $companyStatusFilter,
    ['all', 'pending', 'approved', 'rejected'],
    true
)) {
    $companyStatusFilter = 'all';
}

$companies = $adminRepo->findAllCompanies(
    $companyStatusFilter === 'all' ? null : $companyStatusFilter
);


// Admin-Namen aus der Datenbank laden
$adminName = 'Admin';

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare(
        "SELECT name FROM users WHERE id = :id"
    );

    $stmt->execute([
        'id' => $_SESSION['user_id']
    ]);

    $adminName = $stmt->fetchColumn() ?: 'Admin';
}

// Statistiken abrufen
$totalUsers = (int) $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$totalInvestors = (int) $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'investor'"
)->fetchColumn();

$totalCompanies = (int) $pdo->query(
    "SELECT COUNT(*) FROM companies"
)->fetchColumn();

$pendingCompanies = (int) $pdo->query(
    "SELECT COUNT(*) FROM companies WHERE status = 'pending'"
)->fetchColumn();

$totalInvestments = (int) $pdo->query(
    "SELECT COUNT(*) FROM investments"
)->fetchColumn();

header('Cache-Control: private, no-store');
$_SESSION['approve_payment_token'] ??= bin2hex(random_bytes(32));
$paymentNotice = $_SESSION['admin_payment_notice'] ?? '';
unset($_SESSION['admin_payment_notice']);

$pendingPayments = $pdo->query(
    "SELECT i.id, c.name AS company_name, i.investment_amount, i.payment_received_at
     FROM investments i JOIN companies c ON c.id = i.company_id
     WHERE i.status = 'pending' AND i.payment_iban IS NOT NULL
       AND i.payment_received_at IS NOT NULL
     ORDER BY i.payment_received_at ASC, i.id ASC"
)->fetchAll(PDO::FETCH_ASSOC);

$pendingInvestments = (int) $pdo->query(
    "SELECT COUNT(*) FROM investments WHERE status = 'pending'"
)->fetchColumn();

$totalMessages = (int) $pdo->query(
    "SELECT COUNT(*) FROM contact_messages"
)->fetchColumn();

$openMessages = (int) $pdo->query(
    "SELECT COUNT(*) FROM contact_messages WHERE status = 'open'"
)->fetchColumn();

?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | StartConnect</title>

    <link rel="stylesheet" href="index.css">
</head>

<body>

<div class="admin-page">

    <!-- Navbar -->
    <header class="admin-navbar">

        <a href="admin.php" class="admin-logo">
            ↗ StartConnect
        </a>

        <nav class="admin-nav">
            <a href="#dashboard" class="admin-nav-link active">
                Dashboard
            </a>

            <a href="#companies" class="admin-nav-link">
                Unternehmen
            </a>

            <a href="#users" class="admin-nav-link">
                Benutzer
            </a>

            <a href="#investments" class="admin-nav-link">
                Investitionen
            </a>

            <a href="#messages" class="admin-nav-link">
                Nachrichten
            </a>
        </nav>

        <a href="../actions/logout.php" class="admin-logout">
            Abmelden
        </a>

    </header>


    <!-- Hauptinhalt -->
    <main class="admin-main" id="dashboard">

        <!-- Begrüßung -->
        <section class="admin-welcome">

            <div>
                <h1>
                    Willkommen,
                    <?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?>!
                </h1>

                <p>
                    Hier kannst du StartConnect verwalten.
                </p>
            </div>

        </section>


        <!-- Dashboard Statistiken -->
        <section class="admin-stats-grid">

            <article class="admin-stat-card">

                <div class="admin-stat-icon">♙</div>

                <div>
                    <p>Benutzer insgesamt</p>
                    <h2><?= $totalUsers ?></h2>
                    <span><?= $totalInvestors ?> Investoren</span>
                </div>

            </article>


            <article class="admin-stat-card">

                <div class="admin-stat-icon">▣</div>

                <div>
                    <p>Unternehmen</p>
                    <h2><?= $totalCompanies ?></h2>
                    <span>
                        <?= $pendingCompanies ?> ausstehende Freigaben
                    </span>
                </div>

            </article>


            <article class="admin-stat-card">

                <div class="admin-stat-icon">€</div>

                <div>
                    <p>Investitionen</p>
                    <h2><?= $totalInvestments ?></h2>
                    <span>
                        <?= $pendingInvestments ?> offene Anfragen
                    </span>
                </div>

            </article>


            <article class="admin-stat-card">

                <div class="admin-stat-icon">✉</div>

                <div>
                    <p>Nachrichten</p>
                    <h2><?= $totalMessages ?></h2>
                    <span>
                        <?= $openMessages ?> offene Nachrichten
                    </span>
                </div>

            </article>

        </section>


        <!-- Unternehmen -->
       <!-- Unternehmen -->
<section class="admin-management-section" id="companies">

    <div class="admin-section-heading">
        <div>
            <h2>Unternehmen verwalten</h2>
            <p>
                Registrierte Unternehmen überprüfen und verwalten.
            </p>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" action="admin.php" class="admin-filter-form">

        <label for="company_status">Status:</label>

        <select name="company_status" id="company_status">

            <option value="all"
                <?= $companyStatusFilter === 'all' ? 'selected' : '' ?>>
                Alle Unternehmen
            </option>

            <option value="pending"
                <?= $companyStatusFilter === 'pending' ? 'selected' : '' ?>>
                Ausstehend
            </option>

            <option value="approved"
                <?= $companyStatusFilter === 'approved' ? 'selected' : '' ?>>
                Freigegeben
            </option>

            <option value="rejected"
                <?= $companyStatusFilter === 'rejected' ? 'selected' : '' ?>>
                Abgelehnt
            </option>

        </select>

        <button type="submit" class="admin-filter-button">
            Filtern
        </button>

    </form>


    <!-- Unternehmen Tabelle -->
    <div class="admin-table-wrapper">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Unternehmen</th>
                    <th>Kategorie</th>
                    <th>Gründer</th>
                    <th>Registriert am</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($companies)): ?>

                    <tr>
                        <td colspan="5">
                            Keine Unternehmen gefunden.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($companies as $company): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $company['name'] ?? '',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $company['category'] ?? '–',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $company['founder_name'] ?? '–',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= !empty($company['created_at'])
                                    ? date(
                                        'd.m.Y',
                                        strtotime($company['created_at'])
                                    )
                                    : '–'
                                ?>
                            </td>
                           <td>
                             <form method="POST" action="../actions/update-company-status.php"
                              class="admin-status-form">
                               <input type="hidden" name="company_id" value="<?= (int) $company['id'] ?>">
                                <select name="status" class="admin-status-select">
                                     <option value="pending"
                                      <?= $company['status'] === 'pending' ? 'selected' : '' ?>>
                                      Ausstehend
                                     </option>
                                     <option value="approved" 
                                     <?= $company['status'] === 'approved' ? 'selected' : '' ?>>
                                      Freigegeben
                                     </option>
                                      <option value="rejected"
                                       <?= $company['status'] === 'rejected' ? 'selected' : '' ?>>
                                        Abgelehnt
                                    </option>
                                </select>
                                <button type="submit" class="admin-status-save">
                                    Speichern
                                </button>
                            </form>
                        </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>


        <!-- Benutzer -->
        <section class="admin-management-section" id="users">

            <div class="admin-section-heading">
                <div>
                    <h2>Benutzer verwalten</h2>
                    <p>
                        Alle registrierten Benutzer und ihre Rollen anzeigen.
                    </p>
                </div>
            </div>

            <div class="admin-placeholder">
                <p>
                    Hier werden alle Benutzer von StartConnect angezeigt.
                </p>
            </div>

        </section>


        <!-- Investitionen -->
        <section class="admin-management-section" id="investments">

            <div class="admin-section-heading">
                <div>
                    <h2>Investitionen verwalten</h2>
                    <p>
                        Eingegangene Investitionsanfragen überprüfen.
                    </p>
                </div>
            </div>

            <?php if ($paymentNotice !== ''): ?>
                <p role="status"><?= htmlspecialchars($paymentNotice, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if (!$pendingPayments): ?>
                <p>Aktuell wartet kein gemeldeter Zahlungseingang auf Freigabe.</p>
            <?php else: ?>
                <div class="admin-table-wrapper">
                    <table class="admin-table">
                        <caption>Vom Startup bestätigte Zahlungseingänge</caption>
                        <thead>
                            <tr>
                                <th scope="col">Antrag</th>
                                <th scope="col">Startup</th>
                                <th scope="col">Anlagebetrag</th>
                                <th scope="col">Gemeldet am</th>
                                <th scope="col">Aktion</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingPayments as $payment): ?>
                                <tr>
                                    <th scope="row">SC-<?= (int) $payment['id'] ?></th>
                                    <td><?= htmlspecialchars($payment['company_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= number_format((float) $payment['investment_amount'], 2, ',', '.') ?> €</td>
                                    <td><?= htmlspecialchars($payment['payment_received_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <form method="post" action="admin-investment-approve.php">
                                            <input type="hidden" name="id" value="<?= (int) $payment['id'] ?>">
                                            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['approve_payment_token'], ENT_QUOTES, 'UTF-8') ?>">
                                            <button class="button button-dark" type="submit">Investment freigeben</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        </section>


        <!-- Nachrichten -->
        <section class="admin-management-section" id="messages">

            <div class="admin-section-heading">
                <div>
                    <h2>Nachrichten verwalten</h2>
                    <p>
                        Nachrichten und Kontaktanfragen verwalten.
                    </p>
                </div>
            </div>

            <div class="admin-placeholder">
                <p>
                    Hier werden die Kontaktanfragen
                    und deren Bearbeitungsstatus angezeigt.
                </p>
            </div>

        </section>

    </main>

</div>

</body>
</html>