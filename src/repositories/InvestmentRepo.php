<?php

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
     *   status: string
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
                    status
                ) VALUES (
                    :company_id,
                    :investor_user_id,
                    :investor_name,
                    :investor_email,
                    :investor_phone,
                    :investor_address,
                    :investment_amount,
                    :notes,
                    :status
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
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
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
                ORDER BY i.created_at DESC';

        $stmt = $this->pdo->query($sql);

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

            // Investition sperren
            $stmt = $this->pdo->prepare(
                'SELECT id, company_id, investment_amount, status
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


            $oldStatus = $investment['status'];

            $amount = (float) $investment['investment_amount'];

            $companyId = (int) $investment['company_id'];


            // Wenn Status bereits aktuell ist, nichts ändern
            if ($oldStatus === $newStatus) {

                $this->pdo->commit();

                return false;
            }


            // Unternehmen sperren
            $stmt = $this->pdo->prepare(
                'SELECT id, raised_amount
                 FROM companies
                 WHERE id = :id
                 FOR UPDATE'
            );

            $stmt->execute([
                'id' => $companyId
            ]);

            $company = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$company) {
                throw new RuntimeException(
                    'Unternehmen wurde nicht gefunden.'
                );
            }


            // Pending/Rejected -> Approved
            if (
                $oldStatus !== 'approved'
                && $newStatus === 'approved'
            ) {

                $stmt = $this->pdo->prepare(
                    'UPDATE companies
                     SET raised_amount = COALESCE(raised_amount, 0) + :amount
                     WHERE id = :id'
                );

                $stmt->execute([
                    'amount' => $amount,
                    'id'     => $companyId,
                ]);
            }


            // Approved -> Pending/Rejected
            elseif (
                $oldStatus === 'approved'
                && $newStatus !== 'approved'
            ) {

                $stmt = $this->pdo->prepare(
                    'UPDATE companies
                     SET raised_amount = COALESCE(raised_amount, 0) - :amount
                     WHERE id = :id
                     AND COALESCE(raised_amount, 0) >= :check_amount'
                );

                $stmt->execute([
                    'amount'       => $amount,
                    'id'           => $companyId,
                    'check_amount' => $amount,
                ]);

                if ($stmt->rowCount() !== 1) {
                    throw new RuntimeException(
                        'Der Gesamtinvestitionsbetrag konnte nicht korrekt reduziert werden.'
                    );
                }
            }


            // Investitionsstatus aktualisieren
            $stmt = $this->pdo->prepare(
                'UPDATE investments
                 SET status = :status
                 WHERE id = :id'
            );

            $stmt->execute([
                'status' => $newStatus,
                'id'     => $investmentId,
            ]);


            // Transaktion abschließen
            $this->pdo->commit();


            $this->logger->info(
                'Investment status updated',
                [
                    'investment_id' => $investmentId,
                    'company_id'    => $companyId,
                    'old_status'    => $oldStatus,
                    'new_status'    => $newStatus,
                    'amount'        => $amount,
                ]
            );

            return true;

        } catch (Throwable $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            $this->logger->error(
                'Failed to update investment status',
                [
                    'investment_id' => $investmentId,
                    'new_status'    => $newStatus,
                    'exception'     => $e->getMessage(),
                ]
            );

            throw $e;
        }
    }
}