<?php
// Verarbeitung einer Admin-Antwort auf eine Kontaktanfrage.
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin-auth.php';
require_once __DIR__ . '/../src/services/StartConnectMailer.php';

header('Cache-Control: private, no-store');
$pdo = require __DIR__ . '/../config/db.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$query = $pdo->prepare('SELECT id, email, name, subject, message FROM contact_messages WHERE id = ?');
$query->execute([$id ?: 0]);
$contact = $query->fetch(PDO::FETCH_ASSOC);
if (!$contact) {
    http_response_code(404);
    exit('Diese Nachricht wurde nicht gefunden.');
}

$_SESSION['contact_reply_token'] ??= bin2hex(random_bytes(32));
$text = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? null;
    $raw = $_POST['reply'] ?? '';
    $text = is_string($raw) ? trim($raw) : '';
    if (!is_string($token) || !hash_equals($_SESSION['contact_reply_token'], $token)) {
        http_response_code(403);
        $error = 'Das Formular ist abgelaufen. Bitte lade die Seite neu.';
    } elseif ($text === '' || mb_strlen($text) > 4000) {
        $error = 'Bitte schreibe eine Antwort mit höchstens 4.000 Zeichen.';
    } else {
        $sent = false;
        try {
            $sent = StartConnectMailer::send(
                $contact['email'],
                "StartConnect: Antwort auf deine Anfrage #$id",
                'text/plain; charset=UTF-8',
                chunk_split(base64_encode($text)),
                "Content-Transfer-Encoding: base64\r\n"
            );
        } catch (Throwable) {
            error_log('StartConnect: Versand einer Kontaktantwort fehlgeschlagen.');
        }
        if ($sent) {
            unset($_SESSION['contact_reply_token']);
            try {
                $pdo->prepare("UPDATE contact_messages SET status = 'resolved' WHERE id = ?")->execute([$id]);
                $_SESSION['admin_contact_notice'] = 'Die Antwort wurde zum Versand übergeben.';
            } catch (PDOException) {
                $_SESSION['admin_contact_notice'] = 'Die Antwort wurde zum Versand übergeben. Der Nachrichtenstatus konnte nicht gespeichert werden.';
            }
            header('Location: admin.php#messages', true, 303);
            exit;
        }
        $error = 'Die E-Mail konnte nicht versendet werden. Prüfe die GMX-Einstellungen.';
    }
}

$e = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nachricht beantworten · StartConnect</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<main class="container contact-section">
    <p><a href="admin.php#messages">← Zurück zu den Nachrichten</a></p>
    <h1>Nachricht beantworten</h1>
    <p>Empfänger: <?= $e($contact['name']) ?> (<?= $e($contact['email']) ?>)</p>
    <p><strong><?= $e($contact['subject']) ?></strong></p>
    <blockquote><?= nl2br($e($contact['message'])) ?></blockquote>
    <form class="contact-form" method="post" novalidate>
        <input type="hidden" name="token" value="<?= $e($_SESSION['contact_reply_token']) ?>">
        <div class="contact-field contact-wide">
            <label for="reply">Deine Antwort</label>
            <textarea name="reply" id="reply" rows="8" maxlength="4000" required
                <?= $error !== '' ? 'aria-invalid="true" aria-describedby="reply-error"' : '' ?>><?= $e($text) ?></textarea>
            <?php if ($error !== ''): ?>
                <p id="reply-error" class="contact-error" role="alert"><?= $e($error) ?></p>
            <?php endif; ?>
        </div>
        <div class="contact-wide"><button class="button button-dark" type="submit">Antwort per E-Mail senden</button></div>
    </form>
</main>
</body>
</html>
