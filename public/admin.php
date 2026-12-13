<?php
// Übersicht zur Verwaltung von Startups, Investitionen und Kontaktanfragen.

declare(strict_types=1);

require_once __DIR__ . '/../includes/admin-auth.php';
require_once __DIR__ . '/../includes/scroll-top.php';

// Datenbankverbindung
$pdo = require __DIR__ . '/../config/db.php';

// Repositories und Services laden
require_once __DIR__ . '/../src/repositories/AdminRepo.php';
require_once __DIR__ . '/../src/repositories/InvestmentRepo.php';
require_once __DIR__ . '/../src/services/InvestmentService.php';
require_once __DIR__ . '/../src/services/AdminService.php';

// --------------------------------------------------
// Repositories und Services vorbereiten
// --------------------------------------------------


$adminRepo = new AdminRepo($pdo);

// AdminService erstellen
$adminService = new AdminService($adminRepo);

// Logger erstellen
$logger = new \App\Logger(__DIR__ . '/../logs/app.log');

// InvestmentRepo erstellen
$investmentRepo = new InvestmentRepo($pdo, $logger);

// InvestmentService erstellen
$investmentService = new InvestmentService($investmentRepo);

$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
$messageNotice = $_SESSION['admin_contact_notice'] ?? null;
unset($_SESSION['admin_contact_notice']);
$messageEscape = static fn(string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');


// --------------------------------------------------
// Unternehmen filtern
// --------------------------------------------------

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


// --------------------------------------------------
// Benutzer filtern und abrufen
// --------------------------------------------------

$rawUserSearch = $_GET['user_search'] ?? '';
$userSearch = is_string($rawUserSearch) ? mb_substr(trim($rawUserSearch), 0, 190) : '';

$userRole = $_GET['user_role'] ?? 'all';

if (!in_array(
    $userRole,
    ['all', 'investor', 'founder', 'admin'],
    true
)) {
    $userRole = 'all';
}

$userSql = "
    SELECT
        id,
        name,
        email,
        role,
        address,
        telephone,
        profile_bio,
        created_at
    FROM users
    WHERE 1 = 1
";

$userParams = [];

// Suche nach Name oder E-Mail
if ($userSearch !== '') {

    $userSql .= "
        AND (
            name LIKE :name_search
            OR email LIKE :email_search
        )
    ";

    $userParams['name_search'] = '%' . $userSearch . '%';
    $userParams['email_search'] = '%' . $userSearch . '%';
}

// Filter nach Rolle
if ($userRole !== 'all') {

    $userSql .= " AND role = :role";

    $userParams['role'] = $userRole;
}

$userSql .= " ORDER BY created_at DESC";

$userStmt = $pdo->prepare($userSql);
$userStmt->execute($userParams);

$users = $userStmt->fetchAll(PDO::FETCH_ASSOC);


// --------------------------------------------------
// Admin-Namen aus der Datenbank laden
// --------------------------------------------------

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


// --------------------------------------------------
// Statistiken abrufen
// --------------------------------------------------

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


// --------------------------------------------------
// Investitionsanfragen abrufen
// --------------------------------------------------

// Suche nach Firmenname
$investmentCompanySearch = trim($_GET['investment_company'] ?? '');

// Suche nach Investorenname
$investmentInvestorSearch = trim($_GET['investment_investor'] ?? '');

// Gefilterte Investitionen abrufen
$investments = $investmentService->getAllInvestments($investmentCompanySearch, $investmentInvestorSearch);

$investmentNotice = $_SESSION['admin_investment_notice'] ?? '';
unset($_SESSION['admin_investment_notice']);


// --------------------------------------------------
// Cache-Einstellungen
// --------------------------------------------------

header('Cache-Control: private, no-store');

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

<a class="skip-link" href="#dashboard">Zum Inhalt springen</a>

<div class="admin-page">


    <!-- ====================================== -->
    <!-- Navbar -->
    <!-- ====================================== -->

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


    <!-- ====================================== -->
    <!-- Hauptinhalt -->
    <!-- ====================================== -->

    <main class="admin-main" id="dashboard" tabindex="-1">


        <!-- Begrüßung -->

        <section class="admin-welcome">

            <div>

                <h1>
                    Willkommen,
                    <?= htmlspecialchars(
                        $adminName,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>!
                </h1>

                <p>
                    Hier kannst du StartConnect verwalten.
                </p>

            </div>

        </section>


        <!-- ====================================== -->
        <!-- Dashboard Statistiken -->
        <!-- ====================================== -->

        <section class="admin-stats-grid">


            <!-- Benutzer -->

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


            <!-- Unternehmen -->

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


            <!-- Investitionen -->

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


            <!-- Nachrichten -->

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



        <!-- ====================================== -->
        <!-- Unternehmen verwalten -->
        <!-- ====================================== -->

        <section class="admin-management-section" id="companies">
            <?php if (($_GET['status'] ?? '') === 'success'): ?>
                <p class="contact-feedback contact-success" role="status">Der Unternehmensstatus wurde gespeichert.</p>
            <?php elseif (($_GET['status'] ?? '') === 'error'): ?>
                <p class="contact-feedback contact-error" role="alert">Der Unternehmensstatus konnte nicht gespeichert werden. Prüfe die Auswahl und versuche es erneut.</p>
            <?php endif; ?>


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



        <!-- ====================================== -->
        <!-- Benutzer verwalten -->
        <!-- ====================================== -->

        <section class="admin-management-section" id="users" style="
        padding: 28px;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 24px;
        box-shadow: var(--shadow);
        overflow: hidden;
    ">

            <div class="admin-section-heading">

                <div>

                    <h2>Benutzer verwalten</h2>

                    <p>
                        Alle registrierten Benutzer und ihre Rollen anzeigen.
                    </p>

                </div>

            </div>


            <!-- Benutzer Filter -->

            <form
                method="GET"
                action="admin.php"
                class="admin-filter-form"  style="padding: 16px; margin-bottom: 22px;
                 background: var(--canvas); border: 1px solid var(--line); border-radius: 16px;">

                <label for="user_search">
                    Name oder E-Mail:
                </label>

                <input
                    type="text"
                    name="user_search"
                    id="user_search"
                    placeholder="Benutzer suchen..."
                    value="<?= htmlspecialchars(
                        $userSearch,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >

                <label for="user_role">
                    Rolle:
                </label>

                <select
                    name="user_role"
                    id="user_role"
                >

                    <option value="all"
                        <?= $userRole === 'all' ? 'selected' : '' ?>>
                        Alle Benutzer
                    </option>

                    <option value="investor"
                        <?= $userRole === 'investor' ? 'selected' : '' ?>>
                        Investor
                    </option>

                    <option value="founder"
                        <?= $userRole === 'founder' ? 'selected' : '' ?>>
                        Founder
                    </option>

                    <option value="admin"
                        <?= $userRole === 'admin' ? 'selected' : '' ?>>
                        Admin
                    </option>

                </select>

                <button
                    type="submit"
                    class="admin-filter-button"
                >
                    Filtern
                </button>

            </form>


            <!-- Benutzer Tabelle -->

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>

                        <tr>
                            <th>Name</th>
                            <th>E-Mail</th>
                            <th>Rolle</th>
                            <th>Adresse</th>
                            <th>Telefon</th>
                            <th>Profilbeschreibung</th>
                            <th>Registriert am</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (empty($users)): ?>

                            <tr>
                                <td colspan="7">
                                    Keine Benutzer gefunden.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($users as $user): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars(
                                            $user['name'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $user['email'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            ucfirst($user['role'] ?? ''),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $user['address'] ?? '–',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $user['telephone'] ?? '–',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $user['profile_bio'] ?? '–',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= !empty($user['created_at'])
                                            ? date(
                                                'd.m.Y',
                                                strtotime($user['created_at'])
                                            )
                                            : '–'
                                        ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>



        <!-- ====================================== -->
        <!-- Investitionen verwalten -->
        <!-- ====================================== -->

        <section class="admin-management-section" id="investments"  style=" padding: 28px;
         background: var(--surface); border: 1px solid var(--line);
          border-radius: 24px; box-shadow: var(--shadow);overflow: hidden;">

            <div class="admin-section-heading">

                <div>

                    <h2>Investitionen verwalten</h2>

                    <p>
                        Eingegangene Investitionsanfragen überprüfen und verwalten.
                    </p>

                </div>

            </div>


            <!-- Erfolgsmeldung -->

            <?php if ($investmentNotice !== ''): ?>

                <p role="status">

                    <?= htmlspecialchars(
                        $investmentNotice,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

            <?php endif; ?>
            <!-- Investitionen filtern -->
             <form method="GET" action="admin.php#investments" class="admin-filter-form"
              style=" padding: 16px; margin-bottom: 22px; background: var(--canvas);
              border: 1px solid var(--line); border-radius: 16px;">

    <label for="investment_company">
        Unternehmen:
    </label>

    <input
        type="text"
        name="investment_company"
        id="investment_company"
        placeholder="Firmenname suchen..."
        value="<?= htmlspecialchars(
            $investmentCompanySearch,
            ENT_QUOTES,
            'UTF-8'
        ) ?>"
    >

    <label for="investment_investor">
        Investor:
    </label>

    <input
        type="text"
        name="investment_investor"
        id="investment_investor"
        placeholder="Investorenname suchen..."
        value="<?= htmlspecialchars(
            $investmentInvestorSearch,
            ENT_QUOTES,
            'UTF-8'
        ) ?>"
    >

    <button
        type="submit"
        class="admin-filter-button"
    >
        Filtern
    </button>
</form>


            <!-- Investitionen Tabelle -->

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
                                <th>Eingegangen am</th>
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
                                            $investment['company_name'] ?? '–',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $investment['investor_name'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $investment['investor_email'] ?? '',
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
                                                'd.m.Y · H:i',
                                                strtotime($investment['created_at'])
                                            )
                                            : '–'
                                        ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            match ($investment['status']) {
                                                'pending' => 'Ausstehend',
                                                'approved' => 'Freigegeben',
                                                'rejected' => 'Abgelehnt',
                                                default => 'Unbekannt',
                                            },
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>

                                        <form
                                            method="POST"
                                            action="../actions/update-investment-status.php"
                                            class="admin-status-form"
                                            style="display: flex; align-items: center; gap: 8px; flex-wrap: nowrap;"
                                        >

                                            <input
                                                type="hidden"
                                                name="investment_id"
                                                value="<?= (int) $investment['id'] ?>"
                                            >

                                            <select
                                                name="status"
                                                aria-label="Status für Antrag SC-<?= (int) $investment['id'] ?>"
                                                class="admin-status-select"
                                            >

                                                <option value="pending"
                                                    <?= $investment['status'] === 'pending' ? 'selected' : '' ?>>
                                                    Ausstehend
                                                </option>

                                                <option value="approved"
                                                    <?= $investment['status'] === 'approved' ? 'selected' : '' ?>>
                                                    Freigegeben
                                                </option>

                                                <option value="rejected"
                                                    <?= $investment['status'] === 'rejected' ? 'selected' : '' ?>>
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

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>
        
        
        <!-- ====================================== -->
        <!-- Nachrichten verwalten -->
        <!-- ====================================== -->

        <section class="admin-management-section" id="messages">

            <div class="admin-section-heading">

                <div>

                    <h2>Nachrichten verwalten</h2>

                    <p>
                        Nachrichten und Kontaktanfragen verwalten.
                    </p>

                </div>

            </div>

            <?php if ($messageNotice !== null): ?>
                <p role="status"><?= $messageEscape($messageNotice) ?></p>
            <?php endif; ?>
            <?php if (!$messages): ?>
                <p>Es liegen keine Kontaktanfragen vor.</p>
            <?php else: ?>
                <div class="admin-table-wrapper">
                    <table class="admin-table">
                        <thead><tr><th>Vorname / Name</th><th>Nachname</th><th>E-Mail</th><th>Telefon</th><th>Nachricht</th><th>Status</th><th>Aktion</th></tr></thead>
                        <tbody>
                        <?php foreach ($messages as $message): ?>
                            <tr>
                                <td><?= $messageEscape($message['first_name'] ?? $message['name']) ?></td>
                                <td><?= $messageEscape($message['last_name'] ?? '–') ?></td>
                                <td><?= $messageEscape($message['email']) ?></td>
                                <td><?= $messageEscape($message['phone'] ?? '–') ?></td>
                                <td><strong><?= $messageEscape($message['subject']) ?></strong>
                                    <div style="white-space: pre-wrap; overflow-wrap: anywhere"><?= $messageEscape($message['message']) ?></div>
                                </td>
                                <td><?= $message['status'] === 'resolved' ? 'Beantwortet' : 'Offen' ?></td>
                                <td><a class="button button-dark" href="admin-contact-reply.php?id=<?= (int) $message['id'] ?>">Antworten</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        </section>


    </main>

</div>

</body>
</html>