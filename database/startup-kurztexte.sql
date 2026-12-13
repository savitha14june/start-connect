-- Kurzbeschreibungen für die Startup-Übersicht.
-- Kurze Vorstellungen für die 52 Karten. Die ausführlichen Beschreibungen bleiben erhalten.
USE startupconnect_db;
SET NAMES utf8mb4;
START TRANSACTION;

UPDATE companies
SET short_pitch = 'EcoRoute AI wertet Lieferdaten in Echtzeit aus und hilft mittelständischen Betrieben, ihre Touren besser zu planen. So können sie Leerfahrten reduzieren und Kraftstoff sparen.'
WHERE name = 'EcoRoute AI GmbH' AND status = 'approved';

UPDATE companies
SET short_pitch = 'MedDoc Flow macht aus Sprachnotizen strukturierte Pflegeberichte. Pflegekräfte können Beobachtungen direkt festhalten und haben weniger Schreibarbeit bei der Übergabe.'
WHERE name = 'MedDoc Flow' AND status = 'approved';

UPDATE companies
SET short_pitch = 'BauRaster bündelt Baustellenfotos und Abnahmen nach Bauabschnitt. Die Bauleitung sieht auf einen Blick, was fertig ist und wo die Abnahme noch fehlt.'
WHERE name = 'BauRaster' AND status = 'approved';

UPDATE companies
SET short_pitch = 'BodenSpur verbindet Laborergebnisse mit Karten und früheren Bodenproben. Betriebe können Veränderungen über mehrere Saisons verfolgen und gezielter nachproben.'
WHERE name = 'BodenSpur' AND status = 'approved';

UPDATE companies
SET short_pitch = 'CodeWerkstatt bringt Programmieren mit kleinen Teamprojekten ins Klassenzimmer. Lernende wenden neue Konzepte direkt an, während Lehrkräfte auf fertige Aufgaben zurückgreifen können.'
WHERE name = 'CodeWerkstatt' AND status = 'approved';

UPDATE companies
SET short_pitch = 'DämmPlan vergleicht Materialmengen und Arbeitsschritte für unterschiedliche Dämmmaßnahmen. Planungsteams können so konkreter abschätzen, was eine Sanierungsvariante erfordert.'
WHERE name = 'DämmPlan' AND status = 'approved';

UPDATE companies
SET short_pitch = 'DepotKompass vergibt Zeitfenster für Anlieferungen und macht Verspätungen sichtbar. Lagerteams können ihre Rampen besser belegen und Personal für Stoßzeiten einplanen.'
WHERE name = 'DepotKompass' AND status = 'approved';

UPDATE companies
SET short_pitch = 'ErnteZeit bringt regionale Höfe, Kantinen und Händler bei der Abholung zusammen. Gemeinsame Termine helfen, frische Ware zügig vom Hof zur Küche zu bringen.'
WHERE name = 'ErnteZeit' AND status = 'approved';

UPDATE companies
SET short_pitch = 'FeldSensorik misst die Bodenfeuchte auf einzelnen Feldabschnitten. Landwirtschaftliche Betriebe sehen, wo Wasser fehlt und wo die Bewässerung warten kann.'
WHERE name = 'FeldSensorik' AND status = 'approved';

UPDATE companies
SET short_pitch = 'FlussSignal zeigt Messwerte aus verschiedenen Gewässern auf einer gemeinsamen Karte. Kommunale Umweltteams erkennen Auffälligkeiten schneller und können Kontrollen gezielter planen.'
WHERE name = 'FlussSignal' AND status = 'approved';

UPDATE companies
SET short_pitch = 'GründerBudget hilft jungen Teams, Budgets für Personal, laufende Kosten und Markteintritt zu vergleichen. So sehen sie, wie sich unterschiedliche Entscheidungen auf ihren Finanzierungsbedarf auswirken.'
WHERE name = 'GründerBudget' AND status = 'approved';

UPDATE companies
SET short_pitch = 'KassenKompass zeigt kleinen Betrieben frühzeitig, wann Geld aus Rechnungen und Verträgen eingeht oder abfließt. So erkennen sie mögliche Liquiditätsengpässe rechtzeitig und können ihre Ausgaben besser planen.'
WHERE name = 'KassenKompass' AND status = 'approved';

UPDATE companies
SET short_pitch = 'LernHafen übersetzt Ausbildungsziele in konkrete Lernpläne mit kurzen Übungen. Azubis sehen, was als Nächstes dran ist, und Ausbildende können Übungen gezielt zuordnen.'
WHERE name = 'LernHafen' AND status = 'approved';

UPDATE companies
SET short_pitch = 'MaschinenRadar bündelt Wartungstermine und Auffälligkeiten für ganze Maschinenparks. Werksteams können Arbeiten frühzeitig einplanen und leichter entscheiden, was Vorrang hat.'
WHERE name = 'MaschinenRadar' AND status = 'approved';

UPDATE companies
SET short_pitch = 'MehrwegKiste organisiert Rückgabe und Reinigung von Transportboxen im regionalen Handel. Händler behalten im Blick, welche Boxen gerade unterwegs sind und wann sie wieder gebraucht werden können.'
WHERE name = 'MehrwegKiste' AND status = 'approved';

UPDATE companies
SET short_pitch = 'PflegeTakt gibt Pflegeteams einen gemeinsamen Überblick über Dienste und Vertretungen. Bei Ausfällen sehen sie schneller, welche Schichten neu besetzt werden müssen.'
WHERE name = 'PflegeTakt' AND status = 'approved';

UPDATE companies
SET short_pitch = 'PraxisSprung vermittelt kurzfristig frei gewordene Termine über eine digitale Warteliste. Praxen können freie Zeiten besser nutzen, während Wartende die Chance auf einen früheren Termin bekommen.'
WHERE name = 'PraxisSprung' AND status = 'approved';

UPDATE companies
SET short_pitch = 'PrüfPfad führt Produktionsteams durch ihre Prüfpläne und speichert Abweichungen direkt zum jeweiligen Bauteil. So lässt sich später nachvollziehen, was geprüft wurde und wo nachgearbeitet werden muss.'
WHERE name = 'PrüfPfad' AND status = 'approved';

UPDATE companies
SET short_pitch = 'RadFracht koordiniert Lastenrad-Touren und freie Ladeplätze an städtischen Umschlagpunkten. Lieferteams können den Wechsel vom Lager auf die letzte Meile besser abstimmen.'
WHERE name = 'RadFracht' AND status = 'approved';

UPDATE companies
SET short_pitch = 'RaumModul hilft Unternehmen, Büros mit wiederverwendbaren Raumteilen zu planen. Teams können verschiedene Varianten durchspielen und den Grundriss bei neuem Platzbedarf anpassen.'
WHERE name = 'RaumModul' AND status = 'approved';

UPDATE companies
SET short_pitch = 'RechnungsBrücke sammelt offene Rechnungen und erinnert kleine Teams an Zahlungsfristen. So wissen sie schneller, welche Zahlungen überfällig sind und wo eine Rückfrage nötig ist.'
WHERE name = 'RechnungsBrücke' AND status = 'approved';

UPDATE companies
SET short_pitch = 'ReLoop Werkstoff vermittelt brauchbare Bauteile aus Rückbauprojekten an Planungsbüros. Die Bauteile bekommen eine zweite Nutzung, und Planende finden Material für neue Vorhaben.'
WHERE name = 'ReLoop Werkstoff' AND status = 'approved';

UPDATE companies
SET short_pitch = 'RepairAtlas verbindet Kundschaft mit passenden Reparaturbetrieben und zeigt verfügbare Ersatzteile. So lässt sich vor der Anfrage besser einschätzen, ob eine Reparatur möglich ist.'
WHERE name = 'RepairAtlas' AND status = 'approved';

UPDATE companies
SET short_pitch = 'RoutenNest bündelt einzelne Abholaufträge zu gemeinsamen Touren. Logistikteams können nahe Stopps zusammenlegen und vermeiden, dieselbe Strecke mehrfach einzuplanen.'
WHERE name = 'RoutenNest' AND status = 'approved';

UPDATE companies
SET short_pitch = 'SchichtWerk sammelt Störungen und offene Aufgaben für die nächste Schicht. Das neue Team sieht bei der Übergabe sofort, wo es weitermachen muss.'
WHERE name = 'SchichtWerk' AND status = 'approved';

UPDATE companies
SET short_pitch = 'SonnenWerk Monitor überwacht die Erträge von Solaranlagen auf Gewerbedächern. Liefern Anlagen weniger als erwartet, können Betreiber die Ursache früher prüfen.'
WHERE name = 'SonnenWerk Monitor' AND status = 'approved';

UPDATE companies
SET short_pitch = 'SpeicherPilot plant Ladezyklen für Gewerbespeicher anhand von Verbrauch und Strompreisen. Betriebe können so entscheiden, wann sie Energie laden und wann sie auf gespeicherten Strom zugreifen.'
WHERE name = 'SpeicherPilot' AND status = 'approved';

UPDATE companies
SET short_pitch = 'SprachSprint Lernstudio trainiert typische Gespräche aus Verkauf, Logistik und Kundenservice. Lernende üben Formulierungen für Situationen, denen sie im Arbeitsalltag tatsächlich begegnen.'
WHERE name = 'SprachSprint Lernstudio' AND status = 'approved';

UPDATE companies
SET short_pitch = 'StadtKühle zeigt Kommunen, wo Straßen und Plätze im Sommer besonders unter Hitze leiden. Stadtplanungsteams können Schatten und Begrünung dort priorisieren, wo sie am meisten helfen.'
WHERE name = 'StadtKühle' AND status = 'approved';

UPDATE companies
SET short_pitch = 'TheraPfad stellt Patientinnen und Patienten die Übungen bereit, die ihre Praxis für sie ausgewählt hat. So wissen sie auch zwischen Terminen, was sie zu Hause üben sollen.'
WHERE name = 'TheraPfad' AND status = 'approved';

UPDATE companies
SET short_pitch = 'WasserWacht erkennt ungewöhnliche Verbrauchsmuster in Gebäuden und Betrieben. Verantwortliche können auffällige Messwerte prüfen, bevor ein möglicher Wasserverlust lange unbemerkt bleibt.'
WHERE name = 'WasserWacht' AND status = 'approved';

UPDATE companies
SET short_pitch = 'WattQuartier hilft Hausverwaltungen, den Solarstrom eines Mehrfamilienhauses den einzelnen Wohnungen zuzuordnen. Damit lässt sich leichter nachvollziehen, wie der Strom im Gebäude genutzt wird.'
WHERE name = 'WattQuartier' AND status = 'approved';

UPDATE companies
SET short_pitch = 'Aborechner Studio zeigt kleinen Teams, wie sich verschiedene Preise auf ihre erwarteten Abo-Einnahmen auswirken. Sie können Modelle durchrechnen, bevor sie ein neues Angebot auf den Markt bringen.'
WHERE name = 'Aborechner Studio' AND status = 'approved';

UPDATE companies
SET short_pitch = 'ArtenFenster sammelt geprüfte Tier- und Pflanzenbeobachtungen für regionale Naturschutzprojekte. Projektteams können Funde nach Ort vergleichen und sehen, wo weitere Beobachtungen fehlen.'
WHERE name = 'ArtenFenster' AND status = 'approved';

UPDATE companies
SET short_pitch = 'BauLotse Digital ordnet Mängelfotos und offene Aufgaben den betroffenen Räumen zu. Bauleitung und Gewerke sehen, was an welchem Ort nachgebessert werden muss.'
WHERE name = 'BauLotse Digital' AND status = 'approved';

UPDATE companies
SET short_pitch = 'ErsatzteilSpur verknüpft Lagerbestände mit Maschinenmodellen und Wartungsplänen. Werkstätten sehen vor einem Einsatz, ob das richtige Teil auf Lager ist.'
WHERE name = 'ErsatzteilSpur' AND status = 'approved';

UPDATE companies
SET short_pitch = 'FaserFund vermittelt Stoffreste von Schneidereien an Betriebe, die sie weiterverarbeiten können. So finden vorhandene Materialien eine neue Verwendung statt im Abfall zu landen.'
WHERE name = 'FaserFund' AND status = 'approved';

UPDATE companies
SET short_pitch = 'FrachtFenster hilft kleinen Lagern und Transportunternehmen, Abholzeiten online abzustimmen. Feste Zeitfenster machen die Planung an der Rampe einfacher.'
WHERE name = 'FrachtFenster' AND status = 'approved';

UPDATE companies
SET short_pitch = 'HilfsmittelHafen zeigt Pflegeeinrichtungen, welche Leihgeräte verfügbar sind und wann sie abgeholt werden können. So lassen sich Anfragen beantworten und Übergaben besser organisieren.'
WHERE name = 'HilfsmittelHafen' AND status = 'approved';

UPDATE companies
SET short_pitch = 'HofWetter bündelt lokale Wetterdaten für Aussaat, Ernte und Bewässerung. Höfe können damit passende Zeitfenster für Arbeiten erkennen, die besonders vom Wetter abhängen.'
WHERE name = 'HofWetter' AND status = 'approved';

UPDATE companies
SET short_pitch = 'KursKnoten hilft Lehrkräften an Berufsschulen, Übungen zu sammeln und nach Themen zu teilen. So finden sie vorhandene Aufgaben schneller und können sie für ihre Klasse anpassen.'
WHERE name = 'KursKnoten' AND status = 'approved';

UPDATE companies
SET short_pitch = 'LadeTakt plant Ladezeiten für elektrische Fuhrparks nach Abfahrt und verfügbarer Anschlussleistung. So können Betriebe ihre Fahrzeuge rechtzeitig laden und den Anschluss gezielter auslasten.'
WHERE name = 'LadeTakt' AND status = 'approved';

UPDATE companies
SET short_pitch = 'MaterialKarte zeigt Bauteams, welche Baustoffe auf anderen Baustellen verfügbar sind. So können sie Restbestände einplanen, bevor sie neues Material bestellen.'
WHERE name = 'MaterialKarte' AND status = 'approved';

UPDATE companies
SET short_pitch = 'PackKreis vermittelt gebrauchte Versandverpackungen zwischen Händlern vor Ort. Wer Kartons übrig hat, kann sie an Betriebe weitergeben, die gerade Nachschub brauchen.'
WHERE name = 'PackKreis' AND status = 'approved';

UPDATE companies
SET short_pitch = 'RegenRaum hilft Kommunen, geeignete Flächen für Zisternen und Versickerung zu finden. Planungsteams können so besser entscheiden, wo Regenwasser gesammelt oder vor Ort in den Boden geleitet werden soll.'
WHERE name = 'RegenRaum' AND status = 'approved';

UPDATE companies
SET short_pitch = 'RetourenBox organisiert Sammelabholungen für Rücksendungen kleiner Online-Shops. Händler können ihre Pakete gebündelt übergeben und Abholungen einfacher koordinieren.'
WHERE name = 'RetourenBox' AND status = 'approved';

UPDATE companies
SET short_pitch = 'SaatGut Kreis verbindet regionale Höfe, die Saatgut abgeben oder suchen. So finden Betriebe leichter passende Sorten, während überschüssige Bestände weiter genutzt werden.'
WHERE name = 'SaatGut Kreis' AND status = 'approved';

UPDATE companies
SET short_pitch = 'SprechZeit Plus sammelt Rückrufanfragen und weist sie dem zuständigen Praxisteam zu. Mitarbeitende sehen, welche Anfragen noch offen sind und wer sich darum kümmert.'
WHERE name = 'SprechZeit Plus' AND status = 'approved';

UPDATE companies
SET short_pitch = 'WärmeLotsen zeigt Hausverwaltungen den Wärmeverbrauch ihrer Mehrfamilienhäuser. Die Auswertung hilft ihnen, Gebäude mit Einsparpotenzial zu erkennen.'
WHERE name = 'WärmeLotsen' AND status = 'approved';

UPDATE companies
SET short_pitch = 'WerkLern App hält absolvierte Übungen und nächste Lernziele in der Werkstatt fest. Ausbildende und Azubis sehen gemeinsam, welche Arbeitsschritte schon sitzen und was noch geübt werden muss.'
WHERE name = 'WerkLern App' AND status = 'approved';

UPDATE companies
SET short_pitch = 'WerkzeugTakt erfasst die Nutzungszeiten von Werkzeugen und erinnert an fällige Wartung. Werkstätten können Arbeiten rechtzeitig einplanen und Werkzeugausfälle vermeiden helfen.'
WHERE name = 'WerkzeugTakt' AND status = 'approved';

UPDATE companies
SET short_pitch = 'ZahlungsRadar gleicht Zahlungseingänge kleiner Vereine mit fälligen Mitgliedsbeiträgen ab. Ehrenamtliche sehen schneller, welche Beiträge zugeordnet sind und wo noch eine Zahlung offen ist.'
WHERE name = 'ZahlungsRadar' AND status = 'approved';

COMMIT;
