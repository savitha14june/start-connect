<?php
declare(strict_types=1);

require_once __DIR__ . '/InvestmentPaymentDocument.php';

final class InvestmentPaymentMailer
{
    public static function send(string $recipient, array $payment): bool
    {
        $sender = getenv('STARTCONNECT_MAIL_FROM');
        if (!is_string($sender) || !filter_var($sender, FILTER_VALIDATE_EMAIL)
            || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $id = (int) $payment['id'];
        $filename = InvestmentPaymentDocument::filename($id);
        $boundary = 'StartConnect-' . bin2hex(random_bytes(16));
        $message = "Guten Tag,\n\n"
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
            . chunk_split(base64_encode(InvestmentPaymentDocument::render($payment)))
            . "--$boundary--\r\n";

        return @mail($recipient, "StartConnect: Ihre Investitionsanfrage SC-$id", $body, [
            'From' => $sender,
            'MIME-Version' => '1.0',
            'Content-Type' => "multipart/mixed; boundary=\"$boundary\"",
        ]);
    }
}
