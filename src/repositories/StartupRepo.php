<?php
// Datenbankabfragen für Startup-Profile und das Verzeichnis.
declare(strict_types=1);

require_once __DIR__ . '/../logger.php';

use App\Logger;

final class StartupRepo
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly Logger $logger
    ) {}

    /**
     * @return string[]
     */
    public function getApprovedCategories(): array
    {
        try {
            $stmt = $this->pdo->query(
                "SELECT DISTINCT category
                 FROM companies
                 WHERE category <> '' AND status = 'approved'
                 ORDER BY category ASC"
            );

            $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
            return is_array($categories) ? array_values(array_filter($categories, 'is_string')) : [];
        } catch (Throwable $e) {
            $this->logger->error('Failed to load company categories', [
                'exception' => $e->getMessage(),
            ]);
            return [];
        }
    }

    /**
 * @return float[]
 */
public function getApprovedFundingGoals(): array
{
    try {
        $stmt = $this->pdo->query(
            "SELECT DISTINCT funding_goal
             FROM companies
             WHERE status = 'approved'
               AND funding_goal IS NOT NULL
               AND funding_goal > 0
             ORDER BY funding_goal ASC"
        );

        $fundingGoals = $stmt->fetchAll(PDO::FETCH_COLUMN);

        return is_array($fundingGoals)
            ? array_map('floatval', $fundingGoals)
            : [];

    } catch (Throwable $e) {
        $this->logger->error('Failed to load funding goals', [
            'exception' => $e->getMessage(),
        ]);

        return [];
    }
}

    /**
     * @return array<int, array<string, mixed>>
     */
public function findApprovedCompanies(
    ?string $category = null,
    ?float $minFunding = null,
    ?float $maxFunding = null
): array {
    try {
        $sql = 'SELECT
                    c.id,
                    c.name,
                    c.tagline,
                    c.description,
                    c.cover_path,
                    c.logo_path,
                    c.short_pitch,
                    EXISTS (SELECT 1 FROM company_images ci WHERE ci.company_id = c.id AND ci.kind = :cover_kind) AS has_cover,
                    EXISTS (SELECT 1 FROM company_images ci WHERE ci.company_id = c.id AND ci.kind = :logo_kind) AS has_logo,
                    c.category,
                    c.address,
                    c.funding_goal,
                    GREATEST(
                        COALESCE(c.raised_amount, 0),
                        COALESCE((SELECT SUM(i.investment_amount)
                                  FROM investments i
                                  WHERE i.company_id = c.id
                                    AND i.status = :approved_investment), 0)
                    ) AS raised_amount,
                    c.profit_return_pct,
                    u.name AS founder_name,
                    u.profile_bio AS founder_bio
                FROM companies c
                LEFT JOIN users u ON u.id = c.owner_user_id
                WHERE c.status = :status';

        $params = [
            'status' => 'approved',
            'approved_investment' => 'approved',
            'cover_kind' => 'cover',
            'logo_kind' => 'logo',
        ];

        // Filter by category
        if ($category !== null && $category !== '') {
            $sql .= ' AND c.category = :category';
            $params['category'] = $category;
        }

        // Filter by minimum funding
        if ($minFunding !== null) {
            $sql .= ' AND c.funding_goal >= :minFunding';
            $params['minFunding'] = $minFunding;
        }

        // Filter by maximum funding
        if ($maxFunding !== null) {
            $sql .= ' AND c.funding_goal < :maxFunding';
            $params['maxFunding'] = $maxFunding;
        }

        $sql .= ' ORDER BY c.name ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->logger->info('Loaded approved companies', [
            'category' => $category ?? 'all',
            'min_funding' => $minFunding,
            'max_funding' => $maxFunding,
            'count' => count($rows),
        ]);

        return $rows;

    } catch (Throwable $e) {
        $this->logger->error('Failed to fetch approved companies', [
            'category' => $category ?? 'all',
            'min_funding' => $minFunding,
            'max_funding' => $maxFunding,
            'exception' => $e->getMessage(),
        ]);

        return [];
    }
}

    /**
     * @return array<string, mixed>|null
     */
    public function findApprovedCompanyById(int $id): ?array
    {
        try {
            $sql = 'SELECT
                        c.id,
                        c.name,
                        c.tagline,
                        c.description,
                        c.category,
                        c.address,
                        c.telephone,
                        c.company_valuation,
                        c.funding_goal,
                        GREATEST(
                            COALESCE(c.raised_amount, 0),
                            COALESCE((SELECT SUM(i.investment_amount)
                                      FROM investments i
                                      WHERE i.company_id = c.id
                                        AND i.status = :approved_investment), 0)
                        ) AS raised_amount,
                        c.minimum_investment,
                        c.profit_return_pct,
                        c.iban,
                        c.account_holder,
                        c.created_at,
                        u.name AS founder_name,
                        u.email AS founder_email,
                        u.profile_bio AS founder_bio
                    FROM companies c
                    LEFT JOIN users u ON u.id = c.owner_user_id
                    WHERE c.id = :id AND c.status = :status
                    LIMIT 1';

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'id'     => $id,
                'status' => 'approved',
                'approved_investment' => 'approved',
            ]);

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            $this->logger->info('Loaded company details', [
                'company_id' => $id,
                'found'      => $row !== false,
            ]);

            return $row !== false ? $row : null;
        } catch (Throwable $e) {
            $this->logger->error('Failed to load company details', [
                'company_id' => $id,
                'exception'  => $e->getMessage(),
            ]);
            return null;
        }
    }
}
