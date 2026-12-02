<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/admin-auth.php';

// Datenbankverbindung
$pdo = require __DIR__ . '/../config/db.php';

// Repository und Service
require_once __DIR__ . '/../src/repositories/InvestmentRepo.php';
require_once __DIR__ . '/../src/services/InvestmentService.php';


// Nur POST-Anfragen erlauben
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/admin.php#investments');
    exit;
}


// Eingaben abrufen
$investmentId = filter_var(
    $_POST['investment_id'] ?? null,
    FILTER_VALIDATE_INT
);

$newStatus = trim($_POST['status'] ?? '');


// Eingaben überprüfen
if ($investmentId === false || $investmentId === null || $investmentId <= 0) {

    $_SESSION['admin_investment_notice'] =
        'Ungültige Investitions-ID.';

    header('Location: ../public/admin.php#investments');
    exit;
}


// Logger vorbereiten
$logger = new \App\Logger(
    __DIR__ . '/../logs/app.log'
);


// Repository und Service erstellen
$investmentRepo = new InvestmentRepo($pdo, $logger);

$investmentService = new InvestmentService($investmentRepo);


// Investitionsstatus aktualisieren
$result = $investmentService->updateInvestmentStatus(
    $investmentId,
    $newStatus
);


// Ergebnis in der Session speichern
$_SESSION['admin_investment_notice'] = $result['message'];


// Zur Admin-Seite zurückkehren
header('Location: ../public/admin.php#investments');
exit;