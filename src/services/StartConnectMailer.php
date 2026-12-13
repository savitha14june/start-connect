<?php
// Gemeinsamer E-Mail-Versand für die Funktionen der Plattform.
declare(strict_types=1);

final class StartConnectMailer
{
    public static function send(string $recipient, string $subject, string $contentType, string $body, string $transferHeader = ''): bool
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

        $message = "From: StartConnect <$sender>\r\n"
            . "To: <$recipient>\r\n"
            . "Subject: $subject\r\n"
            . 'Date: ' . date(DATE_RFC2822) . "\r\n"
            . "MIME-Version: 1.0\r\n"
            . "Content-Type: $contentType\r\n"
            . $transferHeader . "\r\n"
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
