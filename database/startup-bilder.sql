-- Daten zu den Bildern der Startup-Profile.
USE startupconnect_db;
SET NAMES utf8mb4;
START TRANSACTION;

-- EcoRoute AI GmbH
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/ecoroute-ai-gmbh-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/ecoroute-ai-gmbh-logo.webp')
WHERE name = 'EcoRoute AI GmbH' AND status = 'approved';

-- MedDoc Flow
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/meddoc-flow-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/meddoc-flow-logo.webp')
WHERE name = 'MedDoc Flow' AND status = 'approved';

-- BauRaster
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/bauraster-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/bauraster-logo.webp')
WHERE name = 'BauRaster' AND status = 'approved';

-- BodenSpur
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/bodenspur-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/bodenspur-logo.webp')
WHERE name = 'BodenSpur' AND status = 'approved';

-- CodeWerkstatt
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/codewerkstatt-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/codewerkstatt-logo.webp')
WHERE name = 'CodeWerkstatt' AND status = 'approved';

-- DämmPlan
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/daemmplan-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/daemmplan-logo.webp')
WHERE name = 'DämmPlan' AND status = 'approved';

-- DepotKompass
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/depotkompass-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/depotkompass-logo.webp')
WHERE name = 'DepotKompass' AND status = 'approved';

-- ErnteZeit
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/erntezeit-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/erntezeit-logo.webp')
WHERE name = 'ErnteZeit' AND status = 'approved';

-- FeldSensorik
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/feldsensorik-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/feldsensorik-logo.webp')
WHERE name = 'FeldSensorik' AND status = 'approved';

-- FlussSignal
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/flusssignal-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/flusssignal-logo.webp')
WHERE name = 'FlussSignal' AND status = 'approved';

-- GründerBudget
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/gruenderbudget-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/gruenderbudget-logo.webp')
WHERE name = 'GründerBudget' AND status = 'approved';

-- KassenKompass
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/kassenkompass-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/kassenkompass-logo.webp')
WHERE name = 'KassenKompass' AND status = 'approved';

-- LernHafen
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/lernhafen-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/lernhafen-logo.webp')
WHERE name = 'LernHafen' AND status = 'approved';

-- MaschinenRadar
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/maschinenradar-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/maschinenradar-logo.webp')
WHERE name = 'MaschinenRadar' AND status = 'approved';

-- MehrwegKiste
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/mehrwegkiste-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/mehrwegkiste-logo.webp')
WHERE name = 'MehrwegKiste' AND status = 'approved';

-- PflegeTakt
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/pflegetakt-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/pflegetakt-logo.webp')
WHERE name = 'PflegeTakt' AND status = 'approved';

-- PraxisSprung
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/praxissprung-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/praxissprung-logo.webp')
WHERE name = 'PraxisSprung' AND status = 'approved';

-- PrüfPfad
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/pruefpfad-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/pruefpfad-logo.webp')
WHERE name = 'PrüfPfad' AND status = 'approved';

-- RadFracht
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/radfracht-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/radfracht-logo.webp')
WHERE name = 'RadFracht' AND status = 'approved';

-- RaumModul
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/raummodul-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/raummodul-logo.webp')
WHERE name = 'RaumModul' AND status = 'approved';

-- RechnungsBrücke
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/rechnungsbruecke-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/rechnungsbruecke-logo.webp')
WHERE name = 'RechnungsBrücke' AND status = 'approved';

-- ReLoop Werkstoff
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/reloop-werkstoff-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/reloop-werkstoff-logo.webp')
WHERE name = 'ReLoop Werkstoff' AND status = 'approved';

-- RepairAtlas
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/repairatlas-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/repairatlas-logo.webp')
WHERE name = 'RepairAtlas' AND status = 'approved';

-- RoutenNest
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/routennest-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/routennest-logo.webp')
WHERE name = 'RoutenNest' AND status = 'approved';

-- SchichtWerk
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/schichtwerk-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/schichtwerk-logo.webp')
WHERE name = 'SchichtWerk' AND status = 'approved';

-- SonnenWerk Monitor
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/sonnenwerk-monitor-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/sonnenwerk-monitor-logo.webp')
WHERE name = 'SonnenWerk Monitor' AND status = 'approved';

-- SpeicherPilot
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/speicherpilot-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/speicherpilot-logo.webp')
WHERE name = 'SpeicherPilot' AND status = 'approved';

-- SprachSprint Lernstudio
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/sprachsprint-lernstudio-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/sprachsprint-lernstudio-logo.webp')
WHERE name = 'SprachSprint Lernstudio' AND status = 'approved';

-- StadtKühle
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/stadtkuehle-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/stadtkuehle-logo.webp')
WHERE name = 'StadtKühle' AND status = 'approved';

-- TheraPfad
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/therapfad-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/therapfad-logo.webp')
WHERE name = 'TheraPfad' AND status = 'approved';

-- WasserWacht
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/wasserwacht-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/wasserwacht-logo.webp')
WHERE name = 'WasserWacht' AND status = 'approved';

-- WattQuartier
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/wattquartier-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/wattquartier-logo.webp')
WHERE name = 'WattQuartier' AND status = 'approved';

-- Aborechner Studio
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/aborechner-studio-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/aborechner-studio-logo.webp')
WHERE name = 'Aborechner Studio' AND status = 'approved';

-- ArtenFenster
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/artenfenster-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/artenfenster-logo.webp')
WHERE name = 'ArtenFenster' AND status = 'approved';

-- BauLotse Digital
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/baulotse-digital-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/baulotse-digital-logo.webp')
WHERE name = 'BauLotse Digital' AND status = 'approved';

-- ErsatzteilSpur
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/ersatzteilspur-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/ersatzteilspur-logo.webp')
WHERE name = 'ErsatzteilSpur' AND status = 'approved';

-- FaserFund
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/faserfund-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/faserfund-logo.webp')
WHERE name = 'FaserFund' AND status = 'approved';

-- FrachtFenster
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/frachtfenster-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/frachtfenster-logo.webp')
WHERE name = 'FrachtFenster' AND status = 'approved';

-- HilfsmittelHafen
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/hilfsmittelhafen-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/hilfsmittelhafen-logo.webp')
WHERE name = 'HilfsmittelHafen' AND status = 'approved';

-- HofWetter
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/hofwetter-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/hofwetter-logo.webp')
WHERE name = 'HofWetter' AND status = 'approved';

-- KursKnoten
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/kursknoten-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/kursknoten-logo.webp')
WHERE name = 'KursKnoten' AND status = 'approved';

-- LadeTakt
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/ladetakt-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/ladetakt-logo.webp')
WHERE name = 'LadeTakt' AND status = 'approved';

-- MaterialKarte
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/materialkarte-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/materialkarte-logo.webp')
WHERE name = 'MaterialKarte' AND status = 'approved';

-- PackKreis
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/packkreis-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/packkreis-logo.webp')
WHERE name = 'PackKreis' AND status = 'approved';

-- RegenRaum
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/regenraum-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/regenraum-logo.webp')
WHERE name = 'RegenRaum' AND status = 'approved';

-- RetourenBox
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/retourenbox-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/retourenbox-logo.webp')
WHERE name = 'RetourenBox' AND status = 'approved';

-- SaatGut Kreis
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/saatgut-kreis-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/saatgut-kreis-logo.webp')
WHERE name = 'SaatGut Kreis' AND status = 'approved';

-- SprechZeit Plus
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/sprechzeit-plus-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/sprechzeit-plus-logo.webp')
WHERE name = 'SprechZeit Plus' AND status = 'approved';

-- WärmeLotsen
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/waermelotsen-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/waermelotsen-logo.webp')
WHERE name = 'WärmeLotsen' AND status = 'approved';

-- WerkLern App
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/werklern-app-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/werklern-app-logo.webp')
WHERE name = 'WerkLern App' AND status = 'approved';

-- WerkzeugTakt
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/werkzeugtakt-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/werkzeugtakt-logo.webp')
WHERE name = 'WerkzeugTakt' AND status = 'approved';

-- ZahlungsRadar
UPDATE companies
SET cover_path = COALESCE(NULLIF(cover_path, ''), 'images/startups/zahlungsradar-cover.webp'),
    logo_path = COALESCE(NULLIF(logo_path, ''), 'images/startups/zahlungsradar-logo.webp')
WHERE name = 'ZahlungsRadar' AND status = 'approved';

COMMIT;
