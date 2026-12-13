-- Ergänzt die Datenbankfelder für Kontaktanfragen.
ALTER TABLE contact_messages
    ADD COLUMN IF NOT EXISTS first_name VARCHAR(80) NULL,
    ADD COLUMN IF NOT EXISTS last_name VARCHAR(80) NULL,
    ADD COLUMN IF NOT EXISTS phone VARCHAR(40) NULL;
