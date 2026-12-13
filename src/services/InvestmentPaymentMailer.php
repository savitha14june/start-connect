<?php
// Bereitet E-Mails zur Zahlung und zur Bestätigung vor.
declare(strict_types=1);

require_once __DIR__ . '/InvestmentPaymentDocument.php';
require_once __DIR__ . '/StartConnectMailer.php';

final class InvestmentPaymentMailer
{
    public static function send(string $recipient, array $payment, bool $confirmation = false): bool
    {
        $id = (int) $payment['id'];
        if ($confirmation && ($payment['status'] ?? '') !== 'approved') {
            return false;
        }
        $filename = $confirmation
            ? "StartConnect-Bestaetigung-SC-$id.pdf"
            : InvestmentPaymentDocument::filename($id);
        $subject = $confirmation
            ? "StartConnect: Investition SC-$id freigegeben"
            : "StartConnect: Ihre Investitionsanfrage SC-$id";
        $boundary = 'StartConnect-' . bin2hex(random_bytes(16));
        $message = $confirmation
            ? "Guten Tag,\n\nIhre Investition SC-$id wurde freigegeben. "
                . "Anbei finden Sie Ihre Investitionsbestätigung als PDF. "
                . "Sie können die Bestätigung auch in Ihrem Investor-Dashboard herunterladen.\n\n"
                . "Freundliche Grüße\nIhr StartConnect-Team"
            : "Guten Tag,\n\n"
            . "vielen Dank für Ihre Investitionsanfrage SC-$id. Anbei finden Sie Ihre Zahlungsübersicht als PDF.\n\n"
            . "Sobald das Startup den Zahlungseingang gemeldet und StartConnect die Investition freigegeben hat, "
            . "erscheint sie in Ihrem Investor-Dashboard als bestätigt.\n\n"
            . "Freundliche Grüße\nIhr StartConnect-Team";
        $body = "--$boundary\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($message))
            . "--$boundary\r\n"
            . "Content-Type: application/pdf; name=\"$filename\"\r\n"
            . "Content-Disposition: attachment; filename=\"$filename\"\r\n"
            . "Content-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode(InvestmentPaymentDocument::render($payment, $confirmation)))
            . "--$boundary--\r\n";

        return StartConnectMailer::send($recipient, $subject, "multipart/mixed; boundary=\"$boundary\"", $body);
    }
}
