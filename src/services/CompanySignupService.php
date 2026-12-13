<?php
// Prüft Registrierungsdaten und Bilder vor dem Anlegen des Gründerkontos.
declare(strict_types=1);

require_once __DIR__ . '/../repositories/CompanySignupRepo.php';

final class CompanySignupService
{
    public function __construct(
        private readonly CompanySignupRepo $repo
    ) {}

    /**
     * @param array<string, string> $input
     * @return array{ok: bool, errors: array<string, string>, formError: string, userId: ?int, companyId: ?int}
     */
    public function register(array $input, array $files = []): array
    {
        $errors = [];

        $founderName     = trim($input['founder_name'] ?? '');
        $email           = strtolower(trim($input['email'] ?? ''));
        $password        = (string) ($input['password'] ?? '');
        $passwordConfirm = (string) ($input['password_confirm'] ?? '');
        $phone           = trim($input['telephone'] ?? '');
        $bio             = trim($input['profile_bio'] ?? '');

        $companyName     = trim($input['company_name'] ?? '');
        $tagline         = trim($input['tagline'] ?? '');
        $description     = trim($input['description'] ?? '');
        $category        = trim($input['category'] ?? '');
        $address         = trim($input['address'] ?? '');
        $taxNumber       = trim($input['tax_number'] ?? '');
        $valuationRaw    = trim($input['company_valuation'] ?? '');
        $fundingGoalRaw  = trim($input['funding_goal'] ?? '');
        $minInvestRaw    = trim($input['minimum_investment'] ?? '');
        $returnPctRaw    = trim($input['profit_return_pct'] ?? '');
        $iban            = strtoupper(preg_replace('/\s+/', '', trim($input['iban'] ?? '')) ?? '');
        $accountHolder   = trim($input['account_holder'] ?? '');

        if ($founderName === '') {
            $errors['founder_name'] = 'Bitte gib deinen Namen an.';
        } elseif (mb_strlen($founderName, 'UTF-8') > 150) {
            $errors['founder_name'] = 'Maximal 150 Zeichen erlaubt.';
        }

        if ($email === '') {
            $errors['email'] = 'Bitte gib deine E-Mail-Adresse ein.';
        } elseif (mb_strlen($email, 'UTF-8') > 190) {
            $errors['email'] = 'Die E-Mail-Adresse darf höchstens 190 Zeichen lang sein.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Bitte gib eine gültige E-Mail-Adresse ein, zum Beispiel name@beispiel.de.';
        }

        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Das Passwort muss mindestens 8 Zeichen lang sein.';
        } elseif (strlen($password) > 72) {
            $errors['password'] = 'Das Passwort ist zu lang. Bitte verwende ein kürzeres Passwort.';
        }

        if ($passwordConfirm === '') {
            $errors['password_confirm'] = 'Bitte wiederhole dein Passwort.';
        } elseif ($password !== $passwordConfirm) {
            $errors['password_confirm'] = 'Die Passwörter stimmen nicht überein.';
        }

        if ($companyName === '') {
            $errors['company_name'] = 'Bitte gib den Unternehmensnamen an.';
        } elseif (mb_strlen($companyName, 'UTF-8') > 150) {
            $errors['company_name'] = 'Maximal 150 Zeichen erlaubt.';
        }

        if ($tagline === '') {
            $errors['tagline'] = 'Bitte gib eine kurze Kernaussage (Tagline) an.';
        } elseif (mb_strlen($tagline, 'UTF-8') > 255) {
            $errors['tagline'] = 'Maximal 255 Zeichen erlaubt.';
        }

        if ($description === '') {
            $errors['description'] = 'Bitte beschreibe euer Startup kurz.';
        }

        if ($category === '') {
            $errors['category'] = 'Bitte gib eine Branche an.';
        } elseif (mb_strlen($category, 'UTF-8') > 100) {
            $errors['category'] = 'Maximal 100 Zeichen erlaubt.';
        }

        $requiredCompanyFields = [
            'tax_number' => [$taxNumber, 'Bitte gib die Steuernummer ein.'],
            'company_valuation' => [$valuationRaw, 'Bitte gib die Unternehmensbewertung ein.'],
            'funding_goal' => [$fundingGoalRaw, 'Bitte gib das Finanzierungsziel ein.'],
            'profit_return_pct' => [$returnPctRaw, 'Bitte gib die erwartete Rendite ein.'],
            'iban' => [$iban, 'Bitte gib die IBAN ein.'],
            'account_holder' => [$accountHolder, 'Bitte gib den Kontoinhaber ein.'],
        ];
        foreach ($requiredCompanyFields as $field => [$value, $message]) {
            if ($value === '') {
                $errors[$field] = $message;
            }
        }

        if (mb_strlen($phone) > 50) {
            $errors['telephone'] = 'Maximal 50 Zeichen erlaubt.';
        }
        if (mb_strlen($address) > 255) {
            $errors['address'] = 'Maximal 255 Zeichen erlaubt.';
        }
        if (mb_strlen($bio) > 1500) {
            $errors['profile_bio'] = 'Maximal 1500 Zeichen erlaubt.';
        }
        if (mb_strlen($description) > 3000) {
            $errors['description'] = 'Maximal 3000 Zeichen erlaubt.';
        }
        if (mb_strlen($taxNumber) > 100) {
            $errors['tax_number'] = 'Maximal 100 Zeichen erlaubt.';
        }
        if (mb_strlen($accountHolder) > 150) {
            $errors['account_holder'] = 'Maximal 150 Zeichen erlaubt.';
        }

        if ($iban !== '' && !preg_match('/^[A-Z]{2}[0-9]{2}[A-Z0-9]{11,30}$/D', $iban)) {
            $errors['iban'] = 'Bitte gib die IBAN mit Ländercode und Prüfziffern ein.';
        }

        $valuation = $this->parseDecimal($valuationRaw, 'company_valuation', $errors);
        $fundingGoal = $this->parseDecimal($fundingGoalRaw, 'funding_goal', $errors);
        $minInvestment = $this->parseDecimal($minInvestRaw, 'minimum_investment', $errors);
        $profitReturnPct = $this->parseDecimal($returnPctRaw, 'profit_return_pct', $errors);

        $images = [];
        foreach (['cover', 'logo'] as $kind) {
            $file = $files[$kind] ?? null;
            if ($file === null || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
                $errors[$kind] = $kind === 'cover'
                    ? 'Bitte lade ein Titelfoto hoch.'
                    : 'Bitte lade ein Startup-Logo hoch.';
                continue;
            }

            try {
                $images[$kind] = $this->readImage($file);
            } catch (RuntimeException $error) {
                $errors[$kind] = $error->getMessage();
            }
        }

        if ($errors !== []) {
            return [
                'ok'        => false,
                'errors'    => $errors,
                'formError' => 'Bitte prüfe die markierten Felder.',
                'userId'    => null,
                'companyId' => null,
            ];
        }

        try {
            if ($this->repo->emailExists($email)) {
                return [
                    'ok'        => false,
                    'errors'    => ['email' => 'Diese E-Mail-Adresse ist bereits registriert.'],
                    'formError' => 'Bitte prüfe die markierten Felder.',
                    'userId'    => null,
                    'companyId' => null,
                ];
            }

            $created = $this->repo->createFounderAndCompany(
                [
                    'name'          => $founderName,
                    'email'         => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'role'          => 'founder',
                    'address'       => $address !== '' ? mb_substr($address, 0, 255, 'UTF-8') : null,
                    'telephone'     => $phone !== '' ? mb_substr($phone, 0, 50, 'UTF-8') : null,
                    'profile_bio'   => $bio !== '' ? $bio : null,
                ],
                [
                    'name'               => $companyName,
                    'tagline'            => $tagline,
                    'description'        => $description,
                    'category'           => $category,
                    'address'            => $address !== '' ? mb_substr($address, 0, 255, 'UTF-8') : null,
                    'telephone'          => $phone !== '' ? mb_substr($phone, 0, 50, 'UTF-8') : null,
                    'tax_number'         => $taxNumber !== '' ? mb_substr($taxNumber, 0, 100, 'UTF-8') : null,
                    'company_valuation'  => $valuation,
                    'funding_goal'       => $fundingGoal,
                    'minimum_investment' => $minInvestment,
                    'profit_return_pct'  => $profitReturnPct,
                    'iban'               => $iban !== '' ? mb_substr($iban, 0, 50, 'UTF-8') : null,
                    'account_holder'     => $accountHolder !== '' ? mb_substr($accountHolder, 0, 150, 'UTF-8') : ($founderName !== '' ? $founderName : null),
                    'status'             => 'pending',
                ],
                $images
            );

            return [
                'ok'        => true,
                'errors'    => [],
                'formError' => '',
                'userId'    => $created['user_id'],
                'companyId' => $created['company_id'],
            ];
        } catch (Throwable) {
            return [
                'ok'        => false,
                'errors'    => [],
                'formError' => 'Die Registrierung konnte nicht abgeschlossen werden. Bitte versuche es später erneut.',
                'userId'    => null,
                'companyId' => null,
            ];
        }
    }

    /** @return array{mime: string, data: string} */
    // Liest und prüft das hochgeladene Bild.
    private function readImage(mixed $file): array
    {
        if (!is_array($file) || ($file['error'] ?? null) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Das Bild konnte nicht hochgeladen werden.');
        }

        $tmp = $file['tmp_name'] ?? null;
        if (!is_string($tmp) || !is_uploaded_file($tmp)) {
            throw new RuntimeException('Der Bild-Upload ist ungültig.');
        }

        $size = filesize($tmp);
        if ($size === false || $size < 1 || $size > 700_000) {
            throw new RuntimeException('Das Bild darf höchstens 700 KB groß sein.');
        }

        $info = @getimagesize($tmp);
        if ($info === false || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
            throw new RuntimeException('Bitte wähle ein gültiges JPG- oder PNG-Bild.');
        }
        if ($info[0] > 2500 || $info[1] > 2500) {
            throw new RuntimeException('Das Bild darf auf jeder Seite höchstens 2.500 Pixel haben.');
        }
        if (!function_exists('imagecreatefromstring')) {
            throw new RuntimeException('Der Server kann Bilder gerade nicht verarbeiten.');
        }

        $original = file_get_contents($tmp);
        $image = $original === false ? false : @imagecreatefromstring($original);
        if ($image === false) {
            throw new RuntimeException('Das Bild ist beschädigt oder kann nicht gelesen werden.');
        }

        // Nur neu kodierte Bilddaten speichern, keine hochgeladenen Originaldateien.
        $isPng = $info[2] === IMAGETYPE_PNG;
        ob_start();
        try {
            if ($isPng) {
                imagesavealpha($image, true);
            }
            $encoded = $isPng ? @imagepng($image) : @imagejpeg($image, null, 85);
            $data = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        if (!$encoded || !is_string($data) || $data === '' || strlen($data) > 700_000) {
            throw new RuntimeException('Das verarbeitete Bild ist größer als 700 KB. Bitte lade ein kleineres JPG oder PNG hoch.');
        }

        return ['mime' => $isPng ? 'image/png' : 'image/jpeg', 'data' => $data];
    }

    /**
     * @param array<string, string> $errors
     */
    // Wandelt eine Betragseingabe in ein einheitliches Zahlenformat um.
    private function parseDecimal(string $raw, string $field, array &$errors): ?string
    {
        if ($raw === '') {
            return null;
        }

        $normalized = str_replace([' ', ','], ['', '.'], $raw);
        if (!preg_match('/^[0-9]+(?:[.][0-9]{1,2})?$/D', $normalized)) {
            $errors[$field] = 'Bitte gib eine Zahl mit höchstens zwei Nachkommastellen ein, zum Beispiel 1000,50.';
            return null;
        }

        $value = number_format((float) $normalized, 2, '.', '');
        $limit = $field === 'profit_return_pct' ? 999.99 : 9999999999999.99;
        if (!is_finite((float) $normalized) || (float) $value > $limit) {
            $errors[$field] = 'Dieser Wert ist zu groß.';
            return null;
        }

        return $value;
    }
}
