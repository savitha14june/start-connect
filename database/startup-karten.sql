-- Daten für die Darstellung der Startup-Karten.
-- In phpMyAdmin in die lokale Datenbank startupconnect_db importieren.
USE startupconnect_db;
SET NAMES utf8mb4;

ALTER TABLE companies
    ADD COLUMN IF NOT EXISTS cover_path VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS logo_path VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS short_pitch VARCHAR(400) DEFAULT NULL;

-- Beispieltexte und Bildpfade für zwei vorhandene Demo-Startups.
-- Die Dateien separat in public/images/startups/ ablegen.
UPDATE companies AS c
JOIN users AS u ON u.id = c.owner_user_id
SET c.cover_path = COALESCE(NULLIF(c.cover_path, ''), 'images/startups/frachtfenster-cover.webp'),
    c.logo_path = COALESCE(NULLIF(c.logo_path, ''), 'images/startups/frachtfenster-logo.webp'),
    c.short_pitch = COALESCE(NULLIF(c.short_pitch, ''), 'FrachtFenster hilft kleinen Lagern und Transportunternehmen, Abholzeiten online abzustimmen. Feste Zeitfenster machen die Planung an der Rampe einfacher.')
WHERE c.name = 'FrachtFenster' AND u.email = 'startconnect-demo-30@example.invalid';

UPDATE companies AS c
JOIN users AS u ON u.id = c.owner_user_id
SET c.cover_path = COALESCE(NULLIF(c.cover_path, ''), 'images/startups/waermelotsen-cover.webp'),
    c.logo_path = COALESCE(NULLIF(c.logo_path, ''), 'images/startups/waermelotsen-logo.webp'),
    c.short_pitch = COALESCE(NULLIF(c.short_pitch, ''), 'WärmeLotsen zeigt Hausverwaltungen den Wärmeverbrauch ihrer Mehrfamilienhäuser. Die Auswertung hilft ihnen, Gebäude mit Einsparpotenzial zu erkennen.')
WHERE c.name = 'WärmeLotsen' AND u.email = 'startconnect-demo-30@example.invalid';
