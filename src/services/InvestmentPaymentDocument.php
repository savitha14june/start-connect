<?php
// Erzeugt PDF-Dokumente für Investitionen und Gründer.
declare(strict_types=1);

final class InvestmentPaymentDocument
{
    // Lädt den Antrag über seine ID und die ID des Investors.
    public static function find(PDO $pdo, int $id, int $investorId): ?array
    {
        $statement = $pdo->prepare(
            "SELECT i.id, i.created_at, i.investor_name, i.investment_amount, i.status, i.payment_received_at, c.company_valuation,
                    COALESCE(i.payment_company, c.name) AS payment_company, i.payment_company_address, i.payment_iban,
                    i.payment_account_holder, c.logo_path, image.image_data AS startup_logo
             FROM investments i
             JOIN companies c ON c.id = i.company_id
             LEFT JOIN company_images image ON image.company_id = c.id AND image.kind = 'logo'
             WHERE i.id = ? AND i.investor_user_id = ? AND (i.payment_iban IS NOT NULL OR i.status = 'approved')"
        );
        $statement->execute([$id, $investorId]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function filename(int $id): string
    {
        return "StartConnect-SC-$id.pdf";
    }

    // Erstellt je nach Status die Zahlungsübersicht oder die Bestätigung als PDF.
    public static function render(array $payment, bool $confirmation = false): string
    {
        $id = (int) $payment['id'];
        // PDO liefert den DECIMAL-Betrag mit zwei Nachkommastellen.
        [$euros, $cents] = explode('.', (string) $payment['investment_amount']);
        $investmentCents = (int) $euros * 100 + (int) $cents;
        $feeCents = intdiv($investmentCents + 25, 50); // 2 %, auf volle Cent gerundet.
        $amount = self::formatMoney($investmentCents);
        $fee = self::formatMoney($feeCents);
        $total = self::formatMoney($investmentCents + $feeCents);
        if ($confirmation || $payment['payment_iban'] === null) {
            $logo = self::startupLogo($payment);
            $page = "0.063 0.173 0.141 rg 0 655 595 187 re f\n"
                . "0.86 0.98 0.53 rg 44 780 24 24 re f\n"
                . "0.063 0.173 0.141 RG 1.8 w 50 786 m 62 798 l 54 798 m 62 798 l 62 790 l S\n"
                . self::text('StartConnect', 78, 787, 16, true, '1 1 1')
                . self::text('Investitionsbestätigung', 44, 710, 29, true, '1 1 1')
                . "0.92 0.96 0.92 rg 44 562 507 76 re f\n"
                . self::text("ANTRAG SC-$id  ·  BESTÄTIGT", 60, 613, 10, true)
                . self::text($amount, 60, 581, 24, true);
            if ($logo !== null) {
                $page .= "q 58 0 0 58 478 571 cm /StartupLogo Do Q\n";
            } else {
                $initial = mb_strtoupper(mb_substr(trim($payment['payment_company']), 0, 1));
                $page .= "0.81 0.90 0.83 rg 487 578 44 44 re f\n"
                    . self::text($initial, 501, 591, 22, true);
            }
            $valuation = (float) ($payment['company_valuation'] ?? 0);
            $share = $valuation > 0 && $investmentCents <= $valuation * 100
                ? number_format($investmentCents / $valuation, 4, ',', '.') . ' %'
                : 'Nicht berechenbar';
            $received = $payment['payment_received_at'] ?? null;
            $submitted = substr((string) ($payment['created_at'] ?? ''), 0, 10);
            $y = 532;
            foreach ([
                'Startup' => $payment['payment_company'],
                'Investor' => $payment['investor_name'],
                'Antragsdatum' => $submitted,
                'Anlagebetrag an das Startup' => $amount,
                'Plattformgebühr StartConnect (2 %)' => $fee,
                'Gesamtbetrag inkl. Gebühr' => $total,
                'Zahlungseingang gemeldet' => $received ? date('d.m.Y · H:i', strtotime($received)) : 'Nicht dokumentiert',
                'Unternehmensbewertung' => $valuation > 0 ? number_format($valuation, 2, ',', '.') . ' €' : 'Nicht hinterlegt',
                'Rechnerischer Anteil' => $share,
            ] as $label => $value) {
                $page .= self::text($label, 44, $y, 10, true);
                foreach (explode("\n", wordwrap(self::encode($value), 43, "\n", true)) as $line) {
                    $page .= self::encodedText($line, 222, $y, 10, false, '0.063 0.173 0.141');
                    $y -= 14;
                }
                $page .= "0.83 0.89 0.85 RG 0.5 w 44 $y m 551 $y l S\n";
                $y -= 17;
            }
            $page .= self::text('Die Investition wurde in StartConnect freigegeben.', 44, 132, 11, true)
                . self::text('Die Plattformgebühr wird separat ausgewiesen. Ihr Zahlungseingang ist hier nicht bestätigt.', 44, 112, 9)
                . self::text('Der rechnerische Anteil basiert auf der aktuell hinterlegten Bewertung.', 44, 94, 10)
                . self::text('Der verbindliche Anteil ergibt sich aus den Beteiligungsunterlagen.', 44, 77, 10);
            return self::assemble($page, $logo);
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', substr($payment['created_at'], 0, 10));
        $logo = self::startupLogo($payment);

        // StartConnect-Wortmarke und Pfeilzeichen als scharfe PDF-Vektoren.
        $page = "0.063 0.173 0.141 rg 0 655 595 187 re f\n"
            . "0.86 0.98 0.53 rg 44 780 24 24 re f\n"
            . "0.063 0.173 0.141 RG 1.8 w 50 786 m 62 798 l 54 798 m 62 798 l 62 790 l S\n";
        $page .= self::text('StartConnect', 78, 787, 16, true, '1 1 1')
            . self::text("ANTRAG  SC-$id", 44, 741, 10, true, '0.86 0.98 0.53')
            . self::text('Zahlungsübersicht', 44, 699, 32, true, '1 1 1');

        $page .= "0.92 0.96 0.92 rg 44 517 507 116 re f\n";
        $page .= self::text('KOSTENÜBERSICHT', 60, 613, 10, true)
            . self::text('Anlagebetrag an das Startup', 60, 590, 11)
            . self::text($amount, 307, 590, 11, true)
            . self::text('Plattformgebühr an StartConnect (2 %)', 60, 570, 11)
            . self::text($fee, 307, 570, 11, true)
            . "0.71 0.81 0.73 RG 0.6 w 60 558 m 457 558 l S\n"
            . self::text('Gesamtbetrag', 60, 535, 14, true)
            . self::text($total, 307, 535, 14, true);
        if ($logo !== null) {
            $page .= "q 58 0 0 58 478 560 cm /StartupLogo Do Q\n";
        } else {
            $initial = mb_strtoupper(mb_substr(trim($payment['payment_company']), 0, 1));
            $page .= "0.81 0.90 0.83 rg 487 567 44 44 re f\n"
                . self::text($initial, 501, 580, 22, true);
        }

        $page .= self::text('Überweisung an das Startup: nur den Anlagebetrag senden.', 44, 493, 10, true);
        $y = 468;
        foreach ([
            'Startup' => $payment['payment_company'],
            'Anschrift' => $payment['payment_company_address'] ?: 'Keine Angabe',
            'Kontoinhaber' => $payment['payment_account_holder'],
            'IBAN des Startups' => trim(chunk_split($payment['payment_iban'], 4, ' ')),
            'Verwendungszweck' => "SC-$id",
            'Investor' => $payment['investor_name'],
            'Antragsdatum' => $date ? $date->format('d.m.Y') : 'Keine Angabe',
        ] as $label => $value) {
            $page .= self::text($label, 44, $y, 10, true);
            foreach (explode("\n", wordwrap(self::encode((string) $value), 43, "\n", true)) as $line) {
                $page .= self::encodedText($line, 175, $y, 9, false, '0.063 0.173 0.141');
                $y -= 12;
            }
            $page .= "0.83 0.89 0.85 RG 0.5 w 44 $y m 551 $y l S\n";
            $y -= 15;
        }

        $page .= self::text('Plattformgebühr und Zahlungsstatus', 44, 91, 11, true)
            . self::text('Die Gebühr fällt bei abgeschlossener Investition an und geht separat an StartConnect.', 44, 73, 10)
            . self::text('Zahlungsdaten für die Gebühr bitte separat bei StartConnect erfragen.', 44, 57, 10)
            . self::text('Den aktuellen Status findest du im Investor-Dashboard.', 44, 41, 10);

        return self::assemble($page, $logo);
    }

    // Erstellt das Begrüßungs-PDF für ein Startup.
    public static function renderWelcome(array $company): string
    {
        $logo = self::startupLogo($company);
        $name = trim((string) $company['name']);
        $id = (int) $company['id'];
        $page = "0.063 0.173 0.141 rg 0 606 595 236 re f\n"
            . "0.86 0.98 0.53 rg 44 780 24 24 re f\n"
            . "0.063 0.173 0.141 RG 1.8 w 50 786 m 62 798 l 54 798 m 62 798 l 62 790 l S\n";
        $page .= self::text('StartConnect', 78, 787, 16, true, '1 1 1')
            . self::text('IHR STARTUP-PROFIL IST FREIGEGEBEN', 44, 738, 10, true, '0.86 0.98 0.53')
            . self::text('Willkommen bei', 44, 686, 38, true, '1 1 1')
            . self::text('StartConnect!', 44, 641, 38, true, '1 1 1');

        $page .= "0.92 0.96 0.92 rg 44 493 507 87 re f\n";
        if ($logo !== null) {
            $page .= "q 62 0 0 62 474 505 cm /StartupLogo Do Q\n";
        } else {
            $page .= "0.81 0.90 0.83 rg 484 514 44 44 re f\n"
                . self::text(mb_strtoupper(mb_substr($name, 0, 1)), 498, 528, 22, true);
        }
        $page .= self::text("STARTUP-PROFIL  ·  SC-$id", 60, 560, 9, true);
        $y = 542;
        foreach (explode("\n", wordwrap(self::encode($name), 47, "\n", true)) as $line) {
            $page .= self::encodedText($line, 60, $y, 11, true, '0.063 0.173 0.141');
            $y -= 12;
        }

        $page .= self::text('Liebes Gründerteam,', 44, 455, 16, true)
            . self::text('schön, dass Sie Teil der StartConnect-Community sind. Ihr Profil ist jetzt', 44, 428, 12)
            . self::text('freigegeben und kann von Investorinnen und Investoren entdeckt werden.', 44, 408, 12)
            . self::text('So geht es weiter', 44, 346, 21, true)
            . self::text('01', 44, 305, 11, true)
            . self::text('Unternehmensprofil ansehen', 77, 305, 13, true)
            . self::text('Prüfen Sie, wie Ihr Startup in der Übersicht dargestellt wird.', 77, 282, 11)
            . self::text('02', 44, 236, 11, true)
            . self::text('Investitionsanfragen im Blick behalten', 77, 236, 13, true)
            . self::text('Neue Anfragen finden Sie in Ihrem Gründer-Dashboard.', 77, 213, 11)
            . self::text('03', 44, 167, 11, true)
            . self::text('Zahlungseingänge melden', 77, 167, 13, true)
            . self::text('Melden Sie im Dashboard, sobald eine Zahlung eingegangen ist.', 77, 144, 11)
            . self::text('Wir wünschen Ihnen einen guten Start!', 44, 76, 11)
            . self::text('Ihr StartConnect-Team', 44, 54, 11, true);

        return self::assemble($page, $logo);
    }

    // Setzt die vorbereiteten Inhalte zu einer PDF-Datei zusammen.
    private static function assemble(string $page, ?string $logo): string
    {
        $images = $logo === null ? '' : '/XObject << /StartupLogo 7 0 R >>';
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> $images >> /Contents 6 0 R >>",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            '<< /Length ' . strlen($page) . " >>\nstream\n" . $page . 'endstream',
        ];
        if ($logo !== null) {
            $objects[] = '<< /Type /XObject /Subtype /Image /Width 160 /Height 160 /ColorSpace /DeviceRGB'
                . ' /BitsPerComponent 8 /Filter /DCTDecode /Length ' . strlen($logo)
                . " >>\nstream\n" . $logo . "\nendstream";
        }

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1) . " 0 obj\n$object\nendobj\n";
        }
        $xref = strlen($pdf);
        $size = count($objects) + 1;
        $pdf .= "xref\n0 $size\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        return $pdf . "trailer\n<< /Size $size /Root 1 0 R >>\nstartxref\n$xref\n%%EOF\n";
    }

    private static function formatMoney(int $cents): string
    {
        return number_format(intdiv($cents, 100), 0, ',', '.')
            . ',' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT) . ' €';
    }

    private static function startupLogo(array $payment): ?string
    {
        $data = $payment['startup_logo'] ?? null;
        $path = $payment['logo_path'] ?? '';
        if (!$data && preg_match('~\Aimages/startups/[a-zA-Z0-9_-]+\.(?:webp|png|jpe?g)\z~i', $path)) {
            $data = @file_get_contents(__DIR__ . '/../../public/' . $path);
        }
        if (!$data || !function_exists('imagecreatefromstring')) {
            return null;
        }
        $source = @imagecreatefromstring($data);
        if ($source === false) {
            return null;
        }
        $canvas = imagecreatetruecolor(160, 160);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        $scale = 144 / max(imagesx($source), imagesy($source));
        $width = max(1, (int) round(imagesx($source) * $scale));
        $height = max(1, (int) round(imagesy($source) * $scale));
        imagecopyresampled($canvas, $source, intdiv(160 - $width, 2), intdiv(160 - $height, 2), 0, 0,
            $width, $height, imagesx($source), imagesy($source));
        ob_start();
        try {
            return imagejpeg($canvas, null, 88) ? (string) ob_get_contents() : null;
        } finally {
            ob_end_clean();
        }
    }

    private static function encode(string $text): string
    {
        $text = preg_replace('/[[:cntrl:]]+/u', ' ', $text) ?? '';
        return iconv('UTF-8', 'Windows-1252//TRANSLIT', $text) ?: '';
    }

    private static function text(string $text, int $x, int $y, int $size, bool $bold = false, string $color = '0.063 0.173 0.141'): string
    {
        return self::encodedText(self::encode($text), $x, $y, $size, $bold, $color);
    }

    private static function encodedText(string $text, int $x, int $y, int $size, bool $bold, string $color): string
    {
        $escaped = strtr($text, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
        $font = $bold ? 'F2' : 'F1';
        return "BT $color rg /$font $size Tf $x $y Td ($escaped) Tj ET\n";
    }
}
