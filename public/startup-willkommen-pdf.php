<?php
// Download des Begrüßungs-PDFs für Gründer.
declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../src/services/InvestmentPaymentDocument.php';

$owner = (int) ($_SESSION['user_id'] ?? 0);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($owner < 1 || ($_SESSION['user_role'] ?? '') !== 'founder') {
    http_response_code(403);
    exit('Bitte melden Sie sich mit Ihrem Gründerkonto an.');
}
if (!$id) {
    http_response_code(404);
    exit('Willkommensschreiben nicht verfügbar.');
}

$pdo = require __DIR__ . '/../config/db.php';
$query = $pdo->prepare(
    "SELECT c.id, c.name, c.logo_path, image.image_data AS startup_logo
     FROM companies c
     LEFT JOIN company_images image ON image.company_id = c.id AND image.kind = 'logo'
     WHERE c.id = ? AND c.owner_user_id = ? AND c.status = 'approved'"
);
$query->execute([$id, $owner]);
$company = $query->fetch(PDO::FETCH_ASSOC);
if (!$company) {
    http_response_code(404);
    exit('Willkommensschreiben nicht verfügbar.');
}

$pdf = InvestmentPaymentDocument::renderWelcome($company);
header('Cache-Control: private, no-store');
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="StartConnect-Willkommen-SC-' . $id . '.pdf"');
echo $pdf;
