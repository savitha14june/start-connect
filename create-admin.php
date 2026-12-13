<?php
// Hilfsskript zum Anlegen eines Administratorkontos.
declare(strict_types=1);

// Dieses Skript darf nur über die Kommandozeile ausgeführt werden.
if (PHP_SAPI !== 'cli') {
    exit('Dieses Skript darf nur über das Terminal ausgeführt werden.');
}

// Datenbankverbindung laden
$pdo = require __DIR__ . '/config/db.php';

echo "=== StartConnect Admin erstellen ===\n\n";

// Admin-Daten eingeben
echo "Admin Name: ";
$name = trim(fgets(STDIN));

echo "Admin E-Mail: ";
$email = trim(fgets(STDIN));

echo "Admin Passwort: ";
$password = trim(fgets(STDIN));

echo "\n";

// Eingaben prüfen
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Ungültiger Name oder E-Mail-Adresse.\n");
}

if (strlen($password) < 12) {
    exit("Das Passwort muss mindestens 12 Zeichen lang sein.\n");
}

// Prüfen, ob die E-Mail bereits existiert
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);

if ($stmt->fetch()) {
    exit("Diese E-Mail-Adresse ist bereits registriert.\n");
}

// Passwort sicher verschlüsseln (Hash)
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Admin in der Datenbank speichern
$stmt = $pdo->prepare("
    INSERT INTO users (name, email, password_hash, role)
    VALUES (:name, :email, :password_hash, 'admin')
");

$stmt->execute([
    'name' => $name,
    'email' => $email,
    'password_hash' => $passwordHash
]);

echo "Admin erfolgreich erstellt!\n";
echo "Du kannst dich jetzt bei StartConnect anmelden.\n";