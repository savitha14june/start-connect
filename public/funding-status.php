<?php
// Server-Endpunkt für den aktuellen Finanzierungsstand.
declare(strict_types=1);

require_once __DIR__ . '/../src/logger.php';
require_once __DIR__ . '/../src/repositories/StartupRepo.php';
require_once __DIR__ . '/../src/services/StartupService.php';

use App\Logger;

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

// Die Schnittstelle liefert nur Daten, die auch auf der Startseite stehen.
try {
    $pdo = require __DIR__ . '/../config/db.php';
    if (!$pdo instanceof PDO) {
        throw new RuntimeException('Datenbankverbindung nicht verfügbar.');
    }

    $logger = new Logger(__DIR__ . '/../logs/app.log');
    $service = new StartupService(new StartupRepo($pdo, $logger));
    $finanzierung = [];

    foreach ($service->getCompanyCards() as $startup) {
        $finanzierung[] = [
            'id' => $startup['id'],
            'investiert' => $startup['raised_amount'],
            'ziel' => $startup['funding_goal'],
            'offen' => $startup['remaining_amount'],
            'prozent' => $startup['progress_pct'] === ''
                ? null
                : (int) $startup['progress_pct'],
        ];
    }

    echo json_encode($finanzierung, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
} catch (Throwable $fehler) {
    error_log('StartConnect funding-status: ' . $fehler->getMessage());
    http_response_code(500);
    echo '{"fehler":"Finanzierungsdaten sind vorübergehend nicht verfügbar."}';
}