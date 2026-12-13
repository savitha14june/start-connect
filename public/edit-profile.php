<?php
// Formular und Verarbeitung für Änderungen am eigenen Konto.

declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../src/logger.php';
require_once __DIR__ . '/../src/repositories/UserRepo.php';
require_once __DIR__ . '/../src/services/UserService.php';

use App\Logger;

header('Content-Type: text/html; charset=UTF-8');

$logger = new Logger(__DIR__ . '/../logs/app.log');

$pdo = require __DIR__ . '/../config/db.php';
if (!($pdo instanceof PDO) && isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
    $pdo = $GLOBALS['pdo'];
}

if (!($pdo instanceof PDO)) {
    $logger->error('Database PDO instance missing in public/edit-profile.php');
    http_response_code(500);
    exit('Datenbankverbindung nicht verfügbar.');
}

$userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($userId === false) {
    header('Location: login.php', true, 302);
    exit;
}

$userRepo = new UserRepo($pdo);
$userService = new UserService($userRepo, $logger);

$initialUser = $userService->getUserProfile((int) $userId);
if ($initialUser === null) {
    header('Location: login.php', true, 302);
    exit;
}

$role = (string) ($initialUser['role'] ?? 'investor');
$isFounder = ($role === 'founder');

$errorMessage = null;
$fieldErrors = [];
$successMessage = $_SESSION['edit_profile_success'] ?? null;
unset($_SESSION['edit_profile_success']);

$_SESSION['profile_csrf_token'] ??= bin2hex(random_bytes(32));

$formValues = [
    'name'        => (string) ($initialUser['name'] ?? ''),
    'address'     => (string) ($initialUser['address'] ?? ''),
    'telephone'   => (string) ($initialUser['telephone'] ?? ''),
    'profile_bio' => (string) ($initialUser['profile_bio'] ?? ''),
    'card_last4'  => (string) ($initialUser['card_last4'] ?? ''),
    'card_expiry' => (string) ($initialUser['card_expiry'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $submitted = [];
    foreach (array_keys($formValues) as $field) {
        $value = $_POST[$field] ?? '';
        $submitted[$field] = is_string($value) ? $value : '';
    }

    if (!is_string($token) || !hash_equals($_SESSION['profile_csrf_token'], $token)) {
        $errorMessage = 'Das Formular ist abgelaufen. Bitte laden Sie die Seite neu.';
        $formValues = $submitted;
    } else {
        try {
            $result = $userService->updatePersonalDetails((int) $userId, $submitted);
        } catch (PDOException $error) {
            error_log('StartConnect Profil: Speichern fehlgeschlagen, SQLSTATE ' . $error->getCode());
            $result = ['ok' => false, 'error' => 'Das Profil konnte gerade nicht gespeichert werden. Bitte versuchen Sie es erneut.'];
        }
        $fieldErrors = $result['errors'] ?? [];

        if ($result['ok']) {
            $_SESSION['user_name'] = trim($submitted['name']);
            $_SESSION['profile_csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['edit_profile_success'] = 'Ihre persönlichen Daten wurden erfolgreich gespeichert.';
            header('Location: edit-profile.php', true, 303);
            exit;
        }

        $errorMessage = $result['error'] ?? 'Aktualisierung fehlgeschlagen.';
        $formValues = $submitted;
    }
}

$roleConfig = $isFounder
    ? [
        'badge'              => 'Gründer / Unternehmen',
        'subtitle'           => 'Bearbeiten Sie Ihre Kontaktdaten und Ihr Gründerprofil.',
        'nameLabel'          => 'Name / Ansprechpartner',
        'namePlaceholder'    => 'Max Mustermann',
        'addressLabel'       => 'Geschäftsadresse',
        'addressHint'        => 'Pflichtfeld',
        'addressPlaceholder' => 'Innovationsweg 5, 30159 Hannover',
        'phoneLabel'         => 'Telefonnummer',
        'bioLabel'           => 'Gründerprofil',
        'bioHint'            => 'Erfahrung & Schwerpunkt',
        'bioPlaceholder'     => 'Beschreiben Sie Ihren Hintergrund und Fokus...',
        'dashboardLink'      => 'dashboard-founder.php',
    ]
    : [
        'badge'              => 'Investor',
        'subtitle'           => 'Bearbeiten Sie Ihre persönlichen Angaben, Profil-Bio und Kartendaten.',
        'nameLabel'          => 'Vollständiger Name',
        'namePlaceholder'    => 'Lukas Weber',
        'addressLabel'       => 'Adresse',
        'addressHint'        => 'Optional',
        'addressPlaceholder' => 'Musterstraße 12, 31134 Hildesheim',
        'phoneLabel'         => 'Telefonnummer',
        'bioLabel'           => 'Investorenprofil',
        'bioHint'            => 'Branchenfokus & Erfahrung',
        'bioPlaceholder'     => 'Beschreiben Sie Ihren Investitionsfokus...',
        'dashboardLink'      => 'dashboard-investoren.php',
    ];

function escapeProfile(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Persönliche Daten bearbeiten - StartConnect</title>

    <link rel="stylesheet" href="index.css">
</head>

<body>

    <main class="login-page">

        <div class="login-container profile-edit-container">

            <div class="login-card">

                <div class="login-heading">

                    <a class="brand" href="index.php" aria-label="StartConnect – Startseite">
                        <span class="brand-icon" aria-hidden="true">↗</span>
                        StartConnect
                    </a>

                    <p class="eyebrow profile-role-eyebrow">
                        <span></span>
                        <?= escapeProfile($roleConfig['badge']) ?>
                    </p>

                    <h1>Persönliche Daten</h1>

                    <p><?= escapeProfile($roleConfig['subtitle']) ?></p>

                </div>

                <?php if ($errorMessage !== null): ?>
                    <div class="login-error" role="alert">
                        <?= escapeProfile($errorMessage) ?>
                    </div>
                <?php endif; ?>

                <?php if ($successMessage !== null): ?>
                    <div class="contact-feedback contact-success" role="status">
                        <?= escapeProfile($successMessage) ?>
                    </div>
                <?php endif; ?>

                <form
                    id="edit-profile-form"
                    class="login-form"
                    action="edit-profile.php"
                    method="POST" novalidate
                >
                    <input type="hidden" name="csrf_token" value="<?= escapeProfile($_SESSION['profile_csrf_token']) ?>">

                    <div class="form-group">
                        <label for="email-readonly">E-Mail-Adresse</label>
                        <input
                            type="email"
                            id="email-readonly"
                            value="<?= escapeProfile((string) ($initialUser['email'] ?? '')) ?>"
                            disabled
                            aria-readonly="true"
                        >
                    </div>

                    <div class="form-group">
                        <label for="name">
                            <?= escapeProfile($roleConfig['nameLabel']) ?>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?= escapeProfile($formValues['name']) ?>"
                            data-initial-value="<?= escapeProfile((string) ($initialUser['name'] ?? '')) ?>"
                            placeholder="<?= escapeProfile($roleConfig['namePlaceholder']) ?>"
                            required
                            autocomplete="name"
                            <?= isset($fieldErrors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>
                        >

                        <?php if (isset($fieldErrors['name'])): ?>
                            <p id="name-error" class="contact-error"><?= escapeProfile($fieldErrors['name']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="address">
                            <?= escapeProfile($roleConfig['addressLabel']) ?>
                            <small>(<?= escapeProfile($roleConfig['addressHint']) ?>)</small>
                        </label>
                        <input
                            type="text"
                            id="address"
                            name="address"
                            value="<?= escapeProfile($formValues['address']) ?>"
                            data-initial-value="<?= escapeProfile((string) ($initialUser['address'] ?? '')) ?>"
                            placeholder="<?= escapeProfile($roleConfig['addressPlaceholder']) ?>"
                            <?= $isFounder ? 'required' : '' ?>
                            autocomplete="street-address"
                            <?= isset($fieldErrors['address']) ? 'aria-invalid="true" aria-describedby="address-error"' : '' ?>
                        >

                        <?php if (isset($fieldErrors['address'])): ?>
                            <p id="address-error" class="contact-error"><?= escapeProfile($fieldErrors['address']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="telephone">
                            <?= escapeProfile($roleConfig['phoneLabel']) ?>
                        </label>
                        <input
                            type="tel"
                            id="telephone"
                            name="telephone"
                            value="<?= escapeProfile($formValues['telephone']) ?>"
                            data-initial-value="<?= escapeProfile((string) ($initialUser['telephone'] ?? '')) ?>"
                            placeholder="+49 5121 111001"
                            autocomplete="tel"
                            <?= isset($fieldErrors['telephone']) ? 'aria-invalid="true" aria-describedby="telephone-error"' : '' ?>
                        >

                        <?php if (isset($fieldErrors['telephone'])): ?>
                            <p id="telephone-error" class="contact-error"><?= escapeProfile($fieldErrors['telephone']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="profile_bio">
                            <?= escapeProfile($roleConfig['bioLabel']) ?>
                            <small>(<?= escapeProfile($roleConfig['bioHint']) ?>)</small>
                        </label>
                        <textarea
                            id="profile_bio"
                            name="profile_bio"
                            rows="4"
                            data-initial-value="<?= escapeProfile((string) ($initialUser['profile_bio'] ?? '')) ?>"
                            placeholder="<?= escapeProfile($roleConfig['bioPlaceholder']) ?>"
                            <?= isset($fieldErrors['profile_bio']) ? 'aria-invalid="true" aria-describedby="profile_bio-error"' : '' ?>
                        ><?= escapeProfile($formValues['profile_bio']) ?></textarea>

                        <?php if (isset($fieldErrors['profile_bio'])): ?>
                            <p id="profile_bio-error" class="contact-error"><?= escapeProfile($fieldErrors['profile_bio']) ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if (!$isFounder): ?>
                        <div class="profile-card-row">
                            <div class="form-group">
                                <label for="card_last4">
                                    Karte (letzte 4 Ziffern)
                                    <small>(Optional)</small>
                                </label>
                                <input
                                    type="text"
                                    id="card_last4"
                                    name="card_last4"
                                    maxlength="4"
                                    inputmode="numeric"
                                    value="<?= escapeProfile($formValues['card_last4']) ?>"
                                    data-initial-value="<?= escapeProfile((string) ($initialUser['card_last4'] ?? '')) ?>"
                                    placeholder="1234"
                                    <?= isset($fieldErrors['card_last4']) ? 'aria-invalid="true" aria-describedby="card_last4-error"' : '' ?>
                                >

                                <?php if (isset($fieldErrors['card_last4'])): ?>
                                    <p id="card_last4-error" class="contact-error"><?= escapeProfile($fieldErrors['card_last4']) ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="card_expiry">
                                    Gültig bis
                                    <small>(MM/JJ)</small>
                                </label>
                                <input
                                    type="text"
                                    id="card_expiry"
                                    name="card_expiry"
                                    maxlength="7"
                                    value="<?= escapeProfile($formValues['card_expiry']) ?>"
                                    data-initial-value="<?= escapeProfile((string) ($initialUser['card_expiry'] ?? '')) ?>"
                                    placeholder="12/28"
                                    <?= isset($fieldErrors['card_expiry']) ? 'aria-invalid="true" aria-describedby="card_expiry-error"' : '' ?>
                                >

                                <?php if (isset($fieldErrors['card_expiry'])): ?>
                                    <p id="card_expiry-error" class="contact-error"><?= escapeProfile($fieldErrors['card_expiry']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="edit-profile-actions">
                        <button type="submit" class="button button-primary">
                            Speichern ↗
                        </button>

                        <button type="button" id="cancel-edit-profile" class="button button-outline">
                            Abbrechen
                        </button>
                    </div>

                </form>

                <div class="login-footer">
                    <a href="<?= escapeProfile($roleConfig['dashboardLink']) ?>">
                        Zurück zum Dashboard
                    </a>
                </div>

            </div>

        </div>

    </main>

    <script>
    (() => {
        const cancelBtn = document.getElementById('cancel-edit-profile');
        const form = document.getElementById('edit-profile-form');

        if (!cancelBtn || !form) return;

        cancelBtn.addEventListener('click', () => {
            form.querySelectorAll('[data-initial-value]').forEach((field) => {
                field.value = field.dataset.initialValue ?? '';
            });
        });
    })();
    </script>

</body>
</html>