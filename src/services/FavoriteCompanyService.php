<?php
// Steuert das Speichern und Entfernen von Favoriten.
declare(strict_types=1);

require_once __DIR__ . '/../logger.php';
require_once __DIR__ . '/../repositories/FavoriteCompanyRepo.php';

use App\Logger;

final class FavoriteCompanyService
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly FavoriteCompanyRepo $repo,
        private readonly Logger $logger
    ) {}

    /**
     * @return array{ok: bool, favorited: bool, message: string}
     */
    public function toggleFavorite(int $userId, int $companyId, bool $removeOnly = false): array
    {
        if ($userId <= 0 || $companyId <= 0) {
            return [
                'ok'        => false,
                'favorited' => false,
                'message'   => 'Ungültige Anfrage.',
            ];
        }

        try {
            if ($removeOnly) {
                $this->repo->remove($userId, $companyId);
                return ['ok' => true, 'favorited' => false, 'message' => 'Aus der Merkliste entfernt.'];
            }

            $companyStmt = $this->pdo->prepare(
                "SELECT id FROM companies WHERE id = :id AND status = 'approved' LIMIT 1"
            );
            $companyStmt->execute(['id' => $companyId]);

            if ($companyStmt->fetchColumn() === false) {
                $this->logger->warning('Attempted to favorite unavailable or unapproved company', [
                    'user_id'    => $userId,
                    'company_id' => $companyId,
                ]);

                return [
                    'ok'        => false,
                    'favorited' => false,
                    'message'   => 'Startup nicht gefunden.',
                ];
            }

            if ($this->repo->exists($userId, $companyId)) {
                $this->repo->remove($userId, $companyId);
                return [
                    'ok'        => true,
                    'favorited' => false,
                    'message'   => 'Aus der Merkliste entfernt.',
                ];
            }

            $this->repo->add($userId, $companyId);
            return [
                'ok'        => true,
                'favorited' => true,
                'message'   => 'Zur Merkliste hinzugefügt.',
            ];
        } catch (Throwable $e) {
            $this->logger->error('Favorite toggle failed in service', [
                'user_id'    => $userId,
                'company_id' => $companyId,
                'exception'  => $e->getMessage(),
            ]);

            return [
                'ok'        => false,
                'favorited' => false,
                'message'   => 'Merkliste konnte nicht aktualisiert werden.',
            ];
        }
    }
}