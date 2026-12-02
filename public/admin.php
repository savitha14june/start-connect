<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/admin-auth.php';

// Datenbankverbindung
$pdo = require __DIR__ . '/../config/db.php';

// Repositories und Services
require_once __DIR__ . '/../src/repositories/AdminRepo.php';
require_once __DIR__ . '/../src/repositories/InvestmentRepo.php';
require_once __DIR__ . '/../src/services/InvestmentService.php';


// Repositories vorbereiten
$adminRepo = new AdminRepo($pdo);

$logger = new \App\Logger(__DIR__ . '/../logs/app.log');

$investmentRepo = new InvestmentRepo($pdo, $logger);
$investmentService = new InvestmentService($investmentRepo);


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

$pendingInvestments = (int) $pdo->query(
    "SELECT COUNT(*) FROM investments WHERE status = 'pending'"
)->fetchColumn();

$totalMessages = (int) $pdo->query(
    "SELECT COUNT(*) FROM contact_messages"
)->fetchColumn();

$openMessages = (int) $pdo->query(
    "SELECT COUNT(*) FROM contact_messages WHERE status = 'open'"
)->fetchColumn();


// Investitionsanfragen abrufen
$investments = $investmentService->getAllInvestments();

$investmentNotice = $_SESSION['admin_investment_notice'] ?? '';
unset($_SESSION['admin_investment_notice']);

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

                    <span>
                        <?= $totalInvestors ?> Investoren
                    </span>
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
            <form
                method="GET"
                action="admin.php"
                class="admin-filter-form"
            >

                <label for="company_status">
                    Status:
                </label>

                <select
                    name="company_status"
                    id="company_status"
                >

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

                <button
                    type="submit"
                    class="admin-filter-button"
                >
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

                                        <form
                                            method="POST"
                                            action="../actions/update-company-status.php"
                                            class="admin-status-form"
                                        >

                                            <input
                                                type="hidden"
                                                name="company_id"
                                                value="<?= (int) $company['id'] ?>"
                                            >

                                            <select
                                                name="status"
                                                class="admin-status-select"
                                            >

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

                                            <button
                                                type="submit"
                                                class="admin-status-save"
                                            >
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
                        Eingegangene Investitionsanfragen überprüfen und verwalten.
                    </p>
                </div>

            </div>
            <?php if ($investmentNotice !== ''): ?>
                <p role="status"> 
                    <?= htmlspecialchars( $investmentNotice, ENT_QUOTES, 'UTF-8') ?>
                </p>
                <?php endif; ?>


            <?php if (empty($investments)): ?>

                <p>
                    Aktuell liegen keine Investitionsanfragen vor.
                </p>

            <?php else: ?>

                <div class="admin-table-wrapper">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>Antrag</th>
                                <th>Startup</th>
                                <th>Investor</th>
                                <th>E-Mail</th>
                                <th>Betrag</th>
                                <th>Registriert am</th>
                                <th>Status</th>
                                <th>Aktion</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($investments as $investment): ?>

                                <tr>

                                    <td>
                                        SC-<?= (int) $investment['id'] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $investment['company_name'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $investment['investor_name'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $investment['investor_email'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= number_format(
                                            (float) $investment['investment_amount'],
                                            2,
                                            ',',
                                            '.'
                                        ) ?> €
                                    </td>

                                    <td>
                                        <?= !empty($investment['created_at'])
                                            ? date(
                                                'd.m.Y',
                                                strtotime($investment['created_at'])
                                            )
                                            : '–'
                                        ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            ucfirst($investment['status']),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>

                                        <form
                                            method="POST"
                                            action="../actions/update-investment-status.php"
                                            class="admin-status-form"
                                        >

                                            <input
                                                type="hidden"
                                                name="investment_id"
                                                value="<?= (int) $investment['id'] ?>"
                                            >

                                            <select
                                                name="status"
                                                class="admin-status-select"
                                            >

                                                <option value="pending"
                                                    <?= $investment['status'] === 'pending' ? 'selected' : '' ?>>
                                                    Pending
                                                </option>

                                                <option value="approved"
                                                    <?= $investment['status'] === 'approved' ? 'selected' : '' ?>>
                                                    Approved
                                                </option>

                                                <option value="rejected"
                                                    <?= $investment['status'] === 'rejected' ? 'selected' : '' ?>>
                                                    Rejected
                                                </option>

                                            </select>

                                            <button
                                                type="submit"
                                                class="admin-status-save"
                                            >
                                                Speichern
                                            </button>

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