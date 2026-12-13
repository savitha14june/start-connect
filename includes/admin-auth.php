<?php
// Berechtigungsprüfung für den Zugriff auf den Admin-Bereich.

declare(strict_types=1);

require_once __DIR__ . '/session.php';

// Prüfen, ob ein Benutzer eingeloggt ist
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Prüfen, ob der Benutzer Admin ist
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Zugriff verweigert. Nur Admins dürfen diese Seite öffnen.');
}