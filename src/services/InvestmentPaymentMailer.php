<?php
declare(strict_types=1);

require_once __DIR__ . '/InvestmentPaymentDocument.php';

final class InvestmentPaymentMailer
{
    public static function send(string $recipient, array $payment, bool $confirmation = false): bool
    {
        $sender = getenv('STARTCONNECT_MAIL_FROM') ?: 'start.connect@gmx.de';
        $passwordFile = dirname(__DIR__, 4) . '/etc/startconnect-gmx-password';
        $password = getenv('STARTCONNECT_SMTP_PASSWORD');
        if (!$password && is_readable($passwordFile)) {
            $password = trim((string) file_get_contents($passwordFile));
        }
        if (!$password) {
            return false;
        }
        if (!is_string($sender) || !filter_var($sender, FILTER_VALIDATE_EMAIL)
            || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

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

        $message = "From: StartConnect <$sender>\r\n"
            . "To: <$recipient>\r\n"
            . "Subject: $subject\r\n"
            . 'Date: ' . date(DATE_RFC2822) . "\r\n"
            . "MIME-Version: 1.0\r\n"
            . "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n\r\n"
            . $body;
        $offset = 0;
        $smtp = curl_init('smtp://mail.gmx.net:587');
        curl_setopt_array($smtp, [
            CURLOPT_USE_SSL => CURLUSESSL_ALL,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERNAME => $sender,
            CURLOPT_PASSWORD => $password,
            CURLOPT_MAIL_FROM => "<$sender>",
            CURLOPT_MAIL_RCPT => ["<$recipient>"],
            CURLOPT_UPLOAD => true,
            CURLOPT_INFILESIZE => strlen($message),
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_READFUNCTION => static function ($handle, $input, int $length) use ($message, &$offset): string {
                $part = substr($message, $offset, $length);
                $offset += strlen($part);
                return $part;
            },
        ]);
        if (curl_exec($smtp) === false) {
            error_log('StartConnect GMX SMTP: cURL ' . curl_errno($smtp)
                . ', SMTP ' . curl_getinfo($smtp, CURLINFO_RESPONSE_CODE));
            return false;
        }

        return true;
    }
}
