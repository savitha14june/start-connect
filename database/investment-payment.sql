-- Ergänzt Felder für Zahlungsdaten zu Investitionen.
ALTER TABLE investments
    ADD COLUMN payment_company VARCHAR(255) NULL,
    ADD COLUMN payment_company_address VARCHAR(255) NULL,
    ADD COLUMN payment_iban VARCHAR(50) NULL,
    ADD COLUMN payment_account_holder VARCHAR(150) NULL,
    ADD COLUMN payment_received_at DATETIME NULL;

DELIMITER //
CREATE TRIGGER investment_payment_before_approval
BEFORE UPDATE ON investments FOR EACH ROW
BEGIN
    IF NEW.status = 'approved' AND OLD.status <> 'approved'
       AND OLD.payment_iban IS NOT NULL AND OLD.payment_received_at IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Das Startup muss zuerst den Zahlungseingang bestaetigen.';
    END IF;
END//
DELIMITER ;
