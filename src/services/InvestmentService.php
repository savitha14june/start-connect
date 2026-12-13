<?php
// Verarbeitet Investitionsanfragen und Statusänderungen.
declare(strict_types=1);

require_once __DIR__ . '/../repositories/InvestmentRepo.php';

final class InvestmentService
{
    public function __construct(
        private readonly InvestmentRepo $repo
    ) {}

    /**
     * @param array<string, string> $input
     * @param array<string, mixed> $company
     * @return array{ok: bool, errors: array<string, string>, formError: string, investmentId: ?int}
     */
    // Prüft den Antrag und bereitet die Daten für die Zahlung vor.
    public function submitInvestment(
        array $input,
        array $company,
        ?int $investorUserId = null
    ): array {
        $errors = [];

        $companyId = (int) ($company['id'] ?? 0);
        $name = trim($input['investor_name'] ?? '');
        $email = strtolower(trim($input['investor_email'] ?? ''));
        $phone = trim($input['investor_phone'] ?? '');
        $address = trim($input['investor_address'] ?? '');
        $amountRaw = trim($input['investment_amount'] ?? '');
        $notes = trim($input['notes'] ?? '');

        if ($companyId <= 0) {
            return [
                'ok'           => false,
                'errors'       => [],
                'formError'    => 'Ungültiges Unternehmen ausgewählt.',
                'investmentId' => null,
            ];
        }

        if ($name === '') {
            $errors['investor_name'] = 'Bitte gib deinen vollständigen Namen an.';
        } elseif (mb_strlen($name, 'UTF-8') > 150) {
            $errors['investor_name'] = 'Maximal 150 Zeichen erlaubt.';
        }

        if ($email === '') {
            $errors['investor_email'] = 'In deinem Konto fehlt eine E-Mail-Adresse. Bitte ergänze sie im Profil.';
        } elseif (mb_strlen($email, 'UTF-8') > 190) {
            $errors['investor_email'] = 'Die E-Mail-Adresse darf höchstens 190 Zeichen lang sein.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['investor_email'] = 'Die E-Mail-Adresse in deinem Konto ist ungültig. Bitte korrigiere sie im Profil.';
        }

        if ($phone !== '' && mb_strlen($phone, 'UTF-8') > 50) {
            $errors['investor_phone'] = 'Maximal 50 Zeichen erlaubt.';
        }

        if ($address !== '' && mb_strlen($address, 'UTF-8') > 255) {
            $errors['investor_address'] = 'Maximal 255 Zeichen erlaubt.';
        }

        $normalizedAmount = str_replace([' ', ','], ['', '.'], $amountRaw);
        $amountFloat = preg_match('/^[0-9]+(?:[.][0-9]{1,2})?$/D', $normalizedAmount) ? (float) $normalizedAmount : 0.0;
        $minInvest = isset($company['minimum_investment']) && $company['minimum_investment'] !== null && $company['minimum_investment'] !== ''
            ? (float) $company['minimum_investment']
            : 0.0;

        if ($amountFloat <= 0) {
            $errors['investment_amount'] = 'Bitte gib einen Betrag größer als 0 € mit höchstens zwei Nachkommastellen ein.';
        } elseif ($amountFloat > 999999999.99) {
            $errors['investment_amount'] = 'Der Betrag ist zu hoch.';
        } elseif ($minInvest > 0 && $amountFloat < $minInvest) {
            $errors['investment_amount'] = 'Der Betrag liegt unter dem Mindestinvestment von '
                . number_format($minInvest, 2, ',', '.') . ' €.';
        }

        if ($notes !== '' && mb_strlen($notes, 'UTF-8') > 2000) {
            $errors['notes'] = 'Maximal 2000 Zeichen erlaubt.';
        }

        if ($errors !== []) {
            return [
                'ok'           => false,
                'errors'       => $errors,
                'formError'    => 'Bitte prüfe die markierten Felder.',
                'investmentId' => null,
            ];
        }

        try {
            $investmentId = $this->repo->create([
                'company_id'        => $companyId,
                'investor_user_id'  => $investorUserId,
                'investor_name'     => $name,
                'investor_email'    => $email,
                'investor_phone'    => $phone !== '' ? $phone : null,
                'investor_address'  => $address !== '' ? $address : null,
                'investment_amount' => number_format($amountFloat, 2, '.', ''),
                'notes'             => $notes !== '' ? $notes : null,
                'status'            => 'pending',
                'payment_company'   => (string) $company['name'],
                'payment_company_address' => $company['address'] ?? null,
                'payment_iban'      => strtoupper(preg_replace('/\s+/', '', (string) ($company['iban'] ?? ''))),
                'payment_account_holder' => trim((string) ($company['account_holder'] ?? '')),
            ]);

            return [
                'ok'           => true,
                'errors'       => [],
                'formError'    => '',
                'investmentId' => $investmentId,
            ];
        } catch (Throwable) {
            return [
                'ok'           => false,
                'errors'       => [],
                'formError'    => 'Deine Investitionsanfrage konnte nicht gespeichert werden. Bitte versuche es später erneut.',
                'investmentId' => null,
            ];
        }
    }

/**
 * Ruft alle Investitionsanfragen ab.
 * Optional mit Filter nach Firmenname und Investorenname.
 */
public function getAllInvestments(
    string $companySearch = '',
    string $investorSearch = ''
): array {

    return $this->repo->findAll(
        $companySearch,
        $investorSearch
    );
}


// Verarbeitet einen neuen Bearbeitungsstatus.
public function updateInvestmentStatus(
    int $investmentId,
    string $newStatus
): array {
    if ($investmentId <= 0) {
        return [
            'ok' => false,
            'message' => 'Ungültige Investitions-ID.',
        ];
    }

    $allowedStatuses = ['pending', 'approved', 'rejected'];

    if (!in_array($newStatus, $allowedStatuses, true)) {
        return [
            'ok' => false,
            'message' => 'Ungültiger Investitionsstatus.',
        ];
    }

    try {
        $updated = $this->repo->updateStatusAndRaisedAmount(
            $investmentId,
            $newStatus
        );

        return [
            'ok' => true,
            'changed' => $updated,
            'message' => $updated
                ? 'Investitionsstatus wurde erfolgreich aktualisiert.'
                : 'Der Investitionsstatus ist bereits aktuell.',
        ];

    } catch (Throwable $e) {
        return [
            'ok' => false,
            'message' => 'Der Investitionsstatus konnte nicht aktualisiert werden.',
        ];
    }
}
}
