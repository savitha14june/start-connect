<?php
declare(strict_types=1);

// Admin-Zugriff überprüfen
require_once __DIR__ . '/../includes/admin-auth.php';

// Repository und Service laden
require_once __DIR__ . '/../src/repositories/AdminRepo.php';
require_once __DIR__ . '/../src/services/AdminService.php';

// Nur POST-Anfragen erlauben
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Ungültige Anfrage.');
}

// Daten aus dem Formular lesen
$companyId = (int) ($_POST['company_id'] ?? 0);
$status = trim($_POST['status'] ?? '');

// Datenbankverbindung laden
$pdo = require __DIR__ . '/../config/db.php';

// Repository und Service erstellen
$adminRepo = new AdminRepo($pdo);
$adminService = new AdminService($adminRepo);

// Status ändern
$success = $adminService->changeCompanyStatus($companyId, $status);

// Zur Admin-Seite zurückleiten
if ($success) {
    header('Location: ../public/admin.php?status=success#companies');
} else {
    header('Location: ../public/admin.php?status=error#companies');
}

exit;