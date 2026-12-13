<?php
// PDF-Download für die Zahlungsübersicht und die Investitionsbestätigung.
declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../src/services/InvestmentPaymentDocument.php';

$user = (int) ($_SESSION['user_id'] ?? 0);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($user < 1 || ($_SESSION['user_role'] ?? '') !== 'investor') {
    http_response_code(403);
    exit('Bitte melde dich mit deinem Investorenkonto an.');
}

$pdo = require __DIR__ . '/../config/db.php';
$payment = InvestmentPaymentDocument::find($pdo, (int) $id, $user);
$confirmation = ($_GET['document'] ?? '') === 'confirmation';
if (!$payment || ($confirmation && $payment['status'] !== 'approved')) {
    http_response_code(404);
    exit('Zahlungsübersicht nicht gefunden.');
}

$pdf = InvestmentPaymentDocument::render($payment, $confirmation);
$filename = $confirmation
    ? 'StartConnect-Bestaetigung-SC-' . (int) $id . '.pdf'
    : InvestmentPaymentDocument::filename((int) $id);
header('Cache-Control: private, no-store');
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
echo $pdf;
