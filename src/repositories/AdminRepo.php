<?php
// Datenbankabfragen für die Verwaltung von Profilen und Kontaktanfragen.
declare(strict_types=1);

class AdminRepo
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Alle Unternehmen für die Admin-Verwaltung laden.
     */
    public function findAllCompanies(?string $status = null): array
    {
        $sql = "
            SELECT
                c.id,
                c.name,
                c.category,
                c.status,
                c.created_at,
                u.name AS founder_name
            FROM companies c
            LEFT JOIN users u ON c.owner_user_id = u.id
        ";

        $params = [];

        if ($status === 'pending' || $status === 'approved' || $status==='rejected') {
            $sql .= " WHERE c.status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY c.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateCompanyStatus(int $companyId, string $status): bool 
    {
     $sql = "
         UPDATE companies
         SET status = :status
         WHERE id = :companyId
         ";

     $stmt = $this->pdo->prepare($sql);

     return $stmt->execute([
         'status' => $status,
         'companyId' => $companyId
     ]);
  }

  // Alle Kontakt-Nachrichten abrufen
public function getAllMessages(): array
{
    $stmt = $this->pdo->query("
        SELECT *
        FROM contact_messages
        ORDER BY created_at DESC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Anzahl der offenen Nachrichten
public function countOpenMessages(): int
{
    $stmt = $this->pdo->query("
        SELECT COUNT(*)
        FROM contact_messages
        WHERE status = 'open'
    ");

    return (int) $stmt->fetchColumn();
}
}