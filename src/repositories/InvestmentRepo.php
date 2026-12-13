<?php
// Datenbankzugriffe für Investitionsanfragen und ihren Status.

declare(strict_types=1);

require_once __DIR__ . '/../logger.php';

use App\Logger;

final class InvestmentRepo
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly Logger $logger
    ) {}


    /**
     * Speichert eine neue Investitionsanfrage.
     *
     * @param array{
     *   company_id: int,
     *   investor_user_id: ?int,
     *   investor_name: string,
     *   investor_email: string,
     *   investor_phone: ?string,
     *   investor_address: ?string,
     *   investment_amount: string,
     *   notes: ?string,
     *   status: string,
     *   payment_company: ?string,
     *   payment_company_address: ?string,
     *   payment_iban: ?string,
     *   payment_account_holder: ?string
     * } $data
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO investments (
                    company_id,
                    investor_user_id,
                    investor_name,
                    investor_email,
                    investor_phone,
                    investor_address,
                    investment_amount,
                    notes,
                    status,
                    payment_company,
                    payment_company_address,
                    payment_iban,
                    payment_account_holder
                ) VALUES (
                    :company_id,
                    :investor_user_id,
                    :investor_name,
                    :investor_email,
                    :investor_phone,
                    :investor_address,
                    :investment_amount,
                    :notes,
                    :status,
                    :payment_company,
                    :payment_company_address,
                    :payment_iban,
                    :payment_account_holder
                )';

        try {
            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                'company_id'        => $data['company_id'],
                'investor_user_id'  => $data['investor_user_id'],
                'investor_name'     => $data['investor_name'],
                'investor_email'    => $data['investor_email'],
                'investor_phone'    => $data['investor_phone'],
                'investor_address'  => $data['investor_address'],
                'investment_amount' => $data['investment_amount'],
                'notes'             => $data['notes'],
                'status'            => $data['status'],
                'payment_company' => $data['payment_company'] ?? null,
                'payment_company_address' => $data['payment_company_address'] ?? null,
                'payment_iban' => $data['payment_iban'] ?? null,
                'payment_account_holder' => $data['payment_account_holder'] ?? null,
            ]);

            $id = (int) $this->pdo->lastInsertId();

            $this->logger->info('Saved investment interest', [
                'investment_id'     => $id,
                'company_id'        => $data['company_id'],
                'investor_email'    => $data['investor_email'],
                'investment_amount' => $data['investment_amount'],
            ]);

            return $id;

        } catch (Throwable $e) {

            $this->logger->error('Failed to save investment interest', [
                'company_id'     => $data['company_id'],
                'investor_email' => $data['investor_email'],
                'exception'      => $e->getMessage(),
            ]);

            throw $e;
        }
    }



 /**
 * Ruft alle Investitionsanfragen ab.
 * Optional mit Filter nach Firmenname und Investorenname.
 *
 * @return array<int, array<string, mixed>>
 */
public function findAll(
    string $companySearch = '',
    string $investorSearch = ''
): array {

    $sql = 'SELECT
                i.id,
                i.company_id,
                i.investor_name,
                i.investor_email,
                i.investment_amount,
                i.status,
                i.created_at,
                c.name AS company_name
            FROM investments i
            INNER JOIN companies c ON c.id = i.company_id
            WHERE 1 = 1';

    $params = [];

    // Nach Firmenname suchen
    if ($companySearch !== '') {
        $sql .= ' AND c.name LIKE :company_name';

        $params['company_name'] = '%' . $companySearch . '%';
    }

    // Nach Investorenname suchen
    if ($investorSearch !== '') {
        $sql .= ' AND i.investor_name LIKE :investor_name';

        $params['investor_name'] = '%' . $investorSearch . '%';
    }

    $sql .= ' ORDER BY i.created_at DESC';

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    /**
     * Aktualisiert den Investitionsstatus und den Gesamtbetrag
     * des jeweiligen Unternehmens.
     *
     * @return bool True wenn geändert, false wenn bereits aktuell.
     */
public function updateStatusAndRaisedAmount(
    int $investmentId,
    string $newStatus
): bool {

    $allowedStatuses = ['pending', 'approved', 'rejected'];

    if (!in_array($newStatus, $allowedStatuses, true)) {
        throw new InvalidArgumentException(
            'Ungültiger Investitionsstatus.'
        );
    }

    try {

        $this->pdo->beginTransaction();

        // 1. Investition abrufen und sperren
        $stmt = $this->pdo->prepare(
            'SELECT id, company_id, status
             FROM investments
             WHERE id = :id
             FOR UPDATE'
        );

        $stmt->execute([
            'id' => $investmentId
        ]);

        $investment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$investment) {
            throw new RuntimeException(
                'Investition wurde nicht gefunden.'
            );
        }

        $companyId = (int) $investment['company_id'];
        $oldStatus = $investment['status'];


        // 2. Unternehmen sperren
        $stmt = $this->pdo->prepare(
            'SELECT id
             FROM companies
             WHERE id = :id
             FOR UPDATE'
        );

        $stmt->execute([
            'id' => $companyId
        ]);

        if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            throw new RuntimeException(
                'Unternehmen wurde nicht gefunden.'
            );
        }


        // 3. Investitionsstatus aktualisieren
        if ($oldStatus !== $newStatus) {

            $stmt = $this->pdo->prepare(
                'UPDATE investments
                 SET status = :status
                 WHERE id = :id'
            );

            $stmt->execute([
                'status' => $newStatus,
                'id' => $investmentId
            ]);
        }


        // 4. Alle genehmigten Investitionen neu berechnen
        $stmt = $this->pdo->prepare(
            "SELECT COALESCE(SUM(investment_amount), 0)
             FROM investments
             WHERE company_id = :company_id
             AND status = 'approved'"
        );

        $stmt->execute([
            'company_id' => $companyId
        ]);

        $totalApproved = $stmt->fetchColumn();


        // 5. Gesamtinvestitionsbetrag des Unternehmens aktualisieren
        $stmt = $this->pdo->prepare(
            'UPDATE companies
             SET raised_amount = :total
             WHERE id = :id'
        );

        $stmt->execute([
            'total' => $totalApproved,
            'id' => $companyId
        ]);


        // 6. Transaktion abschließen
        $this->pdo->commit();


        $this->logger->info(
            'Investment status and company total updated',
            [
                'investment_id' => $investmentId,
                'company_id' => $companyId,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'new_raised_amount' => $totalApproved
            ]
        );

        return $oldStatus !== $newStatus;


    } catch (Throwable $e) {

        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        $this->logger->error(
            'Failed to update investment status',
            [
                'investment_id' => $investmentId,
                'new_status' => $newStatus,
                'exception' => $e->getMessage()
            ]
        );

        throw $e;
    }
}
}