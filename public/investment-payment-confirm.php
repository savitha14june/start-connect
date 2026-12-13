<?php
// Meldung eines Zahlungseingangs durch das Gründerkonto.
declare(strict_types=1);

require_once __DIR__ . '/../includes/session.php';

$token = $_POST['token'] ?? null;
$founder = (int) ($_SESSION['user_id'] ?? 0);
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $founder < 1
    || ($_SESSION['user_role'] ?? '') !== 'founder' || !$id || $id < 1
    || !is_string($token) || !isset($_SESSION['payment_token'])
    || !hash_equals($_SESSION['payment_token'], $token)) {
    http_response_code(403);
    exit('Diese Bestätigung ist nicht erlaubt.');
}

$pdo = require __DIR__ . '/../config/db.php';
$update = $pdo->prepare("UPDATE investments i
    JOIN companies c ON c.id = i.company_id
    SET i.payment_received_at = CURRENT_TIMESTAMP
    WHERE i.id = ? AND c.owner_user_id = ? AND i.status = 'pending'
      AND i.payment_iban IS NOT NULL AND i.payment_received_at IS NULL");
$update->execute([$id, $founder]);

$_SESSION['founder_payment_notice'] = $update->rowCount() === 1
    ? 'Der Zahlungseingang wurde gespeichert.'
    : 'Der Zahlungseingang konnte nicht bestätigt werden. Der Antrag ist möglicherweise bereits bearbeitet.';
header('Location: dashboard-founder.php#investoren', true, 303);
