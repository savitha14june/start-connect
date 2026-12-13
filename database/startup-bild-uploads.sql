-- Datenbankstruktur für hochgeladene Startup-Bilder.
USE startupconnect_db;

CREATE TABLE IF NOT EXISTS company_images (
    company_id INT UNSIGNED NOT NULL,
    kind ENUM('cover', 'logo') NOT NULL,
    mime_type VARCHAR(32) NOT NULL,
    image_data MEDIUMBLOB NOT NULL,
    PRIMARY KEY (company_id, kind),
    CONSTRAINT fk_company_images_company
        FOREIGN KEY (company_id) REFERENCES companies (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
