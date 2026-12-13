<?php
// Anfrage zum Speichern oder Entfernen eines Favoriten.
declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../src/logger.php';
require_once __DIR__ . '/../src/repositories/FavoriteCompanyRepo.php';
require_once __DIR__ . '/../src/services/FavoriteCompanyService.php';

use App\Logger;

$investorId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$isInvestor = $investorId !== false && (($_SESSION['user_role'] ?? '') === 'investor');

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
    || (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !$isInvestor) {
    if ($wantsJson) {
        http_response_code($isInvestor ? 405 : 403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'message' => 'Nicht erlaubt.']);
        exit;
    }
    header('Location: ../public/dashboard-investoren.php#entdecken', true, 302);
    exit;
}

$returnUrl = match ($_POST['return_to'] ?? '') {
    'directory' => '../public/startups-entdecken.php#startups',
    'favorites' => '../public/dashboard-investoren.php#merkliste',
    default => '../public/dashboard-investoren.php#entdecken',
};

$companyId = filter_var($_POST['company_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($companyId === false) {
    if ($wantsJson) {
        http_response_code(400);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'message' => 'Ungültige Startup-ID.']);
        exit;
    }
    header('Location: ' . $returnUrl, true, 303);
    exit;
}

$logger = new Logger(__DIR__ . '/../logs/app.log');
$pdo = require __DIR__ . '/../config/db.php';

$repo = new FavoriteCompanyRepo($pdo, $logger);
$service = new FavoriteCompanyService($pdo, $repo, $logger);
$result = $service->toggleFavorite((int) $investorId, (int) $companyId, ($_POST['remove'] ?? '') === '1');

if ($wantsJson) {
    http_response_code($result['ok'] ? 200 : 400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result);
    exit;
}

header('Location: ' . $returnUrl, true, 303);
exit;
