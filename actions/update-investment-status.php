<?php
// Änderung des Status einer Investitionsanfrage.

declare(strict_types=1);

require_once __DIR__ . '/../includes/admin-auth.php';

// Datenbankverbindung
$pdo = require __DIR__ . '/../config/db.php';

// Repository und Service
require_once __DIR__ . '/../src/repositories/InvestmentRepo.php';
require_once __DIR__ . '/../src/services/InvestmentService.php';
require_once __DIR__ . '/../src/services/InvestmentPaymentMailer.php';


// Nur POST-Anfragen erlauben
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/admin.php#investments');
    exit;
}


// Eingaben abrufen
$investmentId = filter_var(
    $_POST['investment_id'] ?? null,
    FILTER_VALIDATE_INT
);

$rawStatus = $_POST['status'] ?? '';
$newStatus = is_string($rawStatus) ? trim($rawStatus) : '';


// Eingaben überprüfen
if ($investmentId === false || $investmentId === null || $investmentId <= 0) {

    $_SESSION['admin_investment_notice'] =
        'Ungültige Investitions-ID.';

    header('Location: ../public/admin.php#investments');
    exit;
}


// Logger vorbereiten
$logger = new \App\Logger(
    __DIR__ . '/../logs/app.log'
);


// Repository und Service erstellen
$investmentRepo = new InvestmentRepo($pdo, $logger);

$investmentService = new InvestmentService($investmentRepo);


// Investitionsstatus aktualisieren
$result = $investmentService->updateInvestmentStatus(
    $investmentId,
    $newStatus
);


$notice = $result['message'];
if (($result['changed'] ?? false) && $newStatus === 'approved') {
    $sent = false;
    try {
        $statement = $pdo->prepare(
            'SELECT u.id, u.email FROM investments i JOIN users u ON u.id = i.investor_user_id WHERE i.id = ?'
        );
        $statement->execute([$investmentId]);
        $investor = $statement->fetch(PDO::FETCH_ASSOC);
        if ($investor) {
            $payment = InvestmentPaymentDocument::find($pdo, $investmentId, (int) $investor['id']);
            if ($payment !== null) {
                $sent = InvestmentPaymentMailer::send($investor['email'], $payment, true);
            }
        }
    } catch (Throwable) {
        error_log('StartConnect: Versand der Investitionsbestätigung fehlgeschlagen.');
    }
    $notice .= $sent
        ? ' Die Bestätigungs-E-Mail wurde zum Versand übergeben.'
        : ' Die E-Mail konnte nicht versendet werden. Die PDF ist im Investor-Dashboard verfügbar.';
}

$_SESSION['admin_investment_notice'] = $notice;


// Zur Admin-Seite zurückkehren
header('Location: ../public/admin.php#investments');
exit;