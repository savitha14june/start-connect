<?php
// Hilfsskript zum Importieren der Startup-Bilder.
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$project = realpath($argv[1] ?? '');
$mode = $argv[2] ?? '--test';

if ($project === false || !is_file($project . '/config/db.php')
    || !in_array($mode, ['--test', '--import'], true)) {
    fwrite(STDERR, "Aufruf: php import-startup-bilder.php PROJEKTORDNER [--test|--import]\n");
    exit(1);
}

if (!function_exists('imagecreatefromstring') ||
    !(gd_info()['WebP Support'] ?? false)) {
    fwrite(STDERR, "Dieses PHP braucht die GD-Erweiterung mit WebP-Unterstützung.\n");
    exit(1);
}

function readStartupImage(string $public, string $path, string $kind): string
{
    if (!preg_match('~^images/startups/[a-zA-Z0-9_-]+[.](webp|png|jpe?g)$~iD', $path)) {
        throw new RuntimeException("Ungültiger Bildpfad: $path");
    }

    $file = realpath($public . '/' . $path);
    if ($file === false || !str_starts_with($file, $public . '/images/startups/')
        || !is_file($file)) {
        throw new RuntimeException("Datei fehlt: $path");
    }

    $info = @getimagesize($file);
    if ($info === false || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
        || $info[0] > 2500 || $info[1] > 2500) {
        throw new RuntimeException("Ungültiges oder zu großes Bild: $path");
    }

    $bytes = file_get_contents($file, false, null, 0, 2 * 1024 * 1024 + 1);
    $image = is_string($bytes) && strlen($bytes) <= 2 * 1024 * 1024
        ? @imagecreatefromstring($bytes)
        : false;
    if ($image === false) {
        throw new RuntimeException("Bild kann nicht gelesen werden: $path");
    }

    ob_start();
    try {
        if ($kind === 'logo') {
            imagesavealpha($image, true);
            $encoded = imagepng($image);
        } else {
            $encoded = imagejpeg($image, null, 88);
        }
        $data = ob_get_contents();
    } finally {
        ob_end_clean();
    }

    if (!$encoded || !is_string($data) || $data === '' || strlen($data) > 2 * 1024 * 1024) {
        throw new RuntimeException("Bild kann nicht gespeichert werden: $path");
    }
    return $data;
}

$pdo = require $project . '/config/db.php';

try {
    $pdo->beginTransaction();

    $companies = $pdo->query(
        'SELECT c.id, c.cover_path, c.logo_path,
                EXISTS (SELECT 1 FROM company_images i WHERE i.company_id = c.id AND i.kind = "cover") AS has_cover,
                EXISTS (SELECT 1 FROM company_images i WHERE i.company_id = c.id AND i.kind = "logo") AS has_logo
         FROM companies c WHERE c.cover_path IS NOT NULL OR c.logo_path IS NOT NULL'
    )->fetchAll(PDO::FETCH_ASSOC);

    $insert = $pdo->prepare(
        'INSERT INTO company_images (company_id, kind, mime_type, image_data)
         VALUES (:company_id, :kind, :mime, :bytes)
         ON DUPLICATE KEY UPDATE company_id = company_images.company_id'
    );
    $inserted = 0;
    $skipped = 0;

    foreach ($companies as $company) {
        foreach (['cover' => 'image/jpeg', 'logo' => 'image/png'] as $kind => $mime) {
            $path = $company[$kind . '_path'];
            if ($path === null || $path === '') {
                continue;
            }
            if ($company['has_' . $kind]) {
                $skipped++;
                continue;
            }

            $data = readStartupImage($project . '/public', $path, $kind);
            $insert->bindValue(':company_id', (int) $company['id'], PDO::PARAM_INT);
            $insert->bindValue(':kind', $kind);
            $insert->bindValue(':mime', $mime);
            $insert->bindValue(':bytes', $data, PDO::PARAM_LOB);
            $insert->execute();
            $inserted += $insert->rowCount();
        }
    }

    if ($mode === '--test') {
        $pdo->rollBack();
        printf("Test erfolgreich: %d Bilder können importiert werden, %d sind schon gespeichert.\n", $inserted, $skipped);
    } else {
        $pdo->commit();
        printf("Import erfolgreich: %d neue Bilder, %d bereits gespeichert.\n", $inserted, $skipped);
    }
} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Import abgebrochen: " . $error->getMessage() . "\n");
    exit(1);
}
