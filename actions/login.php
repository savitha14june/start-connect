<?php
// Anmeldung und Weiterleitung nach der Anmeldung.

declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';

$loginPage = '../public/login.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: ' . $loginPage, true, 302);
    exit;
}

$emailInput = $_POST['email'] ?? '';
$passwordInput = $_POST['password'] ?? '';

$email = is_string($emailInput) ? trim($emailInput) : '';
$loginPassword = is_string($passwordInput) ? $passwordInput : '';

$fieldErrors = [];
if ($email === '') {
    $fieldErrors['email'] = 'Bitte geben Sie Ihre E-Mail-Adresse ein.';
} elseif (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $fieldErrors['email'] = 'Bitte geben Sie eine gültige E-Mail-Adresse ein, zum Beispiel name@beispiel.de.';
}
if ($loginPassword === '') {
    $fieldErrors['password'] = 'Bitte geben Sie Ihr Passwort ein.';
}
$_SESSION['login_email'] = substr($email, 0, 190);
if ($fieldErrors) {
    $_SESSION['login_field_errors'] = $fieldErrors;
    $_SESSION['login_error'] = 'Bitte prüfen Sie die markierten Felder.';
    header('Location: ' . $loginPage, true, 303);
    exit;
}

try {
    $pdo = require __DIR__ . '/../config/db.php';

    require_once __DIR__ . '/../src/Logger.php';
    require_once __DIR__ . '/../src/repositories/UserRepo.php';
    require_once __DIR__ . '/../src/services/UserService.php';

    $logger = new \App\Logger(__DIR__ . '/../logs/app.log');
    $userRepo = new UserRepo($pdo);
    $userService = new UserService($userRepo, $logger);

    $user = $userService->login($email, $loginPassword);

    if (!$user) {
        $_SESSION['login_error'] = 'E-Mail-Adresse oder Passwort ist ungültig.';
        header('Location: ' . $loginPage, true, 303);
        exit;
    }

    session_regenerate_id(true);
    unset($_SESSION['login_error'], $_SESSION['login_email'], $_SESSION['login_field_errors']);

    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_name'] = (string) $user['name'];
    $_SESSION['user_role'] = (string) $user['role'];

   $target = match ($_SESSION['user_role']) {
    'investor' => '../public/dashboard-investoren.php',
    'admin'    => '../public/admin.php',
    'founder'  => '../public/dashboard-founder.php',
    default    => '../public/index.php',
};

    header('Location: ' . $target, true, 303);
    exit;
} catch (Throwable $e) {
    if (isset($logger)) {
        $logger->error('Fehler beim Login', [
            'error' => $e->getMessage(),
        ]);
    } else {
        error_log('Login error: ' . $e->getMessage());
    }

    $_SESSION['login_error'] = 'Bei der Anmeldung ist ein Fehler aufgetreten. Bitte versuche es erneut.';
    header('Location: ' . $loginPage, true, 303);
    exit;
}
