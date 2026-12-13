<?php
// Registrierung für Gründerkonten und ihre Startup-Profile.
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../src/logger.php';
require_once __DIR__ . '/../src/repositories/CompanySignupRepo.php';
require_once __DIR__ . '/../src/services/CompanySignupService.php';

use App\Logger;

$logger = new Logger(__DIR__ . '/../logs/app.log');

$pdo = require __DIR__ . '/../config/db.php';
if (!($pdo instanceof PDO) && isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
    $pdo = $GLOBALS['pdo'];
}

$fields = [
    'founder_name'       => ['Dein Name (Gründer/in)', 'text', 'name', 150, true],
    'email'              => ['E-Mail-Adresse', 'email', 'email', 190, true],
    'password'           => ['Passwort (mind. 8 Zeichen)', 'password', 'new-password', 120, true],
    'password_confirm'   => ['Passwort wiederholen', 'password', 'new-password', 120, true],
    'telephone'          => ['Telefonnummer', 'tel', 'tel', 50, false],
    'address'            => ['Adresse / Standort', 'text', 'street-address', 255, false],
    'company_name'       => ['Unternehmensname', 'text', 'organization', 150, true],
    'category'           => ['Branche', 'text', 'off', 100, true],
    'tagline'            => ['Kernaussage (Tagline)', 'text', 'off', 255, true],
    'tax_number'         => ['Steuernummer', 'text', 'off', 100, true],
    'company_valuation'  => ['Unternehmensbewertung (€)', 'text', 'off', 20, true],
    'funding_goal'       => ['Finanzierungsziel (€)', 'text', 'off', 20, true],
    'minimum_investment' => ['Mindestinvestment (€)', 'text', 'off', 20, false],
    'profit_return_pct'  => ['Erwartete Rendite (%)', 'text', 'off', 10, true],
    'iban'               => ['IBAN', 'text', 'off', 50, true],
    'account_holder'     => ['Kontoinhaber', 'text', 'off', 150, true],
    'profile_bio'        => ['Kurzprofil Gründerteam', 'textarea', 'off', 1500, false],
    'description'        => ['Geschäftsidee & Beschreibung', 'textarea', 'off', 3000, true],
];

$form = array_fill_keys(array_keys($fields), '');
$errors = [];
$termsAccepted = ($_POST['accept_terms'] ?? null) === '1';
$formError = '';
$registered = ($_SESSION['company_signup_success'] ?? false) === true;

unset($_SESSION['company_signup_success']);
$_SESSION['signup_company_token'] ??= bin2hex(random_bytes(32));

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['signup_company_token'], $token)) {
        $formError = 'Das Formular ist abgelaufen. Bitte lade die Seite neu.';
    }

    $input = [];
    foreach ($fields as $name => [$label, $type, $autocomplete, $maxLength, $required]) {
        $raw = $_POST[$name] ?? '';
        $input[$name] = is_string($raw) ? $raw : '';
        $value = is_string($raw) ? trim($raw) : '';
        if ($type !== 'password') {
            $form[$name] = $value;
        }
    }

    if (!$termsAccepted) {
        $errors['accept_terms'] = 'Bitte akzeptiere die AGB, um dich zu registrieren.';
        if ($formError === '') {
            $formError = 'Bitte prüfe die markierten Felder.';
        }
    }

    if ($formError === '') {
        if (!($pdo instanceof PDO)) {
            $logger->error('Database PDO instance missing in public/signup-company.php');
            $formError = 'Datenbankverbindung nicht verfügbar. Bitte versuche es später erneut.';
        } else {
            $service = new CompanySignupService(new CompanySignupRepo($pdo, $logger));
            $result = $service->register($input, $_FILES);

            if ($result['ok']) {
                $_SESSION['company_signup_success'] = true;
                $_SESSION['signup_company_token'] = bin2hex(random_bytes(32));
                header('Location: signup-company.php#registrierung', true, 303);
                exit;
            }

            $errors = $result['errors'];
            $formError = $result['formError'];
        }
    }
}
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Registriere dein Startup und dein Gründerkonto auf StartConnect.">
    <title>Unternehmen registrieren · StartConnect</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <a class="skip-link" href="#inhalt">Zum Inhalt springen</a>

    <?php require __DIR__ . '/../includes/header.php'; ?>

    <main id="inhalt">
        <section class="contact-hero" aria-labelledby="company-signup-title">
            <div class="container">
                <p class="eyebrow">Für Gründerteams</p>
                <h1 id="company-signup-title">Startup <em>registrieren</em> und Team anlegen.</h1>
                <p class="contact-lead">
                    Lege dein Gründerkonto und das Unternehmensprofil für StartConnect an.
                    Nach der Prüfung durch unser Team erscheint dein Profil im Verzeichnis.
                </p>
            </div>
        </section>

        <section class="contact-form-section" id="registrierung" aria-labelledby="form-heading">
            <div class="container contact-section">
                <h2 id="form-heading">Unternehmens- &amp; Gründerdaten</h2>
                <p class="contact-note">Felder mit * sind Pflichtfelder.</p>

                <?php if ($registered): ?>
                    <p class="contact-feedback contact-success" role="status">
                        Danke! Dein Gründerkonto und dein Unternehmensprofil wurden gespeichert und warten auf Freigabe.
                    </p>
                <?php elseif ($formError !== ''): ?>
                    <p class="contact-feedback contact-error" role="alert">
                        <?= h($formError) ?>
                    </p>
                <?php endif; ?>

                <form class="contact-form" method="post" novalidate enctype="multipart/form-data" action="signup-company.php#registrierung">
                    <input type="hidden" name="token" value="<?= h($_SESSION['signup_company_token']) ?>">

                    <?php foreach ($fields as $name => [$label, $type, $autocomplete, $maxLength, $required]): ?>
                        <?php
                        $wide = in_array($name, ['tagline', 'profile_bio', 'description'], true);
                        $invalid = isset($errors[$name]);
                        $displayValue = $type === 'password' ? '' : $form[$name];
                        ?>
                        <div class="contact-field<?= $wide ? ' contact-wide' : '' ?>">
                            <label for="<?= h($name) ?>">
                                <?= h($label) ?>
                                <?php if ($required): ?>
                                    <span aria-hidden="true">*</span>
                                <?php else: ?>
                                    <small>(optional)</small>
                                <?php endif; ?>
                            </label>

                            <?php if ($type === 'textarea'): ?>
                                <textarea id="<?= h($name) ?>" name="<?= h($name) ?>" rows="5"
                                          maxlength="<?= $maxLength ?>" <?= $required ? 'required' : '' ?>
                                          <?= $invalid ? 'aria-invalid="true" aria-describedby="' . h($name) . '-error"' : '' ?>><?= h($displayValue) ?></textarea>
                            <?php else: ?>
                                <input id="<?= h($name) ?>" name="<?= h($name) ?>" type="<?= h($type) ?>"
                                       autocomplete="<?= h($autocomplete) ?>" maxlength="<?= $maxLength ?>"
                                       value="<?= h($displayValue) ?>" <?= $required ? 'required' : '' ?>
                                       <?= $invalid ? 'aria-invalid="true" aria-describedby="' . h($name) . '-error"' : '' ?>>
                            <?php endif; ?>

                            <?php if ($invalid): ?>
                                <p id="<?= h($name) ?>-error" class="contact-error"><?= h($errors[$name]) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <?php foreach (['cover' => 'Titelfoto', 'logo' => 'Startup-Logo'] as $name => $label): ?>
                        <div class="contact-field">
                            <label for="<?= h($name) ?>"><?= h($label) ?> <span aria-hidden="true">*</span></label>
                            <input id="<?= h($name) ?>" name="<?= h($name) ?>" type="file" required
                                   accept="image/jpeg,image/png" aria-describedby="<?= h($name) ?>-hilfe<?= isset($errors[$name]) ? ' ' . h($name) . '-error' : '' ?>"
                                   <?= isset($errors[$name]) ? 'aria-invalid="true"' : '' ?>>
                            <small id="<?= h($name) ?>-hilfe">JPG oder PNG, maximal 700 KB und 2.500 Pixel je Seite.</small>
                            <?php if (isset($errors[$name])): ?>
                                <p id="<?= h($name) ?>-error" class="contact-error"><?= h($errors[$name]) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <div class="contact-wide">
                        <label for="accept-terms">
                            <input type="checkbox" id="accept-terms" name="accept_terms" value="1" required
                                <?= $termsAccepted ? 'checked' : '' ?>
                                <?= isset($errors['accept_terms']) ? 'aria-invalid="true" aria-describedby="accept-terms-error"' : '' ?>>
                            Ich akzeptiere die Allgemeinen Geschäftsbedingungen (AGB). *
                        </label>
                        <p><a href="agb.php" target="_blank" rel="noopener">AGB lesen (öffnet einen neuen Tab)</a></p>
                        <?php if (isset($errors['accept_terms'])): ?>
                            <p id="accept-terms-error" class="contact-error"><?= h($errors['accept_terms']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="contact-wide">
                        <button class="button button-dark" type="submit">
                            Unternehmen registrieren <span aria-hidden="true">↗</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../includes/footer.html'; ?>
</body>
</html>
