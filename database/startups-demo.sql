-- Beispieldaten für die Startup-Profile.
-- StartConnect: 30 fiktive Profile für die lokale Entwicklungsdatenbank.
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
    ('SonnenWerk Monitor', 'Solarerträge im Blick', 'Fiktives Demoprofil. Überwacht Solaranlagen auf Gewerbedächern und meldet sinkende Erträge.', 'Energie', 'Hannover', 750000, 150000),
    ('WattQuartier', 'Solarstrom für Mietshäuser', 'Fiktives Demoprofil. Hilft Hausverwaltungen, lokal erzeugten Strom auf Wohnungen zu verteilen.', 'Energie', 'Hamburg', 800000, 160000),
    ('SpeicherPilot', 'Batteriespeicher besser steuern', 'Fiktives Demoprofil. Plant Ladezyklen für Gewerbespeicher anhand von Verbrauch und Strompreis.', 'Energie', 'Bremen', 850000, 170000),
    ('ReLoop Werkstoff', 'Bauteile wiederverwenden', 'Fiktives Demoprofil. Vermittelt gebrauchte Bauteile zwischen Rückbauunternehmen und Planungsbüros.', 'Kreislaufwirtschaft', 'Leipzig', 900000, 180000),
    ('MehrwegKiste', 'Transportboxen im Umlauf halten', 'Fiktives Demoprofil. Verwaltet Rückgabe und Reinigung von Mehrwegboxen im regionalen Handel.', 'Kreislaufwirtschaft', 'Lübeck', 950000, 190000),
    ('RepairAtlas', 'Reparaturen leichter finden', 'Fiktives Demoprofil. Verbindet Kundschaft mit Fachbetrieben und zeigt verfügbare Ersatzteile.', 'Kreislaufwirtschaft', 'Köln', 1000000, 200000),
    ('PflegeTakt', 'Dienstplanung in der Pflege', 'Fiktives Demoprofil. Hilft Pflegeteams, Dienste und Vertretungen übersichtlich zu planen.', 'HealthTech', 'Hannover', 1050000, 210000),
    ('PraxisSprung', 'Freie Termine schneller vergeben', 'Fiktives Demoprofil. Vergibt kurzfristig frei gewordene Termine über eine digitale Warteliste.', 'HealthTech', 'Münster', 1100000, 220000),
    ('TheraPfad', 'Übungen zwischen Terminen begleiten', 'Fiktives Demoprofil. Stellt Übungen bereit, die Praxen für ihre Patientinnen und Patienten auswählen.', 'HealthTech', 'Göttingen', 1150000, 230000),
    ('KassenKompass', 'Liquidität für kleine Betriebe', 'Fiktives Demoprofil. Zeigt erwartete Ein- und Auszahlungen aus Rechnungen und Verträgen an.', 'FinTech', 'Frankfurt am Main', 1200000, 240000),
    ('RechnungsBrücke', 'Offene Rechnungen im Blick', 'Fiktives Demoprofil. Bündelt offene Rechnungen und erinnert Teams an Zahlungsfristen.', 'FinTech', 'Düsseldorf', 1250000, 250000),
    ('GründerBudget', 'Szenarien für die Finanzplanung', 'Fiktives Demoprofil. Vergleicht Budgets für Personal, Betrieb und Markteintritt.', 'FinTech', 'Berlin', 1300000, 260000),
    ('LernHafen', 'Lernpläne für Auszubildende', 'Fiktives Demoprofil. Erstellt Lernpläne aus Ausbildungszielen und kurzen Übungen.', 'EdTech', 'Kiel', 1350000, 270000),
    ('CodeWerkstatt', 'Programmieren mit Praxisaufgaben', 'Fiktives Demoprofil. Bietet Schulen kleine Projekte zum gemeinsamen Einstieg ins Programmieren.', 'EdTech', 'Potsdam', 1400000, 280000),
    ('SprachSprint Lernstudio', 'Fachsprache für den Beruf', 'Fiktives Demoprofil. Trainiert typische Gespräche für Verkauf, Logistik und Kundenservice.', 'EdTech', 'Bonn', 1450000, 290000),
    ('FeldSensorik', 'Bewässerung gezielt planen', 'Fiktives Demoprofil. Misst Bodenfeuchte und zeigt Betrieben den Wasserbedarf je Feldabschnitt.', 'AgriTech', 'Oldenburg', 1500000, 300000),
    ('ErnteZeit', 'Ernte und Abholung koordinieren', 'Fiktives Demoprofil. Stimmt Abholtermine regionaler Höfe mit Kantinen und Händlern ab.', 'AgriTech', 'Osnabrück', 1550000, 310000),
    ('BodenSpur', 'Bodenproben dokumentieren', 'Fiktives Demoprofil. Verknüpft Laborbefunde mit Karten und früheren Proben.', 'AgriTech', 'Hildesheim', 1600000, 320000),
    ('RoutenNest', 'Abholrouten bündeln', 'Fiktives Demoprofil. Fasst kleinteilige Abholaufträge zu gemeinsamen Routen zusammen.', 'Logistik', 'Hamburg', 1650000, 330000),
    ('DepotKompass', 'Rampen besser auslasten', 'Fiktives Demoprofil. Vergibt Zeitfenster für Lieferungen und zeigt Verzögerungen an.', 'Logistik', 'Duisburg', 1700000, 340000),
    ('RadFracht', 'Lastenräder für Stadtlieferungen', 'Fiktives Demoprofil. Koordiniert Touren und freie Ladeplätze an städtischen Umschlagpunkten.', 'Logistik', 'Bremen', 1750000, 350000),
    ('BauRaster', 'Baustellenfortschritt erfassen', 'Fiktives Demoprofil. Sammelt Fotos und Abnahmen je Bauabschnitt an einem Ort.', 'BauTech', 'Braunschweig', 1800000, 360000),
    ('DämmPlan', 'Sanierungen vorbereiten', 'Fiktives Demoprofil. Vergleicht Materialbedarf und Arbeitsschritte für Dämmmaßnahmen.', 'BauTech', 'Freiburg', 1850000, 370000),
    ('RaumModul', 'Modulare Räume planen', 'Fiktives Demoprofil. Hilft bei der Konfiguration wiederverwendbarer Raumteile für Büros.', 'BauTech', 'Stuttgart', 1900000, 380000),
    ('WasserWacht', 'Wasserverluste erkennen', 'Fiktives Demoprofil. Zeigt ungewöhnliche Verbrauchsmuster in Gebäuden und Betrieben.', 'Umwelt', 'Magdeburg', 1950000, 390000),
    ('FlussSignal', 'Gewässerdaten zusammenführen', 'Fiktives Demoprofil. Bündelt Messwerte für kommunale Umweltteams auf einer Karte.', 'Umwelt', 'Dresden', 2000000, 400000),
    ('StadtKühle', 'Hitzebelastung sichtbar machen', 'Fiktives Demoprofil. Zeigt Kommunen, wo Schatten und Begrünung im Sommer besonders helfen.', 'Umwelt', 'Karlsruhe', 2050000, 410000),
    ('SchichtWerk', 'Schichtwechsel dokumentieren', 'Fiktives Demoprofil. Bündelt offene Aufgaben und Störmeldungen für die nächste Schicht.', 'Industrie', 'Augsburg', 2100000, 420000),
    ('MaschinenRadar', 'Wartung planbar machen', 'Fiktives Demoprofil. Zeigt Wartungstermine und Auffälligkeiten für Maschinenparks an.', 'Industrie', 'Wolfsburg', 2150000, 430000),
    ('PrüfPfad', 'Qualitätsprüfungen festhalten', 'Fiktives Demoprofil. Führt Teams durch Prüfpläne und hält Abweichungen je Produktionsteil fest.', 'Industrie', 'Nürnberg', 2200000, 440000);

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
