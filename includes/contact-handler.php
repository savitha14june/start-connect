<?php
// Verarbeitung der Eingaben aus dem Kontaktformular.
declare(strict_types=1);
require_once __DIR__ . '/../src/logger.php';
require_once __DIR__ . '/../src/repositories/ContactMessageRepo.php';
require_once __DIR__ . '/../src/services/ContactMessageService.php';

use App\Logger;

$logger = new Logger(__DIR__ . '/../logs/app.log');

$pdo = require __DIR__ . '/../config/db.php';
if (!($pdo instanceof PDO) && isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
    $pdo = $GLOBALS['pdo'];
}

$recipient = 'kontakt@startconnect.de';

$fields = [
    'first_name' => ['Vorname', 'text', 'given-name', 80, true],
    'last_name'  => ['Nachname', 'text', 'family-name', 80, true],
    'email'      => ['E-Mail', 'email', 'email', 190, true],
    'phone'      => ['Telefonnummer', 'tel', 'tel', 40, false],
    'subject'    => ['Betreff', 'text', 'off', 120, false],
    'message'    => ['Nachricht', 'textarea', 'off', 3000, true],
];

$form = array_fill_keys(array_keys($fields), '');
$errors = [];
$formError = '';
$sent = ($_SESSION['contact_sent'] ?? false) === true;

unset($_SESSION['contact_sent']);
$_SESSION['contact_token'] ??= bin2hex(random_bytes(32));

function contactEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['contact_token'], $token)) {
        $formError = 'Das Formular ist abgelaufen. Bitte lade die Seite neu.';
    }

    foreach ($fields as $name => [$label, $type, $autocomplete, $maxLength, $required]) {
        $value = $_POST[$name] ?? '';
        $value = is_string($value) ? trim($value) : '';

        if (strlen($value) > $maxLength * 4) {
            $errors[$name] = 'Die Eingabe ist zu lang.';
            continue;
        }

        $form[$name] = $value;

        if ($required && $value === '') {
            $errors[$name] = 'Bitte fülle das Feld „' . $label . '“ aus.';
        } elseif (preg_match('/\A.{0,' . $maxLength . '}\z/us', $value) !== 1) {
            $errors[$name] = 'Bitte kürze die Eingabe auf maximal ' . $maxLength . ' Zeichen.';
        }
    }

    if (!isset($errors['email']) && $form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Bitte gib eine gültige E-Mail-Adresse ein, zum Beispiel name@beispiel.de.';
    }

    if ($errors && $formError === '') {
        $formError = 'Bitte prüfe die markierten Felder.';
    }

    if ($errors === [] && $formError === '') {
        if (!($pdo instanceof PDO)) {
            $logger->error('Database PDO instance missing in public/kontakt.php');
            $formError = 'Datenbankverbindung nicht verfügbar. Bitte versuche es später erneut.';
        } else {
            $service = new ContactMessageService(new ContactMessageRepo($pdo, $logger));
            $userId = isset($_SESSION['user_id']) && is_int($_SESSION['user_id'])
                ? $_SESSION['user_id']
                : null;
            $companyId = isset($_GET['company_id']) && is_string($_GET['company_id']) && ctype_digit($_GET['company_id'])
                ? (int) $_GET['company_id']
                : null;

            $result = $service->submitContactForm($form, $errors, $userId, $companyId);

            if ($result['ok']) {
                $_SESSION['contact_sent'] = true;
                $_SESSION['contact_token'] = bin2hex(random_bytes(32));
                header('Location: ' . $contactPage . '#kontaktformular', true, 303);
                exit;
            }

            $formError = $result['error'] !== ''
                ? $result['error']
                : 'Deine Nachricht konnte nicht gespeichert werden. Bitte versuche es später erneut.';
        }
    }
}
