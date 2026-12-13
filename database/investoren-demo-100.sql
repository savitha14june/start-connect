-- Beispieldaten für 100 Investorenkonten.
-- StartConnect: 100 fiktive Investoren mit zwei bis vier Demo-Investitionen.
-- Erst die beiden Demo-Startup-Dateien importieren.
USE startupconnect_db;
SET NAMES utf8mb4;

CREATE TEMPORARY TABLE demo_investor_profiles (
    nummer INT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    ort VARCHAR(255) NOT NULL,
    bio TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO demo_investor_profiles (nummer, name, email, ort, bio)
VALUES
    (1, 'Lea Auenbach', 'demo-investor-001@example.invalid', 'Hannover', 'Fiktives Demo-Profil. Interessiert an Energie und Solartechnik.'),
    (2, 'Noah Auenbrück', 'demo-investor-002@example.invalid', 'Hamburg', 'Fiktives Demo-Profil. Interessiert an digitale Gesundheit.'),
    (3, 'Mila Auendorf', 'demo-investor-003@example.invalid', 'Bremen', 'Fiktives Demo-Profil. Interessiert an Bildung.'),
    (4, 'Jonas Auenfeld', 'demo-investor-004@example.invalid', 'Lübeck', 'Fiktives Demo-Profil. Interessiert an regionale Logistik.'),
    (5, 'Amira Auengrund', 'demo-investor-005@example.invalid', 'Berlin', 'Fiktives Demo-Profil. Interessiert an Kreislaufwirtschaft.'),
    (6, 'Emil Auenhof', 'demo-investor-006@example.invalid', 'Kiel', 'Fiktives Demo-Profil. Interessiert an Landwirtschaft.'),
    (7, 'Sofia Auental', 'demo-investor-007@example.invalid', 'Leipzig', 'Fiktives Demo-Profil. Interessiert an Industrie und Wartung.'),
    (8, 'Elias Auenwald', 'demo-investor-008@example.invalid', 'Münster', 'Fiktives Demo-Profil. Interessiert an digitale Finanzplanung.'),
    (9, 'Nora Auenweg', 'demo-investor-009@example.invalid', 'Oldenburg', 'Fiktives Demo-Profil. Interessiert an Bauen und Sanieren.'),
    (10, 'David Auenwiese', 'demo-investor-010@example.invalid', 'Köln', 'Fiktives Demo-Profil. Interessiert an Umwelt und Wasser.'),
    (11, 'Lina Bergbach', 'demo-investor-011@example.invalid', 'Hannover', 'Fiktives Demo-Profil. Interessiert an digitale Gesundheit.'),
    (12, 'Paul Bergbrück', 'demo-investor-012@example.invalid', 'Hamburg', 'Fiktives Demo-Profil. Interessiert an Bildung.'),
    (13, 'Maya Bergdorf', 'demo-investor-013@example.invalid', 'Bremen', 'Fiktives Demo-Profil. Interessiert an regionale Logistik.'),
    (14, 'Adam Bergfeld', 'demo-investor-014@example.invalid', 'Lübeck', 'Fiktives Demo-Profil. Interessiert an Kreislaufwirtschaft.'),
    (15, 'Clara Berggrund', 'demo-investor-015@example.invalid', 'Berlin', 'Fiktives Demo-Profil. Interessiert an Landwirtschaft.'),
    (16, 'Leon Berghof', 'demo-investor-016@example.invalid', 'Kiel', 'Fiktives Demo-Profil. Interessiert an Industrie und Wartung.'),
    (17, 'Sara Bergtal', 'demo-investor-017@example.invalid', 'Leipzig', 'Fiktives Demo-Profil. Interessiert an digitale Finanzplanung.'),
    (18, 'Luca Bergwald', 'demo-investor-018@example.invalid', 'Münster', 'Fiktives Demo-Profil. Interessiert an Bauen und Sanieren.'),
    (19, 'Hannah Bergweg', 'demo-investor-019@example.invalid', 'Oldenburg', 'Fiktives Demo-Profil. Interessiert an Umwelt und Wasser.'),
    (20, 'Julius Bergwiese', 'demo-investor-020@example.invalid', 'Köln', 'Fiktives Demo-Profil. Interessiert an Energie und Solartechnik.'),
    (21, 'Lea Dornbach', 'demo-investor-021@example.invalid', 'Hannover', 'Fiktives Demo-Profil. Interessiert an Bildung.'),
    (22, 'Noah Dornbrück', 'demo-investor-022@example.invalid', 'Hamburg', 'Fiktives Demo-Profil. Interessiert an regionale Logistik.'),
    (23, 'Mila Dorndorf', 'demo-investor-023@example.invalid', 'Bremen', 'Fiktives Demo-Profil. Interessiert an Kreislaufwirtschaft.'),
    (24, 'Jonas Dornfeld', 'demo-investor-024@example.invalid', 'Lübeck', 'Fiktives Demo-Profil. Interessiert an Landwirtschaft.'),
    (25, 'Amira Dorngrund', 'demo-investor-025@example.invalid', 'Berlin', 'Fiktives Demo-Profil. Interessiert an Industrie und Wartung.'),
    (26, 'Emil Dornhof', 'demo-investor-026@example.invalid', 'Kiel', 'Fiktives Demo-Profil. Interessiert an digitale Finanzplanung.'),
    (27, 'Sofia Dorntal', 'demo-investor-027@example.invalid', 'Leipzig', 'Fiktives Demo-Profil. Interessiert an Bauen und Sanieren.'),
    (28, 'Elias Dornwald', 'demo-investor-028@example.invalid', 'Münster', 'Fiktives Demo-Profil. Interessiert an Umwelt und Wasser.'),
    (29, 'Nora Dornweg', 'demo-investor-029@example.invalid', 'Oldenburg', 'Fiktives Demo-Profil. Interessiert an Energie und Solartechnik.'),
    (30, 'David Dornwiese', 'demo-investor-030@example.invalid', 'Köln', 'Fiktives Demo-Profil. Interessiert an digitale Gesundheit.'),
    (31, 'Lina Eichenbach', 'demo-investor-031@example.invalid', 'Hannover', 'Fiktives Demo-Profil. Interessiert an regionale Logistik.'),
    (32, 'Paul Eichenbrück', 'demo-investor-032@example.invalid', 'Hamburg', 'Fiktives Demo-Profil. Interessiert an Kreislaufwirtschaft.'),
    (33, 'Maya Eichendorf', 'demo-investor-033@example.invalid', 'Bremen', 'Fiktives Demo-Profil. Interessiert an Landwirtschaft.'),
    (34, 'Adam Eichenfeld', 'demo-investor-034@example.invalid', 'Lübeck', 'Fiktives Demo-Profil. Interessiert an Industrie und Wartung.'),
    (35, 'Clara Eichengrund', 'demo-investor-035@example.invalid', 'Berlin', 'Fiktives Demo-Profil. Interessiert an digitale Finanzplanung.'),
    (36, 'Leon Eichenhof', 'demo-investor-036@example.invalid', 'Kiel', 'Fiktives Demo-Profil. Interessiert an Bauen und Sanieren.'),
    (37, 'Sara Eichental', 'demo-investor-037@example.invalid', 'Leipzig', 'Fiktives Demo-Profil. Interessiert an Umwelt und Wasser.'),
    (38, 'Luca Eichenwald', 'demo-investor-038@example.invalid', 'Münster', 'Fiktives Demo-Profil. Interessiert an Energie und Solartechnik.'),
    (39, 'Hannah Eichenweg', 'demo-investor-039@example.invalid', 'Oldenburg', 'Fiktives Demo-Profil. Interessiert an digitale Gesundheit.'),
    (40, 'Julius Eichenwiese', 'demo-investor-040@example.invalid', 'Köln', 'Fiktives Demo-Profil. Interessiert an Bildung.'),
    (41, 'Lea Falkenbach', 'demo-investor-041@example.invalid', 'Hannover', 'Fiktives Demo-Profil. Interessiert an Kreislaufwirtschaft.'),
    (42, 'Noah Falkenbrück', 'demo-investor-042@example.invalid', 'Hamburg', 'Fiktives Demo-Profil. Interessiert an Landwirtschaft.'),
    (43, 'Mila Falkendorf', 'demo-investor-043@example.invalid', 'Bremen', 'Fiktives Demo-Profil. Interessiert an Industrie und Wartung.'),
    (44, 'Jonas Falkenfeld', 'demo-investor-044@example.invalid', 'Lübeck', 'Fiktives Demo-Profil. Interessiert an digitale Finanzplanung.'),
    (45, 'Amira Falkengrund', 'demo-investor-045@example.invalid', 'Berlin', 'Fiktives Demo-Profil. Interessiert an Bauen und Sanieren.'),
    (46, 'Emil Falkenhof', 'demo-investor-046@example.invalid', 'Kiel', 'Fiktives Demo-Profil. Interessiert an Umwelt und Wasser.'),
    (47, 'Sofia Falkental', 'demo-investor-047@example.invalid', 'Leipzig', 'Fiktives Demo-Profil. Interessiert an Energie und Solartechnik.'),
    (48, 'Elias Falkenwald', 'demo-investor-048@example.invalid', 'Münster', 'Fiktives Demo-Profil. Interessiert an digitale Gesundheit.'),
    (49, 'Nora Falkenweg', 'demo-investor-049@example.invalid', 'Oldenburg', 'Fiktives Demo-Profil. Interessiert an Bildung.'),
    (50, 'David Falkenwiese', 'demo-investor-050@example.invalid', 'Köln', 'Fiktives Demo-Profil. Interessiert an regionale Logistik.'),
    (51, 'Lina Felsenbach', 'demo-investor-051@example.invalid', 'Hannover', 'Fiktives Demo-Profil. Interessiert an Landwirtschaft.'),
    (52, 'Paul Felsenbrück', 'demo-investor-052@example.invalid', 'Hamburg', 'Fiktives Demo-Profil. Interessiert an Industrie und Wartung.'),
    (53, 'Maya Felsendorf', 'demo-investor-053@example.invalid', 'Bremen', 'Fiktives Demo-Profil. Interessiert an digitale Finanzplanung.'),
    (54, 'Adam Felsenfeld', 'demo-investor-054@example.invalid', 'Lübeck', 'Fiktives Demo-Profil. Interessiert an Bauen und Sanieren.'),
    (55, 'Clara Felsengrund', 'demo-investor-055@example.invalid', 'Berlin', 'Fiktives Demo-Profil. Interessiert an Umwelt und Wasser.'),
    (56, 'Leon Felsenhof', 'demo-investor-056@example.invalid', 'Kiel', 'Fiktives Demo-Profil. Interessiert an Energie und Solartechnik.'),
    (57, 'Sara Felsental', 'demo-investor-057@example.invalid', 'Leipzig', 'Fiktives Demo-Profil. Interessiert an digitale Gesundheit.'),
    (58, 'Luca Felsenwald', 'demo-investor-058@example.invalid', 'Münster', 'Fiktives Demo-Profil. Interessiert an Bildung.'),
    (59, 'Hannah Felsenweg', 'demo-investor-059@example.invalid', 'Oldenburg', 'Fiktives Demo-Profil. Interessiert an regionale Logistik.'),
    (60, 'Julius Felsenwiese', 'demo-investor-060@example.invalid', 'Köln', 'Fiktives Demo-Profil. Interessiert an Kreislaufwirtschaft.'),
    (61, 'Lea Hainbach', 'demo-investor-061@example.invalid', 'Hannover', 'Fiktives Demo-Profil. Interessiert an Industrie und Wartung.'),
    (62, 'Noah Hainbrück', 'demo-investor-062@example.invalid', 'Hamburg', 'Fiktives Demo-Profil. Interessiert an digitale Finanzplanung.'),
    (63, 'Mila Haindorf', 'demo-investor-063@example.invalid', 'Bremen', 'Fiktives Demo-Profil. Interessiert an Bauen und Sanieren.'),
    (64, 'Jonas Hainfeld', 'demo-investor-064@example.invalid', 'Lübeck', 'Fiktives Demo-Profil. Interessiert an Umwelt und Wasser.'),
    (65, 'Amira Haingrund', 'demo-investor-065@example.invalid', 'Berlin', 'Fiktives Demo-Profil. Interessiert an Energie und Solartechnik.'),
    (66, 'Emil Hainhof', 'demo-investor-066@example.invalid', 'Kiel', 'Fiktives Demo-Profil. Interessiert an digitale Gesundheit.'),
    (67, 'Sofia Haintal', 'demo-investor-067@example.invalid', 'Leipzig', 'Fiktives Demo-Profil. Interessiert an Bildung.'),
    (68, 'Elias Hainwald', 'demo-investor-068@example.invalid', 'Münster', 'Fiktives Demo-Profil. Interessiert an regionale Logistik.'),
    (69, 'Nora Hainweg', 'demo-investor-069@example.invalid', 'Oldenburg', 'Fiktives Demo-Profil. Interessiert an Kreislaufwirtschaft.'),
    (70, 'David Hainwiese', 'demo-investor-070@example.invalid', 'Köln', 'Fiktives Demo-Profil. Interessiert an Landwirtschaft.'),
    (71, 'Lina Lindenbach', 'demo-investor-071@example.invalid', 'Hannover', 'Fiktives Demo-Profil. Interessiert an digitale Finanzplanung.'),
    (72, 'Paul Lindenbrück', 'demo-investor-072@example.invalid', 'Hamburg', 'Fiktives Demo-Profil. Interessiert an Bauen und Sanieren.'),
    (73, 'Maya Lindendorf', 'demo-investor-073@example.invalid', 'Bremen', 'Fiktives Demo-Profil. Interessiert an Umwelt und Wasser.'),
    (74, 'Adam Lindenfeld', 'demo-investor-074@example.invalid', 'Lübeck', 'Fiktives Demo-Profil. Interessiert an Energie und Solartechnik.'),
    (75, 'Clara Lindengrund', 'demo-investor-075@example.invalid', 'Berlin', 'Fiktives Demo-Profil. Interessiert an digitale Gesundheit.'),
    (76, 'Leon Lindenhof', 'demo-investor-076@example.invalid', 'Kiel', 'Fiktives Demo-Profil. Interessiert an Bildung.'),
    (77, 'Sara Lindental', 'demo-investor-077@example.invalid', 'Leipzig', 'Fiktives Demo-Profil. Interessiert an regionale Logistik.'),
    (78, 'Luca Lindenwald', 'demo-investor-078@example.invalid', 'Münster', 'Fiktives Demo-Profil. Interessiert an Kreislaufwirtschaft.'),
    (79, 'Hannah Lindenweg', 'demo-investor-079@example.invalid', 'Oldenburg', 'Fiktives Demo-Profil. Interessiert an Landwirtschaft.'),
    (80, 'Julius Lindenwiese', 'demo-investor-080@example.invalid', 'Köln', 'Fiktives Demo-Profil. Interessiert an Industrie und Wartung.'),
    (81, 'Lea Rosenbach', 'demo-investor-081@example.invalid', 'Hannover', 'Fiktives Demo-Profil. Interessiert an Bauen und Sanieren.'),
    (82, 'Noah Rosenbrück', 'demo-investor-082@example.invalid', 'Hamburg', 'Fiktives Demo-Profil. Interessiert an Umwelt und Wasser.'),
    (83, 'Mila Rosendorf', 'demo-investor-083@example.invalid', 'Bremen', 'Fiktives Demo-Profil. Interessiert an Energie und Solartechnik.'),
    (84, 'Jonas Rosenfeld', 'demo-investor-084@example.invalid', 'Lübeck', 'Fiktives Demo-Profil. Interessiert an digitale Gesundheit.'),
    (85, 'Amira Rosengrund', 'demo-investor-085@example.invalid', 'Berlin', 'Fiktives Demo-Profil. Interessiert an Bildung.'),
    (86, 'Emil Rosenhof', 'demo-investor-086@example.invalid', 'Kiel', 'Fiktives Demo-Profil. Interessiert an regionale Logistik.'),
    (87, 'Sofia Rosental', 'demo-investor-087@example.invalid', 'Leipzig', 'Fiktives Demo-Profil. Interessiert an Kreislaufwirtschaft.'),
    (88, 'Elias Rosenwald', 'demo-investor-088@example.invalid', 'Münster', 'Fiktives Demo-Profil. Interessiert an Landwirtschaft.'),
    (89, 'Nora Rosenweg', 'demo-investor-089@example.invalid', 'Oldenburg', 'Fiktives Demo-Profil. Interessiert an Industrie und Wartung.'),
    (90, 'David Rosenwiese', 'demo-investor-090@example.invalid', 'Köln', 'Fiktives Demo-Profil. Interessiert an digitale Finanzplanung.'),
    (91, 'Lina Silberbach', 'demo-investor-091@example.invalid', 'Hannover', 'Fiktives Demo-Profil. Interessiert an Umwelt und Wasser.'),
    (92, 'Paul Silberbrück', 'demo-investor-092@example.invalid', 'Hamburg', 'Fiktives Demo-Profil. Interessiert an Energie und Solartechnik.'),
    (93, 'Maya Silberdorf', 'demo-investor-093@example.invalid', 'Bremen', 'Fiktives Demo-Profil. Interessiert an digitale Gesundheit.'),
    (94, 'Adam Silberfeld', 'demo-investor-094@example.invalid', 'Lübeck', 'Fiktives Demo-Profil. Interessiert an Bildung.'),
    (95, 'Clara Silbergrund', 'demo-investor-095@example.invalid', 'Berlin', 'Fiktives Demo-Profil. Interessiert an regionale Logistik.'),
    (96, 'Leon Silberhof', 'demo-investor-096@example.invalid', 'Kiel', 'Fiktives Demo-Profil. Interessiert an Kreislaufwirtschaft.'),
    (97, 'Sara Silbertal', 'demo-investor-097@example.invalid', 'Leipzig', 'Fiktives Demo-Profil. Interessiert an Landwirtschaft.'),
    (98, 'Luca Silberwald', 'demo-investor-098@example.invalid', 'Münster', 'Fiktives Demo-Profil. Interessiert an Industrie und Wartung.'),
    (99, 'Hannah Silberweg', 'demo-investor-099@example.invalid', 'Oldenburg', 'Fiktives Demo-Profil. Interessiert an digitale Finanzplanung.'),
    (100, 'Julius Silberwiese', 'demo-investor-100@example.invalid', 'Köln', 'Fiktives Demo-Profil. Interessiert an Bauen und Sanieren.');

-- Die Unternehmen nach Namen sortieren, damit die Verteilung auf mehreren Macs gleich ist.
CREATE TEMPORARY TABLE demo_investor_startups AS
SELECT ROW_NUMBER() OVER (ORDER BY c.name, c.id) AS position,
       c.id, GREATEST(200, COALESCE(c.minimum_investment, 200)) AS minimum
FROM companies AS c
JOIN users AS owner ON owner.id = c.owner_user_id
WHERE owner.email = 'startconnect-demo-30@example.invalid'
  AND c.status = 'approved';

SELECT COUNT(*) INTO @startup_anzahl FROM demo_investor_startups;

START TRANSACTION;

-- Demo-Konten sind ohne gültigen Passwort-Hash angelegt.
INSERT INTO users (name, email, password_hash, role, address, profile_bio)
SELECT p.name, p.email, '!', 'investor', p.ort, p.bio
FROM demo_investor_profiles AS p
WHERE @startup_anzahl = 50
ON DUPLICATE KEY UPDATE id = users.id;

SET @neue_profile = ROW_COUNT();

-- Bestehende Demo-Konten und ihre Investitionen auf die aktuellen Namen bringen.
UPDATE users AS u
JOIN demo_investor_profiles AS p ON p.email = u.email
SET u.name = p.name
WHERE u.role = 'investor' AND u.password_hash = '!'
  AND u.profile_bio LIKE 'Fiktives Demo-Profil.%'
  AND u.name <> p.name;

UPDATE investments AS i
JOIN users AS u ON u.id = i.investor_user_id
JOIN demo_investor_profiles AS p ON p.email = u.email
SET i.investor_name = u.name
WHERE u.role = 'investor' AND u.password_hash = '!'
  AND u.profile_bio LIKE 'Fiktives Demo-Profil.%'
  AND i.notes IN ('StartConnect Demo-Investition 1', 'StartConnect Demo-Investition 2',
                  'StartConnect Demo-Investition 3', 'StartConnect Demo-Investition 4')
  AND i.investor_name <> u.name;

INSERT INTO investments (
    company_id, investor_user_id, investor_name, investor_email,
    investor_address, investment_amount, notes, status
)
SELECT c.id, u.id, u.name, u.email, p.ort,
       GREATEST(c.minimum, 200 + (p.nummer - 1) * 37 + (slots.nr - 1) * 111),
       CONCAT('StartConnect Demo-Investition ', slots.nr),
       'approved'
FROM demo_investor_profiles AS p
JOIN users AS u ON u.email = p.email AND u.role = 'investor'
               AND u.password_hash = '!'
JOIN (SELECT 1 AS nr UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4) AS slots
    ON slots.nr <= 2 + MOD(p.nummer - 1, 3)
JOIN demo_investor_startups AS c
    ON c.position = 1 + MOD((p.nummer - 1) * 7 + (slots.nr - 1) * 11, 50)
WHERE @startup_anzahl = 50
  AND NOT EXISTS (
    SELECT 1
    FROM investments AS existing
    WHERE existing.investor_user_id = u.id
      AND existing.notes = CONCAT('StartConnect Demo-Investition ', slots.nr)
  );

SET @neue_investitionen = ROW_COUNT();
COMMIT;

SELECT @startup_anzahl AS freigegebene_demo_startups,
       @neue_profile AS neue_profile,
       @neue_investitionen AS neue_investitionen,
       COUNT(DISTINCT i.investor_user_id) AS investoren_mit_demo_portfolio,
       COUNT(i.id) AS demo_investitionen,
       MIN(i.investment_amount) AS kleinster_betrag
FROM demo_investor_profiles AS p
JOIN users AS u ON u.email = p.email AND u.role = 'investor'
JOIN investments AS i ON i.investor_user_id = u.id
                     AND i.notes IN ('StartConnect Demo-Investition 1',
                                     'StartConnect Demo-Investition 2',
                                     'StartConnect Demo-Investition 3',
                                     'StartConnect Demo-Investition 4');

DROP TEMPORARY TABLE demo_investor_startups;
DROP TEMPORARY TABLE demo_investor_profiles;
