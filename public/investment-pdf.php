<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';

$user = (int) ($_SESSION['user_id'] ?? 0);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($user < 1 || ($_SESSION['user_role'] ?? '') !== 'investor') {
    http_response_code(403);
    exit('Bitte melde dich mit deinem Investorenkonto an.');
}

$pdo = require __DIR__ . '/../config/db.php';
$query = $pdo->prepare('SELECT * FROM investments
    WHERE id = ? AND investor_user_id = ? AND payment_iban IS NOT NULL');
$query->execute([$id, $user]);
$payment = $query->fetch(PDO::FETCH_ASSOC);
if (!$payment) {
    http_response_code(404);
    exit('Zahlungsübersicht nicht gefunden.');
}

$fields = [
    'StartConnect | Zahlungsübersicht',
    'Antrag und Verwendungszweck: SC-' . (int) $payment['id'],
    'Antragsdatum: ' . substr($payment['created_at'], 0, 10),
    'Investor: ' . $payment['investor_name'],
    'Startup: ' . $payment['payment_company'],
    'Anschrift: ' . ($payment['payment_company_address'] ?: 'Keine Angabe'),
    'Kontoinhaber: ' . $payment['payment_account_holder'],
    'IBAN: ' . trim(chunk_split($payment['payment_iban'], 4, ' ')),
    'Anlagebetrag an das Startup: ' . number_format((float) $payment['investment_amount'], 2, ',', '.') . ' €',
    'Diese Übersicht bestätigt keinen Zahlungseingang.',
];

$stream = '';
$y = 766;
foreach ($fields as $index => $field) {
    $field = preg_replace('/[[:cntrl:]]+/u', ' ', $field) ?? '';
    $encoded = iconv('UTF-8', 'Windows-1252//TRANSLIT', $field);
    foreach (explode("\n", wordwrap($encoded !== false ? $encoded : '', 74, "\n", true)) as $line) {
        $escaped = strtr($line, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
        $size = $index === 0 ? 20 : 12;
        $stream .= "BT /F1 $size Tf 48 $y Td ($escaped) Tj ET\n";
        $y -= 20;
    }
    $y -= 8;
}

$objects = [
    '<< /Type /Catalog /Pages 2 0 R >>',
    '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
    '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
    '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
    '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . 'endstream',
];

$pdf = "%PDF-1.4\n";
$offsets = [];
foreach ($objects as $index => $object) {
    $offsets[] = strlen($pdf);
    $pdf .= ($index + 1) . " 0 obj\n$object\nendobj\n";
}
$xref = strlen($pdf);
$pdf .= "xref\n0 6\n0000000000 65535 f \n";
foreach ($offsets as $offset) {
    $pdf .= sprintf("%010d 00000 n \n", $offset);
}
$pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n$xref\n%%EOF\n";

header('Cache-Control: private, no-store');
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="StartConnect-SC-' . (int) $id . '.pdf"');
echo $pdf;
