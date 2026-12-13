-- Beispieldaten für 20 Startup-Profile.
-- StartConnect: 20 zusätzliche fiktive Profile für die lokale Entwicklungsdatenbank.
-- Vorhandene Profile werden weder überschrieben noch gelöscht.
USE startupconnect_db;
SET NAMES utf8mb4;

CREATE TEMPORARY TABLE demo_startups (
    name VARCHAR(150) PRIMARY KEY,
    tagline VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    company_valuation DECIMAL(15,2) NOT NULL,
    funding_goal DECIMAL(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO demo_startups
    (name, tagline, description, category, address, company_valuation, funding_goal)
VALUES
    ('WärmeLotsen', 'Wärmebedarf besser einschätzen', 'Fiktives Demoprofil. Erfasst den Wärmeverbrauch in Mehrfamilienhäusern und zeigt Einsparpotenziale.', 'Energie', 'Kassel', 800000, 160000),
    ('LadeTakt', 'Ladezeiten für Fuhrparks planen', 'Fiktives Demoprofil. Verteilt Ladezeiten im Betrieb passend zu Abfahrten und Stromanschluss.', 'Energie', 'Erfurt', 860000, 172000),
    ('PackKreis', 'Verpackungen erneut nutzen', 'Fiktives Demoprofil. Vermittelt gebrauchte Versandverpackungen zwischen lokalen Händlern.', 'Kreislaufwirtschaft', 'Mainz', 920000, 184000),
    ('FaserFund', 'Textilreste weitergeben', 'Fiktives Demoprofil. Bringt Schneidereien mit Betrieben zusammen, die Stoffreste verarbeiten.', 'Kreislaufwirtschaft', 'Chemnitz', 980000, 196000),
    ('SprechZeit Plus', 'Rückrufe in Praxen organisieren', 'Fiktives Demoprofil. Ordnet Rückrufanfragen und weist sie den zuständigen Praxisteams zu.', 'HealthTech', 'Bielefeld', 1040000, 208000),
    ('HilfsmittelHafen', 'Pflegehilfsmittel koordinieren', 'Fiktives Demoprofil. Zeigt Pflegeeinrichtungen den Bestand und Abholtermine für Leihgeräte.', 'HealthTech', 'Rostock', 1100000, 220000),
    ('ZahlungsRadar', 'Zahlungseingänge besser zuordnen', 'Fiktives Demoprofil. Gleicht Zahlungseingänge kleiner Vereine mit Mitgliedsbeiträgen ab.', 'FinTech', 'Wiesbaden', 1160000, 232000),
    ('Aborechner Studio', 'Abo-Erlöse planen', 'Fiktives Demoprofil. Vergleicht Preismodelle und zeigt erwartete Einnahmen für kleine Teams.', 'FinTech', 'Darmstadt', 1220000, 244000),
    ('KursKnoten', 'Übungen für Berufsschulen teilen', 'Fiktives Demoprofil. Hilft Lehrkräften, Aufgaben zu sammeln und nach Thema zu sortieren.', 'EdTech', 'Jena', 1280000, 256000),
    ('WerkLern App', 'Lernfortschritte in Werkstätten festhalten', 'Fiktives Demoprofil. Erfasst abgezeichnete Übungen und nächste Lernziele für Azubis.', 'EdTech', 'Siegen', 1340000, 268000),
    ('HofWetter', 'Feldarbeit nach Wetter planen', 'Fiktives Demoprofil. Bündelt lokale Wetterdaten für Aussaat, Ernte und Bewässerung.', 'AgriTech', 'Passau', 1400000, 280000),
    ('SaatGut Kreis', 'Saatgut regional tauschen', 'Fiktives Demoprofil. Vermittelt überschüssiges Saatgut zwischen regionalen Betrieben.', 'AgriTech', 'Bamberg', 1460000, 292000),
    ('FrachtFenster', 'Abholzeiten abstimmen', 'Fiktives Demoprofil. Vereinbart Zeitfenster zwischen kleinen Lagern und Transportunternehmen.', 'Logistik', 'Mannheim', 1520000, 304000),
    ('RetourenBox', 'Retouren im Handel bündeln', 'Fiktives Demoprofil. Ordnet Sammelabholungen für Rücksendungen kleiner Online-Shops.', 'Logistik', 'Koblenz', 1580000, 316000),
    ('BauLotse Digital', 'Mängel auf Baustellen erfassen', 'Fiktives Demoprofil. Ordnet Fotos und offene Aufgaben den richtigen Räumen zu.', 'BauTech', 'Trier', 1640000, 328000),
    ('MaterialKarte', 'Baumaterial im Bestand finden', 'Fiktives Demoprofil. Zeigt Teams, welche Materialien auf anderen Baustellen verfügbar sind.', 'BauTech', 'Regensburg', 1700000, 340000),
    ('RegenRaum', 'Regenwasser vor Ort nutzen', 'Fiktives Demoprofil. Hilft Kommunen, Flächen für Zisternen und Versickerung zu planen.', 'Umwelt', 'Potsdam', 1760000, 352000),
    ('ArtenFenster', 'Artenfunde dokumentieren', 'Fiktives Demoprofil. Sammelt geprüfte Beobachtungen für regionale Naturschutzprojekte.', 'Umwelt', 'Konstanz', 1820000, 364000),
    ('WerkzeugTakt', 'Werkzeuge rechtzeitig warten', 'Fiktives Demoprofil. Erfasst Nutzungszeiten und erinnert Werkstätten an geplante Wartungen.', 'Industrie', 'Salzgitter', 1880000, 376000),
    ('ErsatzteilSpur', 'Ersatzteile schneller finden', 'Fiktives Demoprofil. Verknüpft Lagerbestände mit Maschinenmodellen und Wartungsplänen.', 'Industrie', 'Heilbronn', 1940000, 388000);

START TRANSACTION;

-- Technisches Demo-Konto. Der ungültige Passwort-Hash erlaubt keinen Login.
INSERT INTO users (name, email, password_hash, role, profile_bio)
VALUES ('StartConnect Demo-Team', 'startconnect-demo-30@example.invalid', '!', 'founder', 'Fiktives Team für Demo-Profile.')
ON DUPLICATE KEY UPDATE email = email;

INSERT INTO companies (
    owner_user_id, name, tagline, description, category, address,
    company_valuation, funding_goal, raised_amount, minimum_investment, status
)
SELECT
    u.id, d.name, d.tagline, d.description, d.category, d.address,
    d.company_valuation, d.funding_goal, 0, 200, 'approved'
FROM demo_startups AS d
JOIN users AS u ON u.email = 'startconnect-demo-30@example.invalid' AND u.role = 'founder'
WHERE NOT EXISTS (
    SELECT 1
    FROM companies AS c
    WHERE c.owner_user_id = u.id AND c.name = d.name
);

SET @hinzugefuegt = ROW_COUNT();
COMMIT;

SELECT @hinzugefuegt AS neu_eingefuegt,
       COUNT(DISTINCT d.name) AS sichtbare_demo_profile
FROM demo_startups AS d
JOIN companies AS c ON c.name = d.name AND c.status = 'approved'
JOIN users AS u ON u.id = c.owner_user_id AND u.email = 'startconnect-demo-30@example.invalid';

DROP TEMPORARY TABLE demo_startups;
