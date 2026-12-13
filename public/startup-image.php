<?php
// Ausgabe eines gespeicherten Startup-Bilds.
declare(strict_types=1);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$kind = $_GET['kind'] ?? '';

if (!is_int($id) || !in_array($kind, ['cover', 'logo'], true)) {
    http_response_code(404);
    exit;
}

$pdo = require __DIR__ . '/../config/db.php';
$stmt = $pdo->prepare(
    "SELECT i.mime_type, i.image_data
     FROM company_images i
     JOIN companies c ON c.id = i.company_id
     WHERE c.id = :id AND i.kind = :kind AND c.status = 'approved'"
);
$stmt->execute(['id' => $id, 'kind' => $kind]);
$image = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$image || !in_array($image['mime_type'], ['image/jpeg', 'image/png'], true)) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $image['mime_type']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-cache');
echo $image['image_data'];
