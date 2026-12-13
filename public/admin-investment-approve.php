<?php
// Admin-Freigabe einer Investition und Verarbeitung der Bestätigung.
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin-auth.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$token = $_POST['token'] ?? null;
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$id || $id < 1
    || !is_string($token) || !isset($_SESSION['approve_payment_token'])
    || !hash_equals($_SESSION['approve_payment_token'], $token)) {
    http_response_code(403);
    exit('Diese Freigabe ist nicht erlaubt.');
}

$pdo = require __DIR__ . '/../config/db.php';
try {
    $pdo->beginTransaction();

    // Die Startup-Zeile zuerst sperren, damit parallele Freigaben denselben Stand nicht doppelt erhöhen.
    $company = $pdo->prepare(
        'SELECT c.id FROM companies c WHERE c.id = (
            SELECT i.company_id FROM investments i WHERE i.id = ?
        ) FOR UPDATE'
    );
    $company->execute([$id]);
    $companyId = $company->fetchColumn();

    $investment = $pdo->prepare(
        "SELECT investment_amount FROM investments
         WHERE id = ? AND company_id = ? AND status = 'pending'
           AND payment_iban IS NOT NULL AND payment_received_at IS NOT NULL
         FOR UPDATE"
    );
    $investment->execute([$id, $companyId ?: 0]);
    $amount = $investment->fetchColumn();

    if ($amount === false) {
        $pdo->rollBack();
        $_SESSION['admin_payment_notice'] = 'Der Antrag wartet aktuell nicht auf Freigabe.';
    } else {
        $funding = $pdo->prepare(
            "UPDATE companies
             SET raised_amount = GREATEST(COALESCE(raised_amount, 0), (
                 SELECT COALESCE(SUM(investment_amount), 0) FROM investments
                 WHERE company_id = ? AND status = 'approved'
             )) + ?
             WHERE id = ?"
        );
        $funding->execute([$companyId, $amount, $companyId]);

        $approve = $pdo->prepare("UPDATE investments SET status = 'approved' WHERE id = ?");
        $approve->execute([$id]);

        $pdo->commit();
        $_SESSION['admin_payment_notice'] = 'Investment SC-' . $id . ' wurde freigegeben.';
    }
} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('StartConnect Admin-Freigabe: ' . $error->getMessage());
    $_SESSION['admin_payment_notice'] = 'Die Freigabe konnte nicht gespeichert werden.';
}

header('Location: admin.php#investments', true, 303);
