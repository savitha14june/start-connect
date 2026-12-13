<?php
// Funktionen für die Verwaltung von Startups und Nachrichten.
declare(strict_types=1);

require_once __DIR__ . '/../repositories/AdminRepo.php';

class AdminService
{
    private AdminRepo $adminRepo;

    public function __construct(AdminRepo $adminRepo)
    {
        $this->adminRepo = $adminRepo;
    }

    /**
     * Alle Unternehmen für die Admin-Verwaltung laden.
     */
    public function getAllCompanies(?string $status = null): array
    {
        return $this->adminRepo->findAllCompanies($status);
    }

    /**
     * Status eines Unternehmens ändern.
     */
    public function changeCompanyStatus(int $companyId, string $status): bool
    {
        $allowedStatuses = ['pending', 'approved', 'rejected'];

        if ($companyId <= 0) {
            return false;
        }

        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        return $this->adminRepo->updateCompanyStatus($companyId, $status);
    }

    // Alle Kontakt-Nachrichten abrufen
public function getAllMessages(): array
{
    return $this->adminRepo->getAllMessages();
}

// Anzahl der offenen Nachrichten
public function getOpenMessagesCount(): int
{
    return $this->adminRepo->countOpenMessages();
}
}