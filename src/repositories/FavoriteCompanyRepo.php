<?php
// Datenbankzugriffe für die Favoriten eines Investors.
declare(strict_types=1);

require_once __DIR__ . '/../logger.php';

use App\Logger;

final class FavoriteCompanyRepo
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly Logger $logger
    ) {}

    public function exists(int $userId, int $companyId): bool
    {
        $sql = 'SELECT 1
                FROM favorite_companies
                WHERE user_id = :user_id AND company_id = :company_id
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'user_id'    => $userId,
            'company_id' => $companyId,
        ]);

        return $stmt->fetchColumn() !== false;
    }

    public function add(int $userId, int $companyId): bool
    {
        try {
            $sql = 'INSERT IGNORE INTO favorite_companies (user_id, company_id)
                    VALUES (:user_id, :company_id)';

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'user_id'    => $userId,
                'company_id' => $companyId,
            ]);

            $added = $stmt->rowCount() > 0;

            $this->logger->info('Added company to investor favorites', [
                'user_id'    => $userId,
                'company_id' => $companyId,
                'inserted'   => $added,
            ]);

            return $added;
        } catch (Throwable $e) {
            $this->logger->error('Failed to add company to favorites', [
                'user_id'    => $userId,
                'company_id' => $companyId,
                'exception'  => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function remove(int $userId, int $companyId): bool
    {
        try {
            $sql = 'DELETE FROM favorite_companies
                    WHERE user_id = :user_id AND company_id = :company_id';

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'user_id'    => $userId,
                'company_id' => $companyId,
            ]);

            $removed = $stmt->rowCount() > 0;

            $this->logger->info('Removed company from investor favorites', [
                'user_id'    => $userId,
                'company_id' => $companyId,
                'deleted'    => $removed,
            ]);

            return $removed;
        } catch (Throwable $e) {
            $this->logger->error('Failed to remove company from favorites', [
                'user_id'    => $userId,
                'company_id' => $companyId,
                'exception'  => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}